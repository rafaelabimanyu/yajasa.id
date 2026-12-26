<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Vendor>
 */
class VendorFactory extends Factory
{
    public function definition(): array
    {
        $businessName = 'Usaha Jasa '.fake()->unique()->words(2, true);

        return [
            'user_id' => User::factory()->mitra(),
            'owner_name' => fake()->name(),
            'business_name' => $businessName,
            'slug' => Str::slug($businessName).'-'.fake()->unique()->numberBetween(10, 999),
            'team_size' => fake()->numberBetween(1, 6),
            'base_address' => 'Area layanan Jakarta Timur [DATA SEED]',
            'service_hours' => 'Senin–Sabtu, 08.00–17.00 WIB',
            'bio' => 'Profil usaha contoh untuk pengujian alur direktori dan rotasi penugasan [DATA SEED].',
            'verification_status' => VerificationStatus::Pending,
            'is_available' => true,
            'rating_avg' => 0.00,
            'rating_count' => 0,
            'completed_orders_count' => 0,
            'is_demo' => true,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Verified,
            'verified_at' => now(),
            'is_available' => true,
        ]);
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => false,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Suspended,
            'is_available' => false,
            'verification_note' => 'Akun ditangguhkan untuk pengujian [DATA SEED].',
        ]);
    }
}
