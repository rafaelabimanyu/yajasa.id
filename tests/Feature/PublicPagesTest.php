<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderLog;
use App\Models\ServiceArea;
use App\Models\Vendor;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seluruh_rute_publik_utama_merender_200_tanpa_brand_terlarang(): void
    {
        $category = Category::query()->active()->firstOrFail();
        $vendor = Vendor::query()->verified()->firstOrFail();

        $urls = [
            '/',
            '/kategori',
            '/kategori/'.$category->slug,
            '/mitra',
            '/mitra/'.$vendor->slug,
            '/gabung-mitra',
            '/cara-kerja',
            '/tentang-kami',
            '/bantuan',
            '/kontak',
            '/pesan',
            '/lacak',
            '/sitemap.xml',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $content = (string) $response->getContent();
            $this->assertDoesNotMatchRegularExpression('/Jawa Jaya|Rootera|Drainusantara/i', $content, "String terlarang ditemukan di {$url}");
        }
    }

    public function test_slug_tidak_valid_atau_mitra_pending_mengembalikan_404(): void
    {
        $this->get('/kategori/tidak-ada')->assertStatus(404);
        $this->get('/mitra/tidak-ada')->assertStatus(404);

        $pendingVendor = Vendor::query()->where('verification_status', VerificationStatus::Pending->value)->firstOrFail();
        $this->get('/mitra/'.$pendingVendor->slug)->assertStatus(404);
    }

    public function test_direktori_dan_profil_mitra_tidak_membocorkan_kontak_pribadi(): void
    {
        $vendor = Vendor::query()->verified()->with('user')->firstOrFail();

        $this->get('/mitra')
            ->assertStatus(200)
            ->assertSee($vendor->business_name)
            ->assertDontSee((string) $vendor->user->phone)
            ->assertDontSee((string) $vendor->user->email)
            ->assertDontSee($vendor->base_address);

        $this->get('/mitra/'.$vendor->slug)
            ->assertStatus(200)
            ->assertSee($vendor->business_name)
            ->assertSee($vendor->owner_name)
            ->assertDontSee((string) $vendor->user->phone)
            ->assertDontSee((string) $vendor->user->email)
            ->assertDontSee($vendor->base_address);
    }

    public function test_json_ld_tersedia_di_beranda_kategori_dan_bantuan(): void
    {
        $category = Category::query()->active()->firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('"@type":"Organization"', false);

        $this->get('/kategori/'.$category->slug)
            ->assertStatus(200)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/bantuan')
            ->assertStatus(200)
            ->assertSee('"@type":"FAQPage"', false);
    }

    public function test_form_kontak_menyimpan_pesan_valid(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@yajasa.id',
            'subject' => 'Tanya jadwal layanan',
            'message' => 'Mohon informasi ketersediaan mitra di area Cipayung minggu ini.',
        ]);

        $response->assertRedirect(route('pages.contact'));
        $this->assertDatabaseHas(ContactMessage::class, [
            'name' => 'Budi Santoso',
            'phone' => '6281234567890',
            'subject' => 'Tanya jadwal layanan',
        ]);
    }

    public function test_form_pesan_membuat_tiket_baru_dan_bisa_dilacak_dengan_last4(): void
    {
        $category = Category::query()->active()->firstOrFail();
        $area = ServiceArea::query()->active()->firstOrFail();

        $response = $this->post('/pesan', [
            'category_id' => $category->id,
            'service_area_id' => $area->id,
            'customer_name' => 'Rizky Pratama',
            'customer_phone' => '081298765432',
            'address_detail' => 'Jalan Contoh No. 12, RT 02 RW 04, Cilangkap',
            'address_landmark' => 'Dekat taman lingkungan',
            'problem_summary' => 'Unit AC kurang dingin dan perlu pengecekan kebocoran pipa.',
        ]);

        $order = Order::query()->where('customer_name', 'Rizky Pratama')->firstOrFail();
        $response->assertRedirect(route('tracking.index', ['ticket' => $order->ticket_code]));
        $this->assertSame(OrderStatus::New, $order->status);
        $this->assertSame('5432', $order->customer_phone_last4);
        $this->assertDatabaseHas(OrderLog::class, [
            'order_id' => $order->id,
            'action' => 'order_created',
        ]);

        $this->post('/lacak', [
            'ticket_code' => $order->ticket_code,
            'phone_last4' => '5432',
        ])
            ->assertStatus(200)
            ->assertSee($order->ticket_code)
            ->assertSee($category->name);

        $this->post('/lacak', [
            'ticket_code' => $order->ticket_code,
            'phone_last4' => '0000',
        ])
            ->assertStatus(200)
            ->assertSee('tidak cocok');
    }

    public function test_halaman_error_404_bertema_yajasa(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('0812-9205-9125');
    }
}
