@extends('layouts.app')

@section('title', 'Portal Penyewa - Homiekost')

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<div class="bg-gray-50/60 min-h-screen py-8 sm:py-10" x-data="{ 
    reviewModal: false, 
    actionUrl: '', 
    kostTitle: '',
    statusFilter: 'all',
    complaintModal: false,
    renewModal: false,
    renewUrl: '',
    renewKostName: ''
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-700 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Sapaan Personal -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-orange-100 px-3 py-1 rounded-full">Dashboard Penyewa</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mt-2">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Pantau status hunian aktif, jadwal pembayaran sewa, dan riwayat transaksimu di satu tempat.</p>
            </div>
            <a href="/#cari" class="px-5 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <span>Cari Kost Lainnya</span>
            </a>
        </div>

        <!-- 1. Kartu Statistik & Banner Hunian Aktif -->
        @include('pages.dashboards.partials.tenant.stats-and-active-stay')

        <!-- 2. Daftar Riwayat & Tagihan Sewa -->
        @include('pages.dashboards.partials.tenant.booking-list')

        <!-- 3. Layanan Komplain & Jadwal Survei -->
        @include('pages.dashboards.partials.tenant.complaints-and-surveys')

        <!-- 4. Wishlist Kost Tersimpan & Papan Pengumuman Kost -->
        @include('pages.dashboards.partials.tenant.wishlist-and-bulletin')

        <!-- 5. Semua Modal Aksi (Ulasan, Komplain, Perpanjang Sewa) -->
        @include('pages.dashboards.partials.tenant.action-modals')

    </div>
</div>
@endsection