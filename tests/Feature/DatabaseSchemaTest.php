<?php

declare(strict_types=1);

namespace Tests\Feature;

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
use App\Services\OrderCodeService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_inti_dan_pivot_tersedia(): void
    {
        foreach ([
            'users',
            'categories',
            'service_areas',
            'vendors',
            'category_vendor',
            'service_area_vendor',
            'orders',
            'order_assignments',
            'order_logs',
            'reviews',
            'contact_messages',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }
    }

    public function test_seeder_bersifat_idempoten_saat_dijalankan_dua_kali(): void
    {
        $this->seed(DatabaseSeeder::class);

        $firstCounts = [
            'categories' => Category::query()->count(),
            'areas' => ServiceArea::query()->count(),
            'vendors' => Vendor::query()->count(),
            'orders' => Order::query()->count(),
            'assignments' => OrderAssignment::query()->count(),
            'logs' => OrderLog::query()->count(),
            'reviews' => Review::query()->count(),
            'admins' => User::query()->role(UserRole::Admin)->count(),
        ];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($firstCounts, [
            'categories' => Category::query()->count(),
            'areas' => ServiceArea::query()->count(),
            'vendors' => Vendor::query()->count(),
            'orders' => Order::query()->count(),
            'assignments' => OrderAssignment::query()->count(),
            'logs' => OrderLog::query()->count(),
            'reviews' => Review::query()->count(),
            'admins' => User::query()->role(UserRole::Admin)->count(),
        ]);

        $this->assertGreaterThan(0, $firstCounts['categories']);
        $this->assertGreaterThan(0, $firstCounts['areas']);
        $this->assertSame(1, $firstCounts['admins']);
        $this->assertSame(0, Vendor::query()->where('is_demo', false)->count());
    }

    public function test_order_code_service_menghasilkan_format_valid(): void
    {
        $code = app(OrderCodeService::class)->generate();

        $this->assertMatchesRegularExpression('/^YJ-\d{8}-[A-Z2-9]{4}$/', $code);
    }

    public function test_urutan_rotasi_adil_dan_filter_eligibility(): void
    {
        $category = Category::query()->create([
            'name' => 'Perbaikan AC',
            'slug' => 'perbaikan-ac',
            'short_description' => 'Layanan AC',
        ]);
        $area = ServiceArea::query()->create([
            'name' => 'Cipayung',
            'city' => 'Jakarta Timur',
            'slug' => 'cipayung',
        ]);

        $recent = Vendor::factory()->verified()->create(['last_assigned_at' => now()->subHour()]);
        $oldest = Vendor::factory()->verified()->create(['last_assigned_at' => now()->subDays(3)]);
        $neverAssigned = Vendor::factory()->verified()->create(['last_assigned_at' => null]);
        $pending = Vendor::factory()->create(['verification_status' => VerificationStatus::Pending]);
        $unavailable = Vendor::factory()->verified()->unavailable()->create();

        foreach ([$recent, $oldest, $neverAssigned, $pending, $unavailable] as $vendor) {
            $vendor->categories()->attach($category->id);
            $vendor->serviceAreas()->attach($area->id);
        }

        $eligibleIds = Vendor::query()
            ->eligibleForRotation($category->id, $area->id)
            ->pluck('id')
            ->all();

        $this->assertSame([$neverAssigned->id, $oldest->id, $recent->id], $eligibleIds);
    }

    public function test_constraint_unik_order_assignments_dan_append_only_order_logs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $order = Order::query()->where('status', OrderStatus::New->value)->firstOrFail();
        $vendor = Vendor::query()->verified()->firstOrFail();

        OrderAssignment::query()->create([
            'order_id' => $order->id,
            'vendor_id' => $vendor->id,
            'attempt_no' => 1,
            'rotation_round' => 1,
            'status' => AssignmentStatus::Offered,
            'offered_at' => now(),
            'expires_at' => now()->addMinutes(15),
        ]);

        try {
            OrderAssignment::query()->create([
                'order_id' => $order->id,
                'vendor_id' => $vendor->id,
                'attempt_no' => 2,
                'rotation_round' => 1,
                'status' => AssignmentStatus::Offered,
                'offered_at' => now(),
                'expires_at' => now()->addMinutes(15),
            ]);
            $this->fail('Duplikat penugasan pada putaran yang sama seharusnya ditolak.');
        } catch (QueryException) {
            $this->assertTrue(true);
        }

        $log = OrderLog::query()->create([
            'order_id' => $order->id,
            'actor_role' => 'system',
            'action' => 'offer_sent',
            'from_status' => OrderStatus::New->value,
            'to_status' => OrderStatus::AwaitingPartner->value,
        ]);

        try {
            $log->update(['note' => 'Diubah']);
            $this->fail('order_logs tidak boleh diubah.');
        } catch (LogicException) {
            $this->assertTrue(true);
        }

        try {
            $log->delete();
            $this->fail('order_logs tidak boleh dihapus.');
        } catch (LogicException) {
            $this->assertTrue(true);
        }
    }
}
