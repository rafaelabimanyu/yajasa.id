<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 24)->unique();
            $table->foreignId('customer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_area_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->string('preferred_vendor_slug', 160)->nullable();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 24);
            $table->char('customer_phone_last4', 4);
            $table->string('customer_email', 160)->nullable();
            $table->text('address_detail');
            $table->string('address_landmark', 180)->nullable();
            $table->text('problem_summary');
            $table->dateTime('preferred_schedule')->nullable();
            $table->unsignedBigInteger('estimate_min')->nullable();
            $table->unsignedBigInteger('estimate_max')->nullable();
            $table->unsignedBigInteger('final_price')->nullable();
            $table->string('evidence_path', 255)->nullable();
            $table->timestamp('contact_unlocked_at')->nullable();
            $table->string('status', 32)->default('new');
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason', 255)->nullable();
            $table->timestamps();

            $table->index(['ticket_code', 'customer_phone_last4'], 'orders_tracking_idx');
            $table->index(['status', 'created_at'], 'orders_status_created_idx');
            $table->index(['category_id', 'service_area_id', 'status'], 'orders_cat_area_status_idx');
            $table->index(['assigned_vendor_id', 'status'], 'orders_vendor_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
