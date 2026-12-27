<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah data rekening & saldo siap tarik di tabel users (khusus Owner)
        Schema::table('users', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->after('phone');
            $table->string('account_number')->nullable()->after('bank_name');
            $table->string('account_holder_name')->nullable()->after('account_number');
            $table->boolean('is_bank_verified')->default(false)->after('account_holder_name');
            $table->unsignedBigInteger('available_balance')->default(0)->after('is_bank_verified');
        });

        // 2. Tambah status penahanan/pencairan dana di tabel bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payout_status')->default('held')->after('payment_status'); // held | released
            $table->timestamp('checked_in_at')->nullable()->after('payout_status');
        });

        // 3. Buat tabel withdrawals untuk riwayat tarik saldo Owner
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('amount');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_holder_name');
            $table->string('status')->default('pending'); // pending | completed | rejected
            $table->string('proof_image')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payout_status', 'checked_in_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name',
                'account_number',
                'account_holder_name',
                'is_bank_verified',
                'available_balance',
            ]);
        });
    }
};