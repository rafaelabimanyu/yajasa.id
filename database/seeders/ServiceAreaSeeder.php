<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ServiceArea;
use Illuminate\Database\Seeder;

class ServiceAreaSeeder extends Seeder
{
    /**
     * Seeder area layanan awal Jakarta Timur dan penyangga (idempoten).
     */
    public function run(): void
    {
        $areas = [
            ['name' => 'Cipayung', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'cipayung-jakarta-timur'],
            ['name' => 'Ciracas', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'ciracas-jakarta-timur'],
            ['name' => 'Pasar Rebo', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'pasar-rebo-jakarta-timur'],
            ['name' => 'Duren Sawit', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'duren-sawit-jakarta-timur'],
            ['name' => 'Makasar', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'makasar-jakarta-timur'],
            ['name' => 'Kramat Jati', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'kramat-jati-jakarta-timur'],
            ['name' => 'Cakung', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'cakung-jakarta-timur'],
            ['name' => 'Jatinegara', 'city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'slug' => 'jatinegara-jakarta-timur'],
            ['name' => 'Depok', 'city' => 'Kota Depok', 'province' => 'Jawa Barat', 'slug' => 'kota-depok'],
            ['name' => 'Bekasi Selatan', 'city' => 'Kota Bekasi', 'province' => 'Jawa Barat', 'slug' => 'bekasi-selatan'],
        ];

        foreach ($areas as $area) {
            ServiceArea::query()->updateOrCreate(
                ['slug' => $area['slug']],
                [
                    ...$area,
                    'is_active' => true,
                ]
            );
        }
    }
}
