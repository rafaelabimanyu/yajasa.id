<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\ServiceArea;
use App\Models\User;
use App\Models\Vendor;
use App\Services\OrderRoutingService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndQaTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private ServiceArea $area;

    private User $admin;

    private Vendor $vendorA;

    private Vendor $vendorB;

    private User $customer;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->create();
        $this->category = Category::query()->create([
            'name' => 'Perbaikan AC',
            'slug' => 'perbaikan-ac',
            'short_description' => 'Layanan AC',
        ]);
        $this->area = ServiceArea::query()->create([
            'name' => 'Cipayung',
            'city' => 'Jakarta Timur',
            'slug' => 'cipayung-jakarta-timur',
        ]);

        $this->vendorA = Vendor::factory()->verified()->create(['last_assigned_at' => null]);
        $this->vendorB = Vendor::factory()->verified()->create(['last_assigned_at' => now()->subDays(2)]);

        foreach ([$this->vendorA, $this->vendorB] as $vendor) {
            $vendor->categories()->attach($this->category->id);
            $vendor->serviceAreas()->attach($this->area->id);
        }

        $this->order = Order::query()->create([
            'ticket_code' => 'YJ-20261226-QA01',
            'customer_user_id' => $this->customer->id,
            'category_id' => $this->category->id,
            'service_area_id' => $this->area->id,
            'customer_name' => 'Taufik Rahman',
            'customer_phone' => '6281277776666',
            'customer_phone_last4' => '6666',
            'address_detail' => 'Jalan Pengujian No. 5, Cilangkap, Jakarta Timur',
            'problem_summary' => 'Pengecekan unit AC ruang kerja.',
            'status' => OrderStatus::New,
        ]);
    }

    public function test_security_headers_terpasang_pada_respons_web(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_akses_lintas_akun_ke_penugasan_dan_bukti_foto_ditolak_403(): void
    {
        Storage::fake('local');
        $storedPath = UploadedFile::fake()->image('bukti.jpg', 400, 300)->storeAs('evidence/2026/12', 'qa-bukti.jpg', 'local');
        $this->order->forceFill(['evidence_path' => $storedPath])->save();

        $assignment = app(OrderRoutingService::class)->assignNext($this->order, $this->admin);

        // Pelanggan tidak boleh membuka endpoint bukti mitra maupun admin
        $this->actingAs($this->customer)
            ->get(route('mitra.assignments.evidence', $assignment))
            ->assertStatus(403);
        $this->actingAs($this->customer)
            ->get(route('admin.orders.evidence', $this->order))
            ->assertStatus(403);

        // Mitra lain tidak boleh mengakses penugasan atau bukti
        $this->actingAs($this->vendorB->user)
            ->get(route('mitra.assignments.show', $assignment))
            ->assertStatus(403);
        $this->actingAs($this->vendorB->user)
            ->get(route('mitra.assignments.evidence', $assignment))
            ->assertStatus(403);

        // Pemilik & admin diizinkan (200)
        $this->actingAs($this->vendorA->user)
            ->get(route('mitra.assignments.evidence', $assignment))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($this->admin)
            ->get(route('admin.orders.evidence', $this->order))
            ->assertStatus(200)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_upload_file_berbahaya_ditolak_dan_honeypot_memblokir_spam(): void
    {
        $fakePhp = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

        $this->post('/pesan', [
            'category_id' => $this->category->id,
            'service_area_id' => $this->area->id,
            'customer_name' => 'Test Validasi',
            'customer_phone' => '081234567899',
            'address_detail' => 'Jalan Validasi No. 10, Jakarta Timur',
            'problem_summary' => 'Keluhan pengujian validasi upload file.',
            'evidence' => $fakePhp,
        ])->assertSessionHasErrors('evidence');

        $this->post('/kontak', [
            'name' => 'Bot Penguji',
            'phone' => '081234567899',
            'subject' => 'Spam Otomatis',
            'message' => 'Pesan ini seharusnya ditolak honeypot.',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');
    }

    public function test_rate_limiter_auth_mengembalikan_429_dengan_halaman_yajasa(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'percobaan@yajasa.id',
                'password' => 'SalahTerus123',
            ]);
        }

        $this->post('/admin/login', [
            'email' => 'percobaan@yajasa.id',
            'password' => 'SalahTerus123',
        ])
            ->assertStatus(429)
            ->assertSee('Terlalu Banyak Permintaan');
    }

    public function test_transisi_status_ilegal_dan_ulasan_sebelum_selesai_ditolak(): void
    {
        $routing = app(OrderRoutingService::class);
        $assignment = $routing->assignNext($this->order, $this->admin);
        $routing->acceptOffer($assignment, $this->vendorA->user);

        // Tidak boleh kirim ulasan saat status masih accepted
        $this->post(route('tracking.review.store', $this->order->ticket_code), [
            'phone_last4' => '6666',
            'rating' => 5,
        ])->assertSessionHasErrors('rating');
        $this->assertSame(0, Review::query()->count());

        // Tidak boleh melompat accepted -> completed tanpa melewati in_progress
        try {
            $routing->updateWorkStatus($assignment, $this->vendorA->user, OrderStatus::Completed);
            $this->fail('Transisi accepted -> completed seharusnya ditolak.');
        } catch (DomainException) {
            $this->assertTrue(true);
        }

        // Jalur valid -> in_progress -> completed, lalu cancel harus ditolak
        $routing->updateWorkStatus($assignment, $this->vendorA->user, OrderStatus::InProgress);
        $routing->updateWorkStatus($assignment->fresh(), $this->vendorA->user, OrderStatus::Completed);

        try {
            $routing->cancelOrder($this->order->fresh(), $this->admin, 'Coba batalkan tiket selesai.');
            $this->fail('Tiket selesai tidak boleh dibatalkan.');
        } catch (DomainException) {
            $this->assertTrue(true);
        }
    }

    public function test_bypass_status_verifikasi_via_profil_mitra_diblokir(): void
    {
        $pending = Vendor::factory()->create([
            'verification_status' => VerificationStatus::Pending,
            'is_available' => false,
        ]);
        $pending->categories()->attach($this->category->id);
        $pending->serviceAreas()->attach($this->area->id);

        $this->actingAs($pending->user)
            ->patch(route('mitra.profile.update'), [
                'owner_name' => $pending->owner_name,
                'business_name' => $pending->business_name,
                'phone' => '081234561111',
                'team_size' => 2,
                'base_address' => 'Jalan Cipayung No. 99, Jakarta Timur',
                'categories' => [$this->category->id],
                'service_areas' => [$this->area->id],
                'is_available' => '1',
                'verification_status' => 'verified',
                'rating_avg' => '5.00',
                'completed_orders_count' => 999,
            ])
            ->assertRedirect(route('mitra.profile'));

        $pending->refresh();
        $this->assertSame(VerificationStatus::Pending, $pending->verification_status);
        $this->assertFalse($pending->is_available);
        $this->assertSame('0.00', $pending->rating_avg);
        $this->assertSame(0, $pending->completed_orders_count);
    }
}
