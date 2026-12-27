@php
    $ownerLimits = auth()->user()->getPackageLimits();
    $ownedKostsCount = isset($kosts) ? $kosts->count() : 0;
    $maxKostDisplay = $ownerLimits['max_kosts'] >= 9999 ? 'Tanpa Batas' : $ownerLimits['max_kosts'] . ' Properti';
    $maxRoomDisplay = $ownerLimits['max_rooms_per_kost'] >= 9999 ? 'Tanpa Batas' : 'Max ' . $ownerLimits['max_rooms_per_kost'] . ' Kamar/Kost';
@endphp

<div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-orange-50 text-primary-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
            </svg>
        </div>
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-extrabold text-gray-900">Paket Kemitraan: {{ $ownerLimits['name'] }}</span>
                <span class="px-2.5 py-0.5 rounded-lg bg-orange-50 text-primary-600 text-[11px] font-bold">
                    Terpakai {{ $ownedKostsCount }} / {{ $maxKostDisplay }}
                </span>
                <span class="px-2.5 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-[11px] font-semibold">
                    {{ $maxRoomDisplay }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                @if(auth()->user()->package_expires_at)
                    Masa aktif berlaku hingga <strong class="text-gray-800">{{ \Carbon\Carbon::parse(auth()->user()->package_expires_at)->format('d M Y') }}</strong>.
                @else
                    Upgrade ke paket Pro atau Enterprise Ads untuk menambah kuota properti dan prioritas pencarian.
                @endif
            </p>
        </div>
    </div>

    <a href="/pricing" class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition text-center shrink-0">
        Kelola / Upgrade Paket
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <!-- Stat 1: Kamar Tersedia -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-orange-50 text-primary-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
        </div>
        <div class="min-w-0">
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block truncate">Kamar Tersedia</span>
            <p class="text-xl font-extrabold text-gray-900 mt-0.5 truncate">{{ $totalAvailableRooms }} Kamar</p>
            <span class="text-[11px] text-primary-600 font-medium block">Siap huni</span>
        </div>
    </div>

    <!-- Stat 2: Menunggu Konfirmasi -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block truncate">Pengajuan Sewa</span>
            <p class="text-xl font-extrabold text-gray-900 mt-0.5 truncate">{{ $pendingCount }} Pending</p>
            <span class="text-[11px] text-amber-600 font-medium block">Perlu konfirmasi</span>
        </div>
    </div>

    <!-- Stat 3: Tiket Komplain Aktif -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
            </svg>
        </div>
        <div class="min-w-0">
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block truncate">Komplain Aktif</span>
            <p class="text-xl font-extrabold text-gray-900 mt-0.5 truncate">{{ $openComplaintsCount ?? 0 }} Tiket</p>
            <span class="text-[11px] {{ ($openComplaintsCount ?? 0) > 0 ? 'text-red-600' : 'text-gray-400' }} font-medium block">
                {{ ($openComplaintsCount ?? 0) > 0 ? 'Perlu perbaikan' : 'Semua aman' }}
            </span>
        </div>
    </div>

    <!-- Stat 4: Estimasi Pendapatan -->
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block truncate">Estimasi Omzet</span>
            <p class="text-lg font-extrabold text-emerald-600 mt-0.5 truncate">Rp{{ number_format($totalRevenueEstimate, 0, ',', '.') }}</p>
            <span class="text-[11px] text-gray-400 font-medium block">Dari sewa disetujui</span>
        </div>
    </div>
</div>