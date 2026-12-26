<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Riwayat single-partner rotation dan offer timeout per pesanan.
     */
    public function up(): void
    {
        Schema::create('order_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('attempt_no')->default(1);
            $table->unsignedSmallInteger('rotation_round')->default(1);
            $table->string('status', 24)->default('offered');
            $table->timestamp('offered_at');
            $table->timestamp('expires_at');
            $table->timestamp('responded_at')->nullable();
            $table->string('reject_reason', 255)->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'rotation_round', 'vendor_id'], 'oa_order_round_vendor_unique');
            $table->index(['status', 'expires_at'], 'oa_status_expires_idx');
            $table->index(['vendor_id', 'status', 'offered_at'], 'oa_vendor_status_offered_idx');
            $table->index(['order_id', 'status'], 'oa_order_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_assignments');
    }
};
