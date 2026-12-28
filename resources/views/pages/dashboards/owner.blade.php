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

        <!-- Floating Toast Messages (Pojok Kanan Atas - Tidak Menggeser Layout) -->
        @if(session('success'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 4000)"
                 x-on:switch-owner-tab.window="show = false"
                 x-show="show"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                 class="fixed top-5 right-5 z-[100] max-w-sm w-[calc(100%-2.5rem)] sm:w-auto p-4 bg-white/95 backdrop-blur-md border border-emerald-200 shadow-xl shadow-gray-900/10 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-gray-800 leading-snug">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-700 cursor-pointer shrink-0 p-1 rounded-lg hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 6000)"
                 x-on:switch-owner-tab.window="show = false"
                 x-show="show"
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                 class="fixed top-5 right-5 z-[100] max-w-sm w-[calc(100%-2.5rem)] sm:w-auto p-4 bg-white/95 backdrop-blur-md border border-red-200 shadow-xl shadow-gray-900/10 rounded-2xl text-xs sm:text-sm text-red-600 font-bold flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <span class="text-gray-800 leading-snug">{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-700 cursor-pointer shrink-0 p-1 rounded-lg hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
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

            @php
                $recentPendingBookings = $bookings->where('status', 'pending')->take(2);
                $upcomingDueBookings = $approvedBookings->filter(fn($b) => !empty($b->due_date))
                    ->sortBy('due_date')
                    ->take(2);
                $totalCashflow = max(1, $totalPeriodIncome + $totalPeriodExpense);
                $incomePct = round(($totalPeriodIncome / $totalCashflow) * 100);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                
                <!-- Card 1: Pengajuan Sewa Terbaru (Mini Action List) -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-primary-600 text-[11px] font-bold">Perlu Tindakan</span>
                            @if($pendingCount > 0)
                                <span class="text-[11px] font-extrabold text-primary-600">{{ $pendingCount }} Pending</span>
                            @else
                                <span class="text-[11px] font-bold text-emerald-600">Semua beres</span>
                            @endif
                        </div>

                        @if($recentPendingBookings->isNotEmpty())
                            <div class="space-y-2">
                                @foreach($recentPendingBookings as $b)
                                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-gray-50 border border-gray-100">
                                        <div class="min-w-0">
                                            <p class="text-xs font-extrabold text-gray-900 truncate">{{ $b->tenant->name ?? 'Calon Penyewa' }}</p>
                                            <p class="text-[10px] text-gray-500 truncate">{{ $b->room->room_name ?? 'Kamar' }} • {{ \Carbon\Carbon::parse($b->start_date)->format('d M') }}</p>
                                        </div>
                                        <button type="button" @click="setTab('bookings')"
                                            class="px-2.5 py-1 bg-white border border-gray-200 hover:border-primary-300 text-gray-700 font-bold text-[10px] rounded-lg shrink-0 cursor-pointer transition">
                                            Tinjau
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50/80 border border-dashed border-gray-200 text-center">
                                <p class="text-xs font-bold text-gray-700">Tidak ada pengajuan baru</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Pengajuan masuk akan tampil di sini.</p>
                            </div>
                        @endif
                    </div>

                    <button type="button" @click="setTab('bookings')"
                        class="w-full py-2.5 font-bold text-xs rounded-xl transition cursor-pointer {{ $pendingCount > 0 ? 'bg-primary-500 hover:bg-primary-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800' }}">
                        Lihat Semua Pengajuan
                    </button>
                </div>

                <!-- Card 2: Jatuh Tempo Terdekat (Tagihan WA) -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold">Tagihan WA</span>
                           <!-- Di Card 2: Tagihan WA -->
                            @if(!$isProOrAbove)
                                <span class="text-[10px] font-extrabold text-primary-600">🔒 Pro</span>
                            @else
                                <span class="text-[11px] font-bold text-gray-500">{{ $approvedBookings->count() }} Aktif</span>
                            @endif
                        </div>

                        @if($isProOrAbove && $upcomingDueBookings->isNotEmpty())
                            <div class="space-y-2">
                                @foreach($upcomingDueBookings as $b)
                                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-gray-50 border border-gray-100">
                                        <div class="min-w-0">
                                            <p class="text-xs font-extrabold text-gray-900 truncate">{{ $b->tenant->name ?? 'Penghuni' }}</p>
                                            <p class="text-[10px] text-gray-500 truncate">{{ $b->room->room_name ?? 'Kamar' }}</p>
                                        </div>
                                        <span class="px-2 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold shrink-0">
                                            {{ \Carbon\Carbon::parse($b->due_date)->format('d M') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50/80 border border-dashed border-gray-200 text-center">
                                <p class="text-xs font-bold text-gray-700">{{ $approvedBookings->count() }} Penghuni Aktif</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Kirim pengingat jatuh tempo via WhatsApp.</p>
                            </div>
                        @endif
                    </div>

                    <button type="button" @click="setTab('billing')"
                        class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition cursor-pointer">
                        {{ $isProOrAbove ? 'Buka Tagihan WA' : 'Lihat Fitur Pro' }}
                    </button>
                </div>

                <!-- Card 3: Ringkasan Keuangan P&L (Mini Progress Bar) -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[11px] font-bold">Keuangan P&L</span>
                           <!-- Di Card 3: Keuangan P&L -->
                            @if(!$isEnterprise)
                                <span class="text-[10px] font-extrabold text-purple-700">🔒 Enterprise</span>
                            @else
                                <span class="text-[11px] font-bold {{ $overallProfitMargin >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    Margin {{ $overallProfitMargin }}%
                                </span>
                            @endif
                        </div>

                        @if($isEnterprise)
                            <div>
                                <p class="text-[11px] text-gray-400 font-medium">Laba Bersih</p>
                                <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">
                                    {{ ($totalPeriodNet >= 0 ? '+' : '-') . 'Rp' . number_format(abs($totalPeriodNet), 0, ',', '.') }}
                                </h3>
                            </div>

                            <!-- Mini Bar Pemasukan vs Pengeluaran -->
                            <div class="space-y-1.5">
                                <div class="w-full h-2 rounded-full bg-red-100 overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $incomePct }}%"></div>
                                </div>
                                <div class="flex items-center justify-between text-[10px] font-semibold">
                                    <span class="text-emerald-600">Masuk: Rp{{ number_format($totalPeriodIncome, 0, ',', '.') }}</span>
                                    <span class="text-red-500">Keluar: Rp{{ number_format($totalPeriodExpense, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50/80 border border-dashed border-gray-200 text-center">
                                <p class="text-xs font-bold text-gray-700">Analisis Laba Rugi</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Pantau arus kas & margin bersih per properti.</p>
                            </div>
                        @endif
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