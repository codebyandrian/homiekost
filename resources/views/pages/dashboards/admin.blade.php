@extends('layouts.dashboard')

@section('title', 'Admin Panel - Homiekost')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: '{{ request('tab', 'overview') }}',
    confirmModal: false,
    modalType: 'verify',
    actionUrl: '',
    kostName: '',
    ownerName: '',
    userFilter: 'all',
    bookingFilter: 'all',
    openModal(type, url, name, owner) {
        this.modalType = type;
        this.actionUrl = url;
        this.kostName = name;
        this.ownerName = owner;
        this.confirmModal = true;
    }
}">

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-700 font-bold flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-600 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Header Halaman -->
    <div>
        <span class="text-[11px] font-extrabold text-primary-600 uppercase tracking-wider bg-orange-100 px-3 py-1 rounded-full">Panel Administrator</span>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mt-2"
            x-text="activeTab === 'overview' ? 'Ringkasan Eksekutif Homiekost'
                : (activeTab === 'properties' ? 'Verifikasi & Manajemen Properti'
                : (activeTab === 'revenue' ? 'Pendapatan & Paket Mitra'
                : (activeTab === 'bookings' ? 'Monitoring Transaksi Booking'
                : activeTab === 'payouts' ? 'Pencairan & Verifikasi Rekening' 
                : 'Manajemen Pengguna Platform')))">
        </h1>
        <p class="text-xs text-gray-500 mt-0.5">Kelola verifikasi properti, transaksi sewa, dan pendapatan platform di satu tempat.</p>
    </div>

    <!-- 1. TAB OVERVIEW -->
    <div x-show="activeTab === 'overview'" class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <span class="text-xs font-semibold text-gray-400 uppercase">Total Omzet Platform</span>
                <p class="text-2xl font-extrabold text-emerald-600 mt-2">Rp{{ number_format($totalPlatformIncome, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-400 mt-1 block">Fee + Langganan Mitra</span>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <span class="text-xs font-semibold text-gray-400 uppercase">Antrean Verifikasi</span>
                <p class="text-2xl font-extrabold text-amber-500 mt-2">{{ $pendingCount }} Properti</p>
                <a href="/admin/dashboard?tab=properties" class="text-[11px] font-bold text-primary-600 hover:underline mt-1 inline-block">Tinjau sekarang →</a>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <span class="text-xs font-semibold text-gray-400 uppercase">Total Kost Terdaftar</span>
                <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $totalKosts }} Properti</p>
                <span class="text-[11px] text-gray-400 mt-1 block">{{ $verifiedKosts->count() }} sudah tayang</span>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <span class="text-xs font-semibold text-gray-400 uppercase">Total Pengguna</span>
                <p class="text-2xl font-extrabold text-primary-500 mt-2">{{ $totalUsers }} User</p>
                <span class="text-[11px] text-gray-400 mt-1 block">{{ $totalOwners }} Mitra • {{ $totalTenants }} Penyewa</span>
            </div>
        </div>

        @include('pages.dashboards.partials.admin.properties-table', ['onlyPending' => true])
    </div>

    <!-- 2. TAB PROPERTI & VERIFIKASI -->
    <div x-show="activeTab === 'properties'" x-cloak class="space-y-6">
        @include('pages.dashboards.partials.admin.properties-table', ['onlyPending' => false])
    </div>

    <!-- 3. TAB PENDAPATAN & PAKET MITRA -->
    <div x-show="activeTab === 'revenue'" x-cloak class="space-y-6">
        @include('pages.dashboards.partials.admin.revenue-section')
    </div>

    <!-- 4. TAB TRANSAKSI BOOKING -->
    <div x-show="activeTab === 'bookings'" x-cloak class="space-y-6">
        @include('pages.dashboards.partials.admin.bookings-table')
    </div>

    <!-- 5. TAB PENGGUNA -->
    <div x-show="activeTab === 'users'" x-cloak class="space-y-6">
        @include('pages.dashboards.partials.admin.users-table')
    </div>

    <!-- 6. TAB PENCAIRAN & REKENING -->
    <div x-show="activeTab === 'payouts'" x-cloak class="space-y-6">
        @include('pages.dashboards.partials.admin.payouts-section')
    </div>

    <!-- Modal Konfirmasi Verifikasi / Penolakan -->
    <div x-show="confirmModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
        <div @click.away="confirmModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 text-center space-y-5">
            <div class="mx-auto w-14 h-14 rounded-2xl flex items-center justify-center"
                 :class="modalType === 'verify' ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <h3 class="text-xl font-extrabold text-gray-900" x-text="modalType === 'verify' ? 'Konfirmasi Verifikasi' : 'Konfirmasi Penolakan'"></h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                    Apakah kamu yakin ingin <span class="font-bold" :class="modalType === 'verify' ? 'text-emerald-600' : 'text-red-600'" x-text="modalType === 'verify' ? 'menyetujui & mempublikasi' : 'menolak & menghapus'"></span> properti <strong x-text="kostName" class="text-gray-900"></strong> milik <strong x-text="ownerName" class="text-primary-600"></strong>?
                </p>
            </div>

            <form :action="actionUrl" method="POST" class="grid grid-cols-2 gap-3 pt-2">
                @csrf
                <template x-if="modalType === 'reject'">
                    @method('DELETE')
                </template>
                <button type="button" @click="confirmModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit"
                        :class="modalType === 'verify' ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'"
                        class="py-3 px-4 font-bold text-xs rounded-xl transition cursor-pointer"
                        x-text="modalType === 'verify' ? 'Ya, Publikasikan' : 'Ya, Hapus'">
                </button>
            </form>
        </div>
    </div>

</div>
@endsection