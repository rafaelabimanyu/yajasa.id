<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database secara idempoten.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ServiceAreaSeeder::class,
            AdminUserSeeder::class,
        ]);

        if (! app()->isProduction()) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
