<!-- Backdrop Mobile -->
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     x-transition.opacity
     class="fixed inset-0 z-40 bg-black/40 lg:hidden"
     x-cloak></div>

<aside x-data="{
            isOwnerDash: {{ request()->is('owner/dashboard') ? 'true' : 'false' }},
            currentTab: new URLSearchParams(window.location.search).get('tab') || 'overview',
            goTab(tab) {
                if (this.isOwnerDash) {
                    this.currentTab = tab;
                    this.sidebarOpen = false;
                    window.dispatchEvent(new CustomEvent('switch-owner-tab', { detail: tab }));
                } else {
                    window.location.href = '/owner/dashboard?tab=' + tab;
                }
            }
       }"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed top-0 left-0 z-50 h-screen w-64 bg-white border-r border-gray-100 flex flex-col justify-between overflow-y-auto transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">

    <div class="p-5 space-y-6">
        <!-- Brand Logo -->
        <a href="/" class="flex items-center gap-2.5 px-1 group">
            <img src="{{ asset('images/logo.png') }}"
                alt="Homiekost Logo"
                class="w-9 h-9 rounded-xl object-contain shrink-0 transition duration-300 group-hover:scale-105">
            <div>
                <span class="text-lg font-extrabold tracking-tight text-gray-900 block leading-none">Homiekost</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600 mt-1 block">
                    {{ auth()->user()->role === 'admin' ? 'Portal Admin' : 'Portal Mitra' }}
                </span>
            </div>
        </a>

        <!-- Navigasi Menu -->
        <nav class="space-y-1">
            @if(auth()->user()->role === 'owner')
                @php
                    $ownerPkg = auth()->user()->getActivePackage();
                    $isProOrAbove = in_array($ownerPkg, ['pro', 'enterprise']);
                    $isEnterprise = $ownerPkg === 'enterprise';

                    $ownerId = auth()->id();
                    $ownerPendingBookings = \App\Models\Booking::whereHas('room.kost', fn ($q) => $q->where('owner_id', $ownerId))
                        ->where('status', 'pending')
                        ->count();
                    $ownerPendingWithdrawals = \App\Models\Withdrawal::where('user_id', $ownerId)
                        ->where('status', 'pending')
                        ->count();
                @endphp
                

                <p class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Manajemen Utama</p>

                <!-- 1. Dashboard Utama -->
                <button type="button"
                   @click="goTab('overview')"
                   :class="(isOwnerDash && currentTab === 'overview')
                       ? 'bg-primary-500 text-white'
                       : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                   class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Dashboard Utama</span>
                </button>

                <!-- 2. Properti & Kamar Saya -->
                <a href="/owner/kosts"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ request()->is('owner/kosts*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span>Properti & Kamar Saya</span>
                </a>

                <!-- 3. Pengajuan Sewa -->
                <button type="button"
                    @click="goTab('bookings')"
                    :class="(isOwnerDash && currentTab === 'bookings')
                        ? 'bg-primary-500 text-white'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                    class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span class="truncate">Pengajuan Sewa</span>
                        </div>
                        @if($ownerPendingBookings > 0)
                            <span :class="(isOwnerDash && currentTab === 'bookings') ? 'bg-white text-primary-600' : 'bg-amber-100 text-amber-700'"
                                class="px-2 py-0.5 rounded-md text-[10px] font-extrabold shrink-0">
                                {{ $ownerPendingBookings }}
                            </span>
                        @endif
                    </button>

                <!-- 4. Komplain & Survei -->
                <button type="button"
                    @click="goTab('complaints')"
                    :class="(isOwnerDash && currentTab === 'complaints')
                        ? 'bg-primary-500 text-white'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                    class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63" />
                        </svg>
                        <span class="truncate">Komplain & Survei</span>
                    </div>
                    @if(($actionNeededCount ?? 0) > 0)
                        <span :class="(isOwnerDash && currentTab === 'complaints') ? 'bg-white text-primary-600' : 'bg-red-100 text-red-700'"
                            class="px-2 py-0.5 rounded-md text-[10px] font-extrabold shrink-0">
                            {{ $actionNeededCount }}
                        </span>
                    @endif
                </button>

                <!-- 4b. Saldo & Rekening (Tersedia untuk Semua Paket) -->
                <button type="button"
                    @click="goTab('wallet')"
                    :class="(isOwnerDash && currentTab === 'wallet')
                        ? 'bg-primary-500 text-white'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                    class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
                            </svg>
                            <span class="truncate">Saldo & Rekening</span>
                        </div>
                        @if($ownerPendingWithdrawals > 0)
                            <span :class="(isOwnerDash && currentTab === 'wallet') ? 'bg-white text-primary-600' : 'bg-amber-100 text-amber-700'"
                                class="px-2 py-0.5 rounded-md text-[10px] font-extrabold shrink-0">
                                {{ $ownerPendingWithdrawals }}
                            </span>
                        @endif
                    </button>

                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Fitur Eksklusif Paket</p>

                <!-- 5. Tagihan WA (Khusus Pro & Enterprise) -->
                <button type="button"
                   @click="goTab('billing')"
                   :class="(isOwnerDash && currentTab === 'billing')
                       ? 'bg-primary-500 text-white'
                       : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                   class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                        <span class="truncate">Tagihan WA</span>
                    </div>
                    @if(!$isProOrAbove)
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-orange-50 text-primary-600 text-[9px] font-extrabold uppercase shrink-0">
                            🔒 Pro
                        </span>
                    @endif
                </button>

                <!-- 6. Broadcast Promo (Khusus Enterprise) -->
                <button type="button"
                   @click="goTab('broadcast')"
                   :class="(isOwnerDash && currentTab === 'broadcast')
                       ? 'bg-primary-500 text-white'
                       : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                   class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" />
                        </svg>
                        <span class="truncate">Broadcast Promo</span>
                    </div>
                    @if(!$isEnterprise)
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[9px] font-extrabold uppercase shrink-0">
                            🔒 Ent
                        </span>
                    @endif
                </button>

                <!-- 7. Laporan Keuangan (Khusus Enterprise) -->
                <button type="button"
                   @click="goTab('finance')"
                   :class="(isOwnerDash && currentTab === 'finance')
                       ? 'bg-primary-500 text-white'
                       : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                   class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                        <span class="truncate">Laporan Keuangan</span>
                    </div>
                    @if(!$isEnterprise)
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[9px] font-extrabold uppercase shrink-0">
                            🔒 Ent
                        </span>
                    @endif
                </button>

            @elseif(auth()->user()->role === 'admin')
                @php
                    $adminTab = request('tab', 'overview');
                    $pendingBadge = \App\Models\Kost::where('is_verified', false)->count();
                    $pendingPropertiesBadge = \App\Models\Kost::where('is_verified', false)->count();
                @endphp

                <p class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Menu Utama</p>

                <!-- 1. Overview -->
                <a href="/admin/dashboard?tab=overview"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ $adminTab === 'overview' && request()->is('admin/dashboard') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Overview</span>
                </a>

                <!-- 2. Verifikasi & Properti -->
                <a href="/admin/dashboard?tab=properties"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ $adminTab === 'properties' ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="truncate">Verifikasi & Properti</span>
                    </div>
                    @if($pendingBadge > 0)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold shrink-0 {{ $adminTab === 'properties' ? 'bg-white text-primary-600' : 'bg-amber-100 text-amber-700' }}">
                            {{ $pendingBadge }}
                        </span>
                    @endif
                </a>

                <!-- 3. Pendapatan & Paket -->
                <a href="/admin/dashboard?tab=revenue"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ $adminTab === 'revenue' ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                    </svg>
                    <span>Pendapatan & Paket</span>
                </a>

                <!-- 4. Transaksi Booking -->
                <a href="/admin/dashboard?tab=bookings"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ $adminTab === 'bookings' ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <span>Transaksi Booking</span>
                </a>

                <!-- 5. Manajemen Pengguna -->
                <a href="/admin/dashboard?tab=users"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                   {{ $adminTab === 'users' ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span>Manajemen Pengguna</span>
                </a>

                <!-- 6. Pencairan & Rekening -->
                @php
                    $pendingPayoutBadge = \App\Models\Withdrawal::where('status', 'pending')->count()
                        + \App\Models\User::where('role', 'owner')->whereNotNull('account_number')->where('is_bank_verified', false)->count();
                @endphp
                <a href="/admin/dashboard?tab=payouts"
                    class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition
                    {{ $adminTab === 'payouts' ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
                        </svg>
                        <span class="truncate">Pencairan & Rekening</span>
                    </div>
                    @if($pendingPayoutBadge > 0)
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold shrink-0 {{ $adminTab === 'payouts' ? 'bg-white text-primary-600' : 'bg-amber-100 text-amber-700' }}">
                            {{ $pendingPayoutBadge }}
                        </span>
                    @endif
                </a>
            @endif
        </nav>
    </div>

    <!-- Bagian Bawah Sidebar: Paket Mitra / Beranda -->
    <div class="p-4 border-t border-gray-100 space-y-2">
        @if(auth()->user()->role === 'owner')
            <a href="/pricing"
               class="block w-full py-2.5 px-3.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-primary-600 text-center text-xs font-bold transition">
                Paket & Benefit Mitra
            </a>
        @endif
        <a href="/"
           class="block w-full py-2 px-3.5 rounded-xl text-gray-500 hover:text-gray-800 text-center text-xs font-semibold transition">
            Lihat Halaman Utama
        </a>
    </div>
</aside>