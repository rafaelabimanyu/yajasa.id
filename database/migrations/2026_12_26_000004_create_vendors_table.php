<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel profil bisnis mitra beserta pivot kategori dan area layanan.
     */
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->string('owner_name', 120);
            $table->string('business_name', 140);
            $table->string('slug', 160)->unique();
            $table->unsignedSmallInteger('team_size')->default(1);
            $table->text('base_address');
            $table->string('service_hours', 120)->nullable();
            $table->text('bio')->nullable();
            $table->string('verification_status', 24)->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('verification_note')->nullable();
            $table->boolean('is_available')->default(true);
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->unsignedInteger('rating_count')->default(0);
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->timestamp('last_assigned_at')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index(['verification_status', 'is_available', 'last_assigned_at'], 'vendors_rotation_idx');
            $table->index(['verification_status', 'rating_avg', 'completed_orders_count'], 'vendors_directory_idx');
        });

        Schema::create('category_vendor', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();

            $table->primary(['category_id', 'vendor_id']);
        });

        Schema::create('service_area_vendor', function (Blueprint $table) {
            $table->foreignId('service_area_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();

            $table->primary(['service_area_id', 'vendor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_area_vendor');
        Schema::dropIfExists('category_vendor');
        Schema::dropIfExists('vendors');
    }
};
