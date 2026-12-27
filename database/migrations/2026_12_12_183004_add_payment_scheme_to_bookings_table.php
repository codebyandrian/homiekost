<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('payment_scheme', ['full', 'monthly'])->default('full')->after('duration_months');
            $table->unsignedInteger('paid_months')->default(0)->after('payment_scheme');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_scheme', 'paid_months']);
        });
    }
};