<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan ENUM status mendukung checkout_requested dan completed
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'checkout_requested', 'completed') NOT NULL DEFAULT 'pending'");

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'checkout_date')) {
                $table->date('checkout_date')->nullable()->after('due_date');
            }
            if (!Schema::hasColumn('bookings', 'checkout_reason')) {
                $table->text('checkout_reason')->nullable()->after('checkout_date');
            }
            if (!Schema::hasColumn('bookings', 'checked_out_at')) {
                $table->timestamp('checked_out_at')->nullable()->after('checkout_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['checkout_date', 'checkout_reason', 'checked_out_at']);
        });
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
    }
};