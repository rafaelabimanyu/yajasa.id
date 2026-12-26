<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AssignmentStatus;
use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\OrderLog;
use App\Models\Review;
use App\Models\ServiceArea;
use App\Models\User;
use App\Models\Vendor;
use App\Services\OrderRoutingService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderRoutingAndReviewTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private ServiceArea $area;

    private User $admin;

    private Vendor $vendorA;

    private Vendor $vendorB;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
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

        // vendorA belum pernah ditugaskan -> prioritas pertama; vendorB lebih lama dari masa depan
        $this->vendorA = Vendor::factory()->verified()->create([
            'business_name' => 'Teknik Utama Satu',
            'last_assigned_at' => null,
        ]);
        $this->vendorB = Vendor::factory()->verified()->create([
            'business_name' => 'Teknik Mitra Dua',
            'last_assigned_at' => now()->subDays(2),
        ]);

        foreach ([$this->vendorA, $this->vendorB] as $vendor) {
            $vendor->categories()->attach($this->category->id);
            $vendor->serviceAreas()->attach($this->area->id);
        }

        $this->order = Order::query()->create([
            'ticket_code' => 'YJ-20261226-RT01',
            'category_id' => $this->category->id,
            'service_area_id' => $this->area->id,
            'customer_name' => 'Rizky Pratama',
            'customer_phone' => '6281299998888',
            'customer_phone_last4' => '8888',
            'address_detail' => 'Jalan Rahasia No. 77, RT 05 RW 03, Cilangkap',
            'address_landmark' => 'Dekat taman lingkungan',
            'problem_summary' => 'Unit AC ruang tamu tidak dingin.',
            'status' => OrderStatus::New,
        ]);
    }

    public function test_rotasi_satu_mitra_adil_dan_cegah_double_assign(): void
    {
        $routing = app(OrderRoutingService::class);

        $first = $routing->assignNext($this->order, $this->admin);
        $this->assertNotNull($first);
        $this->assertSame($this->vendorA->id, $first->vendor_id);
        $this->assertSame(AssignmentStatus::Offered, $first->status);
        $this->assertSame(OrderStatus::AwaitingPartner, $this->order->fresh()->status);

        $this->expectException(DomainException::class);
        $routing->assignNext($this->order, $this->admin);
    }

    public function test_reject_rotasi_otomatis_flag_bypass_dan_exhausted(): void
    {
        $routing = app(OrderRoutingService::class);
        $first = $routing->assignNext($this->order, $this->admin);
        $this->assertSame($this->vendorA->id, $first->vendor_id);

        // vendorA menolak sambil menyisipkan nomor HP -> ditandai bypass_flag & rotasi ke vendorB
        $second = $routing->rejectOffer($first, $this->vendorA->user, 'Hubungi saya di 081234567890 saja.');
        $this->assertSame(AssignmentStatus::Rejected, $first->fresh()->status);
        $this->assertNotNull($second);
        $this->assertSame($this->vendorB->id, $second->vendor_id);

        $this->assertDatabaseHas(OrderLog::class, [
            'order_id' => $this->order->id,
            'action' => 'bypass_flag',
        ]);

        // vendorB juga menolak -> tidak ada kandidat lagi -> routing_exhausted
        $third = $routing->rejectOffer($second, $this->vendorB->user, 'Tim sedang penuh minggu ini.');
        $this->assertNull($third);
        $this->assertSame(OrderStatus::RoutingExhausted, $this->order->fresh()->status);

        // Admin reset round -> kandidat dapat ditawarkan ulang
        $reopened = $routing->resetRoundAndAssign($this->order->fresh(), $this->admin, 'Putaran ulang dijadwalkan.');
        $this->assertNotNull($reopened);
        $this->assertSame(2, $reopened->rotation_round);
        $this->assertSame(OrderStatus::AwaitingPartner, $this->order->fresh()->status);
    }

    public function test_command_expire_offers_merotasi_dan_abaikan_offer_belum_kedaluwarsa(): void
    {
        $routing = app(OrderRoutingService::class);
        $first = $routing->assignNext($this->order, $this->admin);
        $this->assertSame($this->vendorA->id, $first->vendor_id);

        // Belum kedaluwarsa -> tidak disentuh
        $this->artisan('yajasa:expire-offers')->assertExitCode(0);
        $this->assertSame(AssignmentStatus::Offered, $first->fresh()->status);

        // Majukan waktu melewati offer_timeout_minutes
        Carbon::setTestNow(now()->addMinutes(20));
        try {
            $this->artisan('yajasa:expire-offers')->assertExitCode(0);
        } finally {
            Carbon::setTestNow();
        }

        $this->assertSame(AssignmentStatus::TimedOut, $first->fresh()->status);
        $second = OrderAssignment::query()
            ->where('order_id', $this->order->id)
            ->where('status', AssignmentStatus::Offered->value)
            ->first();
        $this->assertNotNull($second);
        $this->assertSame($this->vendorB->id, $second->vendor_id);
        $this->assertDatabaseHas(OrderLog::class, [
            'order_id' => $this->order->id,
            'action' => 'offer_timed_out',
            'actor_role' => 'system',
        ]);
    }

    public function test_race_condition_terima_ganda_dan_suspend_batalkan_offer(): void
    {
        $routing = app(OrderRoutingService::class);
        $offer = $routing->assignNext($this->order, $this->admin);
        $this->assertSame($this->vendorA->id, $offer->vendor_id);

        // Admin menangguhkan vendorA -> offer aktif dibatalkan & otomatis dirotasi ke vendorB
        $this->actingAs($this->admin)
            ->patch(route('admin.vendors.verify', $this->vendorA), [
                'verification_status' => 'suspended',
                'verification_note' => 'Evaluasi kualitas sementara.',
            ])
            ->assertRedirect(route('admin.vendors.show', $this->vendorA));

        $this->assertSame(AssignmentStatus::Cancelled, $offer->fresh()->status);
        $activeOffer = OrderAssignment::query()
            ->where('order_id', $this->order->id)
            ->where('status', AssignmentStatus::Offered->value)
            ->firstOrFail();
        $this->assertSame($this->vendorB->id, $activeOffer->vendor_id);

        // vendorB menerima offer -> percobaan kedua / vendorA ditolak
        $routing->acceptOffer($activeOffer, $this->vendorB->user);
        $this->assertSame(OrderStatus::Accepted, $this->order->fresh()->status);

        $this->expectException(DomainException::class);
        $routing->acceptOffer($activeOffer, $this->vendorB->user);
    }

    public function test_penyamaran_kontak_isolasi_mitra_dan_bukti_foto_privat(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $image = UploadedFile::fake()->image('keluhan.jpg', 600, 400);
        $storedPath = $image->storeAs('evidence/2026/12', 'keluhan-test.jpg', 'local');
        $this->order->forceFill(['evidence_path' => $storedPath])->save();

        $routing = app(OrderRoutingService::class);
        $offer = $routing->assignNext($this->order, $this->admin);

        // Saat status offered: nomor HP penuh & alamat detail TIDAK bocor ke HTML mitra
        $this->actingAs($this->vendorA->user)
            ->get(route('mitra.assignments.show', $offer))
            ->assertStatus(200)
            ->assertSee('Disamarkan')
            ->assertSee('0812-****-8888')
            ->assertDontSee('081299998888')
            ->assertDontSee('6281299998888')
            ->assertDontSee('Jalan Rahasia No. 77');

        // Mitra lain (vendorB) diblokir 403
        $this->actingAs($this->vendorB->user)
            ->get(route('mitra.assignments.show', $offer))
            ->assertStatus(403);
        $this->actingAs($this->vendorB->user)
            ->get(route('mitra.assignments.evidence', $offer))
            ->assertStatus(403);

        // Pemilik offer dapat mengakses bukti foto privat (200)
        $this->actingAs($this->vendorA->user)
            ->get(route('mitra.assignments.evidence', $offer))
            ->assertStatus(200);

        // Setelah Terima -> kontak terbuka & tercatat di order_logs
        $this->actingAs($this->vendorA->user)
            ->post(route('mitra.assignments.accept', $offer))
            ->assertRedirect(route('mitra.assignments.show', $offer));

        $this->actingAs($this->vendorA->user)
            ->get(route('mitra.assignments.show', $offer))
            ->assertStatus(200)
            ->assertSee('Kontak Terbuka')
            ->assertSee('081299998888')
            ->assertSee('Jalan Rahasia No. 77');

        $this->assertDatabaseHas(OrderLog::class, [
            'order_id' => $this->order->id,
            'action' => 'contact_unmasked',
        ]);
    }

    public function test_penyelesaian_pekerjaan_dan_ulasan_terverifikasi_sekali_saja(): void
    {
        Storage::fake('local');

        $routing = app(OrderRoutingService::class);
        $offer = $routing->assignNext($this->order, $this->admin);
        $routing->acceptOffer($offer, $this->vendorA->user);

        // accepted -> in_progress -> completed dengan unggah bukti
        $this->actingAs($this->vendorA->user)
            ->patch(route('mitra.assignments.update-status', $offer), [
                'status' => 'in_progress',
                'note' => 'Teknisi mulai mengerjakan.',
            ])
            ->assertRedirect(route('mitra.assignments.show', $offer));

        $donePhoto = UploadedFile::fake()->image('selesai.jpg', 800, 600);
        $this->actingAs($this->vendorA->user)
            ->patch(route('mitra.assignments.update-status', $offer), [
                'status' => 'completed',
                'final_price' => 175000,
                'evidence' => $donePhoto,
            ])
            ->assertRedirect(route('mitra.assignments.show', $offer));

        $this->order->refresh();
        $this->vendorA->refresh();
        $this->assertSame(OrderStatus::Completed, $this->order->status);
        $this->assertSame(175000, $this->order->final_price);
        $this->assertSame(1, $this->vendorA->completed_orders_count);
        $this->assertNotNull($this->order->evidence_path);
        Storage::disk('local')->assertExists($this->order->evidence_path);

        // Wrong last4 ditolak
        $this->post(route('tracking.review.store', $this->order->ticket_code), [
            'phone_last4' => '0000',
            'rating' => 5,
        ])->assertSessionHasErrors('phone_last4');
        $this->assertSame(0, Review::query()->count());

        // Ulasan valid pertama tersimpan & update rating vendor
        $this->post(route('tracking.review.store', $this->order->ticket_code), [
            'phone_last4' => '8888',
            'rating' => 4,
            'comment' => 'Rapi dan tepat waktu.',
        ])->assertRedirect(route('tracking.index', ['ticket' => $this->order->ticket_code]));

        $this->vendorA->refresh();
        $this->assertSame(1, $this->vendorA->rating_count);
        $this->assertSame('4.00', $this->vendorA->rating_avg);

        // Ulasan kedua ditolak
        $this->post(route('tracking.review.store', $this->order->ticket_code), [
            'phone_last4' => '8888',
            'rating' => 5,
        ])->assertSessionHasErrors('rating');
        $this->assertSame(1, Review::query()->count());
    }
}
