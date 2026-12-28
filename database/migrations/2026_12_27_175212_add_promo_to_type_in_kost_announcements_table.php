<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    DB::statement("ALTER TABLE kost_announcements MODIFY COLUMN type ENUM('info', 'maintenance', 'urgent', 'promo') NOT NULL DEFAULT 'info'");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kost_announcements', function (Blueprint $table) {
            //
        });
    }
};
