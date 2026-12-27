<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kost;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HomiekostSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator Homiekost',
            'email' => 'admin@homiekost.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Akun Pemilik Kost (Mitra)
        $owner = User::create([
            'name' => 'Budi Santoso (Mitra)',
            'email' => 'owner@homiekost.com',
            'phone' => '081987654321',
            'role' => 'owner',
            'password' => Hash::make('password123'),
        ]);

        // 3. Buat Akun Pencari Kost (Tenant)
        User::create([
            'name' => 'Andrian Rahman (Penyewa)',
            'email' => 'tenant@homiekost.com',
            'phone' => '085123456789',
            'role' => 'tenant',
            'password' => Hash::make('password123'),
        ]);

        // 4. Buat Properti Kost Dummy milik Mitra
        $kost1 = Kost::create([
            'owner_id' => $owner->id,
            'name' => 'Homie Residence UDINUS',
            'slug' => Str::slug('Homie Residence UDINUS'),
            'type' => 'putra',
            'description' => 'Kost khusus putra eksklusif 5 menit berjalan kaki dari kampus UDINUS Semarang. Fasilitas lengkap dan dekat pusat kuliner.',
            'address' => 'Jl. Pendrikan Kidul No. 12',
            'city' => 'Semarang',
            'is_verified' => true,
        ]);

        Room::create([
            'kost_id' => $kost1->id,
            'room_name' => 'Kamar Deluxe AC & KM Dalam',
            'price_per_month' => 950000,
            'total_rooms' => 10,
            'available_rooms' => 3,
            'facilities' => ['WiFi 100Mbps', 'AC', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian', 'Kulkas Bersama'],
            'images' => ['https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80'],
        ]);

        $kost2 = Kost::create([
            'owner_id' => $owner->id,
            'name' => 'Kost Exquisite Anugerah',
            'slug' => Str::slug('Kost Exquisite Anugerah'),
            'type' => 'putri',
            'description' => 'Kost putri aman dengan sistem kartu akses dan CCTV 24 jam. Suasana tenang cocok untuk fokus belajar.',
            'address' => 'Jl. Kuningan Barat No. 45',
            'city' => 'Semarang',
            'is_verified' => true,
        ]);

        Room::create([
            'kost_id' => $kost2->id,
            'room_name' => 'Kamar Standard Window View',
            'price_per_month' => 1200000,
            'total_rooms' => 8,
            'available_rooms' => 1,
            'facilities' => ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Water Heater', 'Dapur Bersama'],
            'images' => ['https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80'],
        ]);

        $kost3 = Kost::create([
            'owner_id' => $owner->id,
            'name' => 'Pavilion Garden Kost Executive',
            'slug' => Str::slug('Pavilion Garden Kost Executive'),
            'type' => 'campur',
            'description' => 'Kost paviliun nyaman dekat Simpang Lima dengan parkir mobil luas dan fasilitas laundry gratis.',
            'address' => 'Jl. Ahmad Yani No. 88',
            'city' => 'Semarang',
            'is_verified' => true,
        ]);

        Room::create([
            'kost_id' => $kost3->id,
            'room_name' => 'Pavilion Suite Balcony',
            'price_per_month' => 1800000,
            'total_rooms' => 5,
            'available_rooms' => 2,
            'facilities' => ['WiFi', 'AC', 'Balkon Pribadi', 'TV Smart 32 inch', 'Parkir Mobil'],
            'images' => ['https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80'],
        ]);
    }
}