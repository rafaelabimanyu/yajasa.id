<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seeder kategori jasa awal (idempoten).
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Perbaikan AC',
                'slug' => 'perbaikan-ac',
                'icon' => 'snowflake',
                'short_description' => 'Cuci AC, isi freon, pengecekan kebocoran, dan bongkar pasang unit hunian maupun kantor.',
                'description' => 'Layanan perawatan dan perbaikan AC split maupun inverter oleh mitra teknisi terverifikasi sesuai area kunjungan.',
                'estimate_note' => 'Biaya akhir dikonfirmasi setelah pemeriksaan kondisi unit di lokasi.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Instalasi Listrik',
                'slug' => 'instalasi-listrik',
                'icon' => 'bolt',
                'short_description' => 'Pemasangan titik lampu, stop kontak, panel MCB, serta penelusuran gangguan korsleting.',
                'description' => 'Penanganan instalasi dan perbaikan kelistrikan rumah tangga serta ruang usaha dengan prosedur keamanan standar.',
                'estimate_note' => 'Estimasi menyesuaikan jumlah titik instalasi dan kebutuhan material.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pipa & Sanitasi',
                'slug' => 'pipa-sanitasi',
                'icon' => 'droplet',
                'short_description' => 'Perbaikan keran bocor, instalasi saluran air bersih, penggantian kloset, dan pemeliharaan saluran.',
                'description' => 'Layanan pemeliharaan pipa air bersih dan perlengkapan sanitasi rumah maupun tempat usaha.',
                'estimate_note' => 'Estimasi ditentukan dari tingkat akses pipa dan komponen yang diganti.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Tukang Bangunan & Renovasi',
                'slug' => 'tukang-bangunan-renovasi',
                'icon' => 'hammer',
                'short_description' => 'Perbaikan plafon, pengecatan, pemasangan keramik, serta renovasi ringan bangunan.',
                'description' => 'Pengerjaan perbaikan struktural ringan dan finishing rumah atau ruko oleh tim tukang berpengalaman.',
                'estimate_note' => 'Rincian biaya disepakati setelah survei volume pekerjaan.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Kebersihan Rumah & Kantor',
                'slug' => 'kebersihan-rumah-kantor',
                'icon' => 'sparkles',
                'short_description' => 'Pembersihan rutin, deep cleaning pasca renovasi, serta perapian ruang kerja.',
                'description' => 'Layanan kebersihan terjadwal maupun sekali panggil untuk rumah tinggal, apartemen, dan kantor.',
                'estimate_note' => 'Tarif mengikuti luas area dan jumlah personel yang ditugaskan.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Servis Pompa Air',
                'slug' => 'servis-pompa-air',
                'icon' => 'gauge',
                'short_description' => 'Perbaikan pompa air mati, suara kasar, pemasangan toren, dan penggantian otomatis tekanan.',
                'description' => 'Diagnosis dan perbaikan pompa air dangkal maupun jet pump beserta instalasi pelengkap.',
                'estimate_note' => 'Harga suku cadang diinformasikan sebelum penggantian dilakukan.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Kunci & Pintu',
                'slug' => 'kunci-pintu',
                'icon' => 'key',
                'short_description' => 'Perbaikan engsel, penggantian silinder kunci, penyetelan pintu geser, dan pengaman tambahan.',
                'description' => 'Layanan perbaikan mekanisme pintu kayu, aluminium, serta penggantian perangkat kunci hunian dan toko.',
                'estimate_note' => 'Estimasi bergantung pada jenis kunci dan kondisi daun pintu.',
                'sort_order' => 7,
            ],
        ];

        foreach ($categories as $item) {
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'is_active' => true,
                ]
            );
        }
    }
}
