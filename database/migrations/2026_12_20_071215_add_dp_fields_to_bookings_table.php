<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'dp_amount')) {
                $table->unsignedBigInteger('dp_amount')->default(0)->after('total_price');
            }
            if (!Schema::hasColumn('bookings', 'remaining_amount')) {
                $table->unsignedBigInteger('remaining_amount')->default(0)->after('dp_amount');
            }
            if (!Schema::hasColumn('bookings', 'platform_fee')) {
                $table->unsignedBigInteger('platform_fee')->default(5000)->after('remaining_amount');
            }
            if (!Schema::hasColumn('bookings', 'is_dp_paid')) {
                $table->boolean('is_dp_paid')->default(false)->after('platform_fee');
            }
            if (!Schema::hasColumn('bookings', 'payment_expires_at')) {
                $table->timestamp('payment_expires_at')->nullable()->after('is_dp_paid');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('bookings', 'dp_amount') ? 'dp_amount' : null,
                Schema::hasColumn('bookings', 'remaining_amount') ? 'remaining_amount' : null,
                Schema::hasColumn('bookings', 'platform_fee') ? 'platform_fee' : null,
                Schema::hasColumn('bookings', 'is_dp_paid') ? 'is_dp_paid' : null,
                Schema::hasColumn('bookings', 'payment_expires_at') ? 'payment_expires_at' : null,
            ]);

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};