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
        Schema::table('bookings', function (Blueprint $table) {
        $table->string('payment_method')->default('cash'); // 'cash' atau 'midtrans'
        $table->string('snap_token')->nullable();
        $table->date('due_date')->nullable(); // Tanggal jatuh tempo bayar berikutnya
        });

        Schema::table('rooms', function (Blueprint $table) {
            // Menyimpan array JSON foto dengan kategori: ['cover' => '..', 'room' => '..', 'bathroom' => '..', 'facility' => '..']
            $table->json('categorized_images')->nullable(); 
        });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
