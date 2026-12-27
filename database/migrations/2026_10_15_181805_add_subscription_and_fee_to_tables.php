<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fitur paket langganan di akun Pemilik Kost
        Schema::table('users', function (Blueprint $table) {
            $table->string('package_type')->default('starter'); // starter, pro, enterprise
            $table->timestamp('package_expires_at')->nullable();
        });

        // Simpan rincian platform fee di transaksi sewa
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('platform_fee')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['package_type', 'package_expires_at']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('platform_fee');
        });
    }
};