<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AssignmentStatus;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\OrderLog;
use App\Models\Review;
use App\Models\ServiceArea;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    /**
     * Data contoh untuk pengujian lokal/staging (selalu ditandai is_demo = true).
     * Dilarang menyimpan nomor HP pribadi asli maupun entitas terlarang.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $categories = Category::query()->pluck('id', 'slug');
        $areas = ServiceArea::query()->pluck('id', 'slug');

        if ($categories->isEmpty() || $areas->isEmpty()) {
            return;
        }

        $demoVendors = [
            [
                'email' => 'mitra.demo1@yajasa.local',
                'phone' => '6280000000101',
                'owner_name' => 'Hendra Pratama',
                'business_name' => 'Rapi Dingin Teknik',
                'slug' => 'rapi-dingin-teknik',
                'team_size' => 4,
                'base_address' => 'Area Cilangkap, Cipayung, Jakarta Timur [DATA SEED]',
                'service_hours' => 'Senin–Sabtu, 08.00–17.00 WIB',
                'bio' => 'Tim servis AC dan kelistrikan hunian serta kantor skala kecil [DATA SEED].',
                'status' => VerificationStatus::Verified,
                'is_available' => true,
                'last_assigned_at' => now()->subDays(3),
                'categories' => ['perbaikan-ac', 'instalasi-listrik'],
                'areas' => ['cipayung-jakarta-timur', 'ciracas-jakarta-timur', 'pasar-rebo-jakarta-timur'],
            ],
            [
                'email' => 'mitra.demo2@yajasa.local',
                'phone' => '6280000000102',
                'owner_name' => 'Bagus Santoso',
                'business_name' => 'Setia Arus Mandiri',
                'slug' => 'setia-arus-mandiri',
                'team_size' => 3,
                'base_address' => 'Area Ciracas, Jakarta Timur [DATA SEED]',
                'service_hours' => 'Senin–Minggu, 08.00–18.00 WIB',
                'bio' => 'Penanganan instalasi listrik, panel MCB, dan perawatan pompa air [DATA SEED].',
                'status' => VerificationStatus::Verified,
                'is_available' => true,
                'last_assigned_at' => null,
                'categories' => ['instalasi-listrik', 'servis-pompa-air'],
                'areas' => ['cipayung-jakarta-timur', 'ciracas-jakarta-timur', 'makasar-jakarta-timur'],
            ],
            [
                'email' => 'mitra.demo3@yajasa.local',
                'phone' => '6280000000103',
                'owner_name' => 'Rina Kurniasih',
                'business_name' => 'Bersih Teratur Home Care',
                'slug' => 'bersih-teratur-home-care',
                'team_size' => 6,
                'base_address' => 'Area Duren Sawit, Jakarta Timur [DATA SEED]',
                'service_hours' => 'Senin–Sabtu, 08.00–16.00 WIB',
                'bio' => 'Jasa kebersihan rumah tinggal dan ruang kantor terjadwal [DATA SEED].',
                'status' => VerificationStatus::Verified,
                'is_available' => true,
                'last_assigned_at' => now()->subDays(1),
                'categories' => ['kebersihan-rumah-kantor'],
                'areas' => ['duren-sawit-jakarta-timur', 'cakung-jakarta-timur', 'jatinegara-jakarta-timur'],
            ],
            [
                'email' => 'mitra.demo4@yajasa.local',
                'phone' => '6280000000104',
                'owner_name' => 'Dedi Supriadi',
                'business_name' => 'Karya Rapi Bangunan',
                'slug' => 'karya-rapi-bangunan',
                'team_size' => 5,
                'base_address' => 'Area Pasar Rebo, Jakarta Timur [DATA SEED]',
                'service_hours' => 'Senin–Sabtu, 07.30–16.30 WIB',
                'bio' => 'Renovasi ringan, perbaikan plafon, pintu, dan instalasi pipa [DATA SEED].',
                'status' => VerificationStatus::Verified,
                'is_available' => true,
                'last_assigned_at' => now()->subDays(5),
                'categories' => ['tukang-bangunan-renovasi', 'pipa-sanitasi', 'kunci-pintu'],
                'areas' => ['cipayung-jakarta-timur', 'pasar-rebo-jakarta-timur', 'kramat-jati-jakarta-timur'],
            ],
            [
                'email' => 'mitra.demo5@yajasa.local',
                'phone' => '6280000000105',
                'owner_name' => 'Wahyu Nugroho',
                'business_name' => 'Prima Dingin Depok',
                'slug' => 'prima-dingin-depok',
                'team_size' => 2,
                'base_address' => 'Area Cimanggis, Kota Depok [DATA SEED]',
                'service_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
                'bio' => 'Calon mitra servis AC dan pompa air yang masih menunggu verifikasi [DATA SEED].',
                'status' => VerificationStatus::Pending,
                'is_available' => false,
                'last_assigned_at' => null,
                'categories' => ['perbaikan-ac', 'servis-pompa-air'],
                'areas' => ['kota-depok', 'cipayung-jakarta-timur'],
            ],
        ];

        $vendorMap = [];
        $admin = User::query()->role(UserRole::Admin)->first();

        foreach ($demoVendors as $item) {
            $user = User::query()->firstOrNew(['email' => $item['email']]);
            if (! $user->exists) {
                $user->password = Str::random(24);
                $user->email_verified_at = now();
            }
            $user->name = $item['owner_name'];
            $user->phone = $item['phone'];
            $user->role = UserRole::Mitra;
            $user->is_active = true;
            $user->save();

            $vendor = Vendor::query()->firstOrNew(['slug' => $item['slug']]);
            $vendor->user_id = $user->id;
            $vendor->owner_name = $item['owner_name'];
            $vendor->business_name = $item['business_name'];
            $vendor->team_size = $item['team_size'];
            $vendor->base_address = $item['base_address'];
            $vendor->service_hours = $item['service_hours'];
            $vendor->bio = $item['bio'];
            $vendor->verification_status = $item['status'];
            $vendor->verified_at = $item['status'] === VerificationStatus::Verified ? now()->subDays(7) : null;
            $vendor->verified_by = $item['status'] === VerificationStatus::Verified ? $admin?->id : null;
            $vendor->is_available = $item['is_available'];
            $vendor->last_assigned_at = $item['last_assigned_at'];
            $vendor->is_demo = true;
            $vendor->save();

            $catIds = collect($item['categories'])
                ->map(fn (string $slug) => $categories->get($slug))
                ->filter()
                ->values()
                ->all();
            $areaIds = collect($item['areas'])
                ->map(fn (string $slug) => $areas->get($slug))
                ->filter()
                ->values()
                ->all();

            $vendor->categories()->syncWithoutDetaching($catIds);
            $vendor->serviceAreas()->syncWithoutDetaching($areaIds);

            $vendorMap[$item['slug']] = $vendor;
        }

        // Contoh tiket pesanan demo (idempoten berdasarkan ticket_code)
        $acCategoryId = $categories->get('perbaikan-ac');
        $cleanCategoryId = $categories->get('kebersihan-rumah-kantor');
        $cipayungAreaId = $areas->get('cipayung-jakarta-timur');
        $durenSawitAreaId = $areas->get('duren-sawit-jakarta-timur');

        if ($acCategoryId && $cipayungAreaId && isset($vendorMap['rapi-dingin-teknik'])) {
            $completedOrder = Order::query()->firstOrNew(['ticket_code' => 'YJ-20261220-DM01']);
            if (! $completedOrder->exists) {
                $completedOrder->category_id = $acCategoryId;
                $completedOrder->service_area_id = $cipayungAreaId;
                $completedOrder->assigned_vendor_id = $vendorMap['rapi-dingin-teknik']->id;
                $completedOrder->customer_name = 'Adi Prasetyo [DATA SEED]';
                $completedOrder->customer_phone = '6280000000901';
                $completedOrder->customer_phone_last4 = '0901';
                $completedOrder->address_detail = 'Alamat contoh wilayah Cilangkap [DATA SEED]';
                $completedOrder->address_landmark = 'Dekat fasilitas umum Cilangkap';
                $completedOrder->problem_summary = 'Perawatan cuci AC split 1 PK ruang kerja [DATA SEED].';
                $completedOrder->final_price = 120000;
                $completedOrder->contact_unlocked_at = now()->subDays(5);
                $completedOrder->status = OrderStatus::Completed;
                $completedOrder->completed_at = now()->subDays(4);
                $completedOrder->save();

                OrderAssignment::query()->firstOrCreate(
                    [
                        'order_id' => $completedOrder->id,
                        'rotation_round' => 1,
                        'vendor_id' => $vendorMap['rapi-dingin-teknik']->id,
                    ],
                    [
                        'assigned_by' => $admin?->id,
                        'attempt_no' => 1,
                        'status' => AssignmentStatus::Completed,
                        'offered_at' => now()->subDays(5)->subMinutes(10),
                        'expires_at' => now()->subDays(5)->addMinutes(5),
                        'responded_at' => now()->subDays(5),
                    ]
                );

                OrderLog::query()->create([
                    'order_id' => $completedOrder->id,
                    'actor_id' => $admin?->id,
                    'actor_role' => 'system',
                    'action' => 'order_seeded_completed',
                    'from_status' => OrderStatus::New->value,
                    'to_status' => OrderStatus::Completed->value,
                    'note' => 'Data contoh pesanan selesai [DATA SEED].',
                ]);

                Review::query()->firstOrCreate(
                    ['order_id' => $completedOrder->id],
                    [
                        'vendor_id' => $vendorMap['rapi-dingin-teknik']->id,
                        'reviewer_name' => 'Adi P.',
                        'rating' => 5,
                        'comment' => 'Pengerjaan tepat waktu dan area kerja dibersihkan kembali [DATA SEED].',
                        'is_published' => true,
                    ]
                );

                $vendorMap['rapi-dingin-teknik']->forceFill([
                    'rating_avg' => 5.00,
                    'rating_count' => 1,
                    'completed_orders_count' => 1,
                ])->save();
            }
        }

        if ($cleanCategoryId && $durenSawitAreaId) {
            $newOrder = Order::query()->firstOrNew(['ticket_code' => 'YJ-20261226-DM02']);
            if (! $newOrder->exists) {
                $newOrder->category_id = $cleanCategoryId;
                $newOrder->service_area_id = $durenSawitAreaId;
                $newOrder->customer_name = 'Sari Wulandari [DATA SEED]';
                $newOrder->customer_phone = '6280000000902';
                $newOrder->customer_phone_last4 = '0902';
                $newOrder->address_detail = 'Alamat contoh wilayah Duren Sawit [DATA SEED]';
                $newOrder->address_landmark = 'Area perumahan Duren Sawit';
                $newOrder->problem_summary = 'Pembersihan menyeluruh ruang tamu dan dapur pasca renovasi ringan [DATA SEED].';
                $newOrder->status = OrderStatus::New;
                $newOrder->save();

                OrderLog::query()->create([
                    'order_id' => $newOrder->id,
                    'actor_id' => null,
                    'actor_role' => 'customer',
                    'action' => 'order_created',
                    'from_status' => null,
                    'to_status' => OrderStatus::New->value,
                    'note' => 'Data contoh pesanan baru menunggu penugasan [DATA SEED].',
                ]);
            }
        }
    }
}
