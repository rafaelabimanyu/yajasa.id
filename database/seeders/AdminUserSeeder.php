<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun admin awal dari konfigurasi .env (tanpa hardcode password di repo).
     */
    public function run(): void
    {
        $email = (string) config('yajasa.admin_seed.email', 'admin@yajasa.id');
        $name = (string) config('yajasa.admin_seed.name', 'Administrator YaJasa');
        $phone = config('yajasa.admin_seed.phone');
        $password = (string) config('yajasa.admin_seed.password', '');

        $existing = User::query()->where('email', $email)->first();

        if ($existing !== null) {
            $existing->forceFill([
                'name' => $name,
                'phone' => $phone ?: $existing->phone,
                'role' => UserRole::Admin,
                'is_active' => true,
            ])->save();

            return;
        }

        if ($password === '' && app()->isProduction()) {
            $this->command?->warn('AdminUserSeeder dilewati: set YAJASA_ADMIN_PASSWORD di .env sebelum seeding produksi.');

            return;
        }

        $finalPassword = $password !== '' ? $password : Str::random(24);

        $user = new User([
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'password' => $finalPassword,
            'is_active' => true,
        ]);
        $user->role = UserRole::Admin;
        $user->email_verified_at = now();
        $user->save();

        if ($password === '') {
            $this->command?->warn("Akun admin demo dibuat ({$email}) dengan password acak sementara karena YAJASA_ADMIN_PASSWORD kosong.");
        }
    }
}
