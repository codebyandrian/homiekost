@extends('layouts.app')

@section('title', $kost->name . ' - Homiekost')

@section('content')
    <div class="bg-gray-50/60 py-6 sm:py-10" x-data="{ 
    pricePerMonth: {{ $mainRoom ? $mainRoom->price_per_month : 0 }},
    duration: 1,
    paymentScheme: 'full',
    paymentMethod: 'midtrans',
    get effectiveMonths() {
        return (this.duration > 1 && this.paymentScheme === 'monthly') ? 1 : this.duration;
    },
    get totalPrice() { 
        let fee = this.paymentMethod === 'midtrans' ? 5000 : 0;
        return (this.pricePerMonth * this.effectiveMonths) + fee; 
    }
}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb Kembali -->
            <div class="mb-4">
                <a href="/"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-primary-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <!-- 1. Galeri Bento Full-Width di Atas -->
            @include('pages.kost.partials.gallery')

            <!-- Main Content Layout (2 Columns: Kiri Info Kost, Kanan Booking & Survei) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Column -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- Header Judul & Alamat Kost -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span
                                    class="px-3 py-1 rounded-xl text-xs font-bold uppercase tracking-wider text-white 
                    {{ strtolower($kost->type) === 'putra' ? 'bg-blue-500' : (strtolower($kost->type) === 'putri' ? 'bg-pink-500' : 'bg-purple-500') }}">
                                    Kost {{ ucfirst($kost->type) }}
                                </span>
                                <span
                                    class="flex items-center gap-1 text-xs font-bold text-gray-800 bg-gray-50 px-2.5 py-1 rounded-xl border border-gray-200/70">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                        class="w-3.5 h-3.5 text-amber-400">
                                        <path
                                            d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                    </svg>
                                    {{ $kost->average_rating }} (Verifikasi Homiekost)
                                </span>
                            </div>

                            <!-- Tombol Wishlist (Love) -->
                            @auth
                                @if(auth()->user()->role === 'tenant')
                                                @php
                                                    $isWishlisted = \App\Models\Wishlist::where('tenant_id', auth()->id())
                                                        ->where('kost_id', $kost->id)
                                                        ->exists();
                                                @endphp
                                                <form action="/tenant/wishlists/{{ $kost->id }}/toggle" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer
                                                {{ $isWishlisted
                                    ? 'bg-red-50 border-red-200 text-red-600'
                                    : 'bg-gray-50 hover:bg-orange-50 border-gray-200 hover:border-orange-200 text-gray-700 hover:text-primary-600' }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor"
                                                            class="w-4 h-4 {{ $isWishlisted ? 'text-red-500' : '' }}">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                                        </svg>
                                                        <span>{{ $isWishlisted ? 'Tersimpan' : 'Simpan' }}</span>
                                                    </button>
                                                </form>
                                @endif
                            @else
                                <a href="/login"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 bg-gray-50 hover:bg-orange-50 text-gray-700 hover:text-primary-600 text-xs font-bold transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                    <span>Simpan</span>
                                </a>
                            @endauth
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">{{ $kost->name }}</h1>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1.5 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor" class="w-4 h-4 text-primary-500 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            {{ $kost->address }}, {{ $kost->city }}
                        </p>
                    </div>

                    <!-- 2. Deskripsi Properti -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-3">
                        <h3 class="text-lg font-bold text-gray-900">Deskripsi Properti</h3>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $kost->description }}
                        </p>
                    </div>

                    <!-- 3. Fasilitas Kamar & Properti -->
                    @include('pages.kost.partials.facilities')

                    <!-- 4. Lokasi & Peta Interaktif -->
                    @include('pages.kost.partials.location')

                    <!-- 5. Tata Tertib Kost -->
                    @include('pages.kost.partials.rules')

                    <!-- 6. Owner Card -->
                    <div
                        class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-2xl bg-primary-100 text-primary-600 flex items-center justify-center font-extrabold text-base">
                                {{ strtoupper(substr($kost->owner->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400">Pemilik Properti (Mitra)</p>
                                <h4 class="font-bold text-gray-900 text-sm sm:text-base">{{ $kost->owner->name }}</h4>
                            </div>
                        </div>
                        <span
                            class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-xl border border-emerald-100">
                            Mitra Terverifikasi
                        </span>
                    </div>

                    <!-- 7. Section Ulasan Penghuni -->
                    @include('pages.kost.partials.reviews')

                </div>

                <!-- Right Column: Floating Widget (Ajukan Sewa + WA + Survei) -->
                @include('pages.kost.partials.booking-sidebar')

            </div>

        </div>
    </div>
@endsection