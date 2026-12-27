<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Kost;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::create([
            'name' => 'Administrator Homiekost',
            'email' => 'admin@homiekost.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081299998888',
        ]);

        // 2. Akun Mitra (Owner)
        $owner = User::create([
            'name' => 'Budi Santoso (Mitra Pemilik)',
            'email' => 'owner@homiekost.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'phone' => '085123456789',
        ]);

        // 3. Akun Pencari Kost (Tenant)
        $tenant = User::create([
            'name' => 'Andrian Rahman (Penyewa)',
            'email' => 'tenant@homiekost.com',
            'password' => Hash::make('password123'),
            'role' => 'tenant',
            'phone' => '081377776666',
        ]);

        // 4. Data Kost 1 (Terverifikasi)
        $kost1 = Kost::create([
            'owner_id' => $owner->id,
            'name' => 'Homie Residence UDINUS',
            'slug' => 'homie-residence-udinus',
            'type' => 'campur',
            'description' => 'Kost eksklusif dekat kampus UDINUS Semarang. Lingkungan bersih, tenang, aman dengan CCTV 24 jam dan akses jalan luas.',
            'address' => 'Jl. Pendrikan Kidul No. 12, Sekitar UDINUS',
            'city' => 'Semarang',
            'is_verified' => true,
        ]);

        $room1 = Room::create([
            'kost_id' => $kost1->id,
            'room_name' => 'Kamar Deluxe AC & KM Dalam',
            'price_per_month' => 950000,
            'total_rooms' => 8,
            'available_rooms' => 7,
            'facilities' => ['WiFi 100Mbps', 'AC', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian', 'Meja Belajar'],
            'images' => ['https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80'],
        ]);

        // 5. Data Kost 2 (Terverifikasi)
        $kost2 = Kost::create([
            'owner_id' => $owner->id,
            'name' => 'Kost Putri Annisa Simpang Lima',
            'slug' => 'kost-putri-annisa-simpang-lima',
            'type' => 'putri',
            'description' => 'Khusus putri mahasiswi/pekerja. Lokasi sangat strategis dekat pusat perbelanjaan dan akses transportasi umum.',
            'address' => 'Jl. Ahmad Yani No. 45, Simpang Lima',
            'city' => 'Semarang',
            'is_verified' => true,
        ]);

        Room::create([
            'kost_id' => $kost2->id,
            'room_name' => 'Kamar Standard Fan',
            'price_per_month' => 650000,
            'total_rooms' => 5,
            'available_rooms' => 5,
            'facilities' => ['WiFi', 'Kipas Angin', 'Kamar Mandi Luar', 'Kasur', 'Lemari'],
            'images' => ['https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80'],
        ]);

        // 6. Data Booking Approved & Review Dummy
        $booking = Booking::create([
            'booking_code' => 'HMK-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
            'tenant_id' => $tenant->id,
            'room_id' => $room1->id,
            'start_date' => date('Y-m-d'),
            'duration_months' => 3,
            'total_price' => 2850000,
            'status' => 'approved',
            'payment_status' => 'paid',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'tenant_id' => $tenant->id,
            'kost_id' => $kost1->id,
            'rating' => 5,
            'comment' => 'Kostnya sangat bersih, fasilitas AC dingin, dan pemilik kost sangat ramah dan responsif!',
        ]);
    }
}