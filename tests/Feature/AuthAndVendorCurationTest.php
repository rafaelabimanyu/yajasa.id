<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\ServiceArea;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndVendorCurationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_diarahkan_ke_login_yang_sesuai_dan_tidak_bertabrakan_dengan_slug(): void
    {
        $this->get('/mitra/dashboard')->assertRedirect(route('mitra.login'));
        $this->get('/mitra/profil')->assertRedirect(route('mitra.login'));
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/vendors')->assertRedirect(route('admin.login'));

        $this->get('/mitra/login')->assertStatus(200)->assertSee('Masuk Panel Mitra');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Masuk Panel Operasional');
    }

    public function test_login_logout_dan_blokir_lintas_role(): void
    {
        $admin = User::factory()->admin()->create(['password' => Hash::make('RahasiaAdmin1')]);
        $mitra = User::factory()->mitra()->create(['password' => Hash::make('RahasiaMitra1')]);
        Vendor::factory()->verified()->create(['user_id' => $mitra->id]);

        // Mitra tidak bisa login melalui pintu admin
        $this->post('/admin/login', [
            'email' => $mitra->email,
            'password' => 'RahasiaMitra1',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin tidak bisa login melalui pintu mitra
        $this->post('/mitra/login', [
            'email' => $admin->email,
            'password' => 'RahasiaAdmin1',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Login admin berhasil & diblokir dari panel mitra
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'RahasiaAdmin1',
        ])->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/mitra/dashboard')->assertStatus(403);
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Login mitra berhasil & diblokir dari panel admin
        $this->post('/mitra/login', [
            'email' => $mitra->email,
            'password' => 'RahasiaMitra1',
        ])->assertRedirect(route('mitra.dashboard'));
        $this->get('/mitra/dashboard')->assertStatus(200);
        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/admin/vendors')->assertStatus(403);
        $this->post('/mitra/logout')->assertRedirect(route('mitra.login'));
        $this->assertGuest();
    }

    public function test_akun_nonaktif_ditolak_saat_mengakses_panel(): void
    {
        $mitra = User::factory()->mitra()->create(['is_active' => false]);
        Vendor::factory()->verified()->create(['user_id' => $mitra->id]);

        $this->actingAs($mitra)
            ->get('/mitra/dashboard')
            ->assertRedirect(route('mitra.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pendaftaran_mandiri_mitra_menghasilkan_pending_dan_terisolasi(): void
    {
        $category = Category::query()->active()->firstOrFail();
        $area = ServiceArea::query()->active()->firstOrFail();

        $response = $this->post('/gabung-mitra', [
            'name' => 'Fajar Hidayat',
            'email' => 'fajar.mitra@yajasa.id',
            'phone' => '081233334444',
            'password' => 'Kemitraan2026',
            'password_confirmation' => 'Kemitraan2026',
            'owner_name' => 'Fajar Hidayat',
            'business_name' => 'Fajar Teknik Nusantara',
            'team_size' => 3,
            'categories' => [$category->id],
            'service_areas' => [$area->id],
            'base_address' => 'Jalan Mawar No. 8, Cipayung, Jakarta Timur',
            'service_hours' => 'Senin–Sabtu, 08.00–17.00 WIB',
            'bio' => 'Spesialis servis AC dan perawatan kelistrikan.',
            'agreement' => '1',
        ]);

        $response->assertRedirect(route('mitra.dashboard'));

        $user = User::query()->where('email', 'fajar.mitra@yajasa.id')->firstOrFail();
        $this->assertSame(UserRole::Mitra, $user->role);
        $this->assertSame('6281233334444', $user->phone);
        $this->assertTrue($user->is_active);

        $vendor = Vendor::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame(VerificationStatus::Pending, $vendor->verification_status);
        $this->assertFalse($vendor->is_available);
        $this->assertFalse($vendor->is_demo);
        $this->assertSame(1, $vendor->categories()->count());
        $this->assertSame(1, $vendor->serviceAreas()->count());

        // Mitra pending tidak tampil di direktori publik
        $this->get('/mitra')->assertDontSee('Fajar Teknik Nusantara');
        $this->get('/mitra/'.$vendor->slug)->assertStatus(404);

        // Mitra tidak bisa menaikkan verification_status sendiri lewat update profil
        $this->actingAs($user)
            ->patch('/mitra/profil', [
                'owner_name' => 'Fajar Hidayat',
                'business_name' => 'Fajar Teknik Mandiri',
                'phone' => '081233334444',
                'team_size' => 4,
                'base_address' => 'Jalan Mawar No. 8, Cipayung, Jakarta Timur',
                'categories' => [$category->id],
                'service_areas' => [$area->id],
                'is_available' => '1',
                'verification_status' => 'verified',
                'rating_avg' => '5.00',
            ])
            ->assertRedirect(route('mitra.profile'));

        $vendor->refresh();
        $this->assertSame('Fajar Teknik Mandiri', $vendor->business_name);
        $this->assertSame(4, $vendor->team_size);
        $this->assertSame(VerificationStatus::Pending, $vendor->verification_status);
        $this->assertFalse($vendor->is_available);
        $this->assertSame('0.00', $vendor->rating_avg);
    }

    public function test_admin_dapat_approve_reject_dan_suspend_mitra(): void
    {
        $admin = User::factory()->admin()->create();
        $vendor = Vendor::query()->where('verification_status', VerificationStatus::Pending->value)->with('user')->firstOrFail();

        // Reject tanpa catatan wajib ditolak validasi
        $this->actingAs($admin)
            ->patch(route('admin.vendors.verify', $vendor), [
                'verification_status' => 'rejected',
                'verification_note' => '',
            ])
            ->assertSessionHasErrors('verification_note');

        // Approve -> tampil di direktori publik TANPA membocorkan HP/email/base_address
        $this->actingAs($admin)
            ->patch(route('admin.vendors.verify', $vendor), [
                'verification_status' => 'verified',
                'verification_note' => 'Data lengkap dan lolos telepon verifikasi.',
            ])
            ->assertRedirect(route('admin.vendors.show', $vendor));

        $vendor->refresh();
        $this->assertSame(VerificationStatus::Verified, $vendor->verification_status);
        $this->assertTrue($vendor->is_available);
        $this->assertSame($admin->id, $vendor->verified_by);

        $this->get('/mitra')
            ->assertStatus(200)
            ->assertSee($vendor->business_name)
            ->assertDontSee((string) $vendor->user->phone)
            ->assertDontSee((string) $vendor->user->email)
            ->assertDontSee($vendor->base_address);

        // Suspend -> otomatis nonaktif & hilang dari direktori publik
        $this->actingAs($admin)
            ->patch(route('admin.vendors.verify', $vendor), [
                'verification_status' => 'suspended',
                'verification_note' => 'Evaluasi kepatuhan SOP.',
            ])
            ->assertRedirect(route('admin.vendors.show', $vendor));

        $vendor->refresh();
        $this->assertSame(VerificationStatus::Suspended, $vendor->verification_status);
        $this->assertFalse($vendor->is_available);
        $this->get('/mitra/'.$vendor->slug)->assertStatus(404);
    }
}
