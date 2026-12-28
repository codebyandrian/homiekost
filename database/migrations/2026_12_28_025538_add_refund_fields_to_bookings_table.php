<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('refund_bank_name')->nullable()->after('payout_status');
            $table->string('refund_account_number')->nullable()->after('refund_bank_name');
            $table->string('refund_account_name')->nullable()->after('refund_account_number');
            $table->timestamp('refunded_at')->nullable()->after('refund_account_name');
        });

        // Pastikan payment_status & payout_status menerima 'refund_pending' dan 'refunded'
        DB::statement("ALTER TABLE bookings MODIFY COLUMN payment_status VARCHAR(30) DEFAULT 'unpaid'");
        DB::statement("ALTER TABLE bookings MODIFY COLUMN payout_status VARCHAR(30) DEFAULT 'held'");
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'refund_bank_name',
                'refund_account_number',
                'refund_account_name',
                'refunded_at',
            ]);
        });
    }
};