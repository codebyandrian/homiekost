@extends('layouts.dashboard')

@section('title', 'Dashboard Mitra - Homiekost')

@section('content')
    @php
        $ownerPkg = auth()->user()->getActivePackage();
        $isProOrAbove = in_array($ownerPkg, ['pro', 'enterprise']);
        $isEnterprise = $ownerPkg === 'enterprise';
    @endphp

    <div id="top" class="space-y-6"
         x-data="{
            activeTab: new URLSearchParams(window.location.search).get('tab') || 'overview',

            setTab(tabName) {
                this.activeTab = tabName;
                const url = new URL(window.location);
                url.searchParams.set('tab', tabName);
                url.hash = '';
                window.history.replaceState({}, '', url);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },

            confirmModal: false,
            modalType: 'approve',
            actionUrl: '',
            bookingCode: '',
            tenantName: '',
            openModal(type, url, code, name) {
                this.modalType = type;
                this.actionUrl = url;
                this.bookingCode = code;
                this.tenantName = name;
                this.confirmModal = true;
            },

            complaintModal: false,
            complaintActionUrl: '',
            complaintCode: '',
            complaintTitle: '',
            complaintStatus: 'in_progress',
            complaintResponse: '',
            openComplaintModal(url, code, title, status, response) {
                this.complaintActionUrl = url;
                this.complaintCode = code;
                this.complaintTitle = title;
                this.complaintStatus = status;
                this.complaintResponse = response;
                this.complaintModal = true;
            },

            announcementModal: false
         }"
         x-on:switch-owner-tab.window="setTab($event.detail)">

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
            <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-600 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Dinamis -->
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <span class="text-[11px] font-bold text-primary-600 uppercase tracking-wider bg-orange-50 px-3 py-1 rounded-full">
                    Portal Mitra Pemilik • Paket {{ ucfirst($ownerPkg) }}
                </span>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mt-2"
                    x-text="activeTab === 'overview' ? 'Ringkasan Bisnis Properti'
                        : (activeTab === 'bookings' ? 'Pengajuan Sewa Masuk'
                        : (activeTab === 'complaints' ? 'Komplain & Jadwal Survei'
                        : (activeTab === 'wallet' ? 'Saldo & Rekening Pencairan'
                        : (activeTab === 'billing' ? 'Tagihan & Pengingat WhatsApp'
                        : (activeTab === 'broadcast' ? 'Broadcast Promo & Pengumuman'
                        : 'Laporan Keuangan & Arus Kas'))))">
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Kelola operasional kost sesuai fitur paket kemitraan aktif milikmu.
                </p>
            </div>
            <a href="/owner/kosts"
                class="px-5 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition inline-flex items-center gap-2 self-start sm:self-auto">
                <span>Kelola Properti Kost</span>
            </a>
        </div>

        <!-- TAB 1: DASHBOARD UTAMA (Semua Paket) -->
        <div x-show="activeTab === 'overview'" class="space-y-6">
            @include('pages.dashboards.partials.owner.stats-cards')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-primary-600 text-[11px] font-bold">Sewa & Konfirmasi</span>
                        <h3 class="text-base font-extrabold text-gray-900 mt-3">{{ $pendingCount }} Pengajuan Pending</h3>
                        <p class="text-xs text-gray-500 mt-1">Tinjau dan setujui pengajuan sewa kamar dari calon penyewa.</p>
                    </div>
                    <button type="button" @click="setTab('bookings')"
                        class="w-full py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Lihat Pengajuan Sewa
                    </button>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold">Tagihan WA Otomatis</span>
                            @if(!$isProOrAbove)
                                <span class="text-[10px] font-extrabold text-primary-600">🔒 Pro</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-gray-900 mt-3">{{ $approvedBookings->count() }} Penghuni Aktif</h3>
                        <p class="text-xs text-gray-500 mt-1">Kirim pengingat tagihan jatuh tempo bulanan langsung via WhatsApp.</p>
                    </div>
                    <button type="button" @click="setTab('billing')"
                        class="w-full py-2.5 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        {{ $isProOrAbove ? 'Buka Tagihan WA' : 'Lihat Fitur Pro' }}
                    </button>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[11px] font-bold">Laporan Keuangan P&L</span>
                            @if(!$isEnterprise)
                                <span class="text-[10px] font-extrabold text-purple-700">🔒 Enterprise</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-gray-900 mt-3">
                            {{ $isEnterprise ? ($totalPeriodNet >= 0 ? '+' : '-') . 'Rp' . number_format(abs($totalPeriodNet), 0, ',', '.') : 'Analisis Laba Rugi' }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">Pantau grafik pendapatan, biaya operasional, dan margin profit bersih.</p>
                    </div>
                    <button type="button" @click="setTab('finance')"
                        class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition cursor-pointer">
                        {{ $isEnterprise ? 'Buka Laporan Keuangan' : 'Lihat Fitur Enterprise' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 2: PENGAJUAN SEWA MASUK (Semua Paket) -->
        <div x-show="activeTab === 'bookings'" style="display: none;">
            @include('pages.dashboards.partials.owner.booking-management')
        </div>

        <!-- TAB 3: KOMPLAIN & SURVEI (Semua Paket) -->
        <div x-show="activeTab === 'complaints'" style="display: none;">
            @include('pages.dashboards.partials.owner.complaints-and-surveys')
        </div>

        <!-- TAB 4: TAGIHAN & PENGINGAT WA (Pro & Enterprise) -->
        <div x-show="activeTab === 'billing'" style="display: none;">
            @if($isProOrAbove)
                @include('pages.dashboards.partials.owner.wa-billing-table')
            @else
                @include('pages.dashboards.partials.owner.locked-feature', [
                    'requiredTier' => 'Pro',
                    'featureTitle' => 'Tagihan & Pengingat Otomatis WhatsApp',
                    'featureDescription' => 'Kirim pengingat jatuh tempo sewa bulanan dengan format pesan resmi langsung ke WhatsApp penghuni dalam satu klik dan catat pelunasan bertahap secara otomatis.'
                ])
            @endif
        </div>

        <!-- Tab: Saldo & Rekening (Escrow & Withdraw) -->
        <div x-show="activeTab === 'wallet'" x-cloak>
            @include('pages.dashboards.partials.owner.wallet-section')
        </div>

        <!-- TAB 5: BROADCAST PROMO & PENGUMUMAN (Enterprise Only) -->
        <div x-show="activeTab === 'broadcast'" style="display: none;">
            @if($isEnterprise)
                @include('pages.dashboards.partials.owner.announcements-section')
            @else
                @include('pages.dashboards.partials.owner.locked-feature', [
                    'requiredTier' => 'Enterprise Ads',
                    'featureTitle' => 'Broadcast Promo & Papan Informasi Penghuni',
                    'featureDescription' => 'Sebarkan promo kamar kosong, informasi pemeliharaan, dan pengumuman penting ke seluruh penghuni maupun calon penyewa secara instan.'
                ])
            @endif
        </div>

        <!-- TAB 6: LAPORAN KEUANGAN P&L (Enterprise Only) -->
        <div x-show="activeTab === 'finance'" style="display: none;">
            @if($isEnterprise)
                @include('pages.dashboards.partials.owner.financial-report')
            @else
                @include('pages.dashboards.partials.owner.locked-feature', [
                    'requiredTier' => 'Enterprise Ads',
                    'featureTitle' => 'Executive Financial Report & Laba Rugi',
                    'featureDescription' => 'Pantau arus kas kotor, catat biaya operasional tiap kost, dan analisis profit margin bersih dilengkapi grafik perbandingan per properti.'
                ])
            @endif
        </div>

        <!-- Semua Modal Aksi Owner -->
        @include('pages.dashboards.partials.owner.action-modals')

    </div>
@endsection