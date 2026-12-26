<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah atribut role dan kontak pada tabel users bawaan Laravel.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 24)->nullable()->after('email');
            $table->string('role', 20)->default('customer')->after('phone');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');

            $table->index('phone', 'users_phone_idx');
            $table->index(['role', 'is_active'], 'users_role_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_phone_idx');
            $table->dropIndex('users_role_active_idx');
            $table->dropColumn(['phone', 'role', 'is_active', 'last_login_at']);
        });
    }
};
