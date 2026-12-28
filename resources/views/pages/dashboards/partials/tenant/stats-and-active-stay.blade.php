@php
    $activeBookings = $bookings->whereIn('status', ['approved', 'active', 'checkout_requested'])
        ->filter(function ($booking) {
            $endDate = \Carbon\Carbon::parse($booking->start_date)
                ->addMonths($booking->duration_months)
                ->endOfDay();
            return now()->lte($endDate);
        })
        ->values();

    $activeBookingsCount = $activeBookings->count();
    $pendingBookingsCount = $bookings->where('status', 'pending')->count();
    $unpaidBookingsCount = $bookings->where('payment_status', 'unpaid')->where('status', '!=', 'rejected')->count();
    $totalTransactionsCount = $bookings->count();
@endphp

<!-- 4 Kartu Statistik Sejajar (Susunan Tetap 4 Kolom) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Stat 1: Hunian Aktif -->
    <div @click="statusFilter = 'approved'"
        class="bg-white rounded-3xl p-5 border border-gray-100 hover:border-emerald-200 shadow-xs transition cursor-pointer flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
        </div>
        <div>
            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Kamar Aktif</p>
            <h3 class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $activeBookingsCount }}</h3>
            <p class="text-[11px] text-emerald-600 font-medium mt-0.5">Sedang ditempati</p>
        </div>
    </div>

    <!-- Stat 2: Menunggu Konfirmasi -->
    <div @click="statusFilter = 'pending'"
        class="bg-white rounded-3xl p-5 border border-gray-100 hover:border-amber-200 shadow-xs transition cursor-pointer flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div>
            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Menunggu</p>
            <h3 class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $pendingBookingsCount }}</h3>
            <p class="text-[11px] text-gray-400 font-medium mt-0.5">Verifikasi mitra</p>
        </div>
    </div>

    <!-- Stat 3: Tagihan Belum Bayar -->
    <div @click="statusFilter = 'all'"
        class="bg-white rounded-3xl p-5 border border-gray-100 hover:border-orange-200 shadow-xs transition cursor-pointer flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-orange-50 text-primary-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
            </svg>
        </div>
        <div>
            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Perlu Dibayar</p>
            <h3 class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $unpaidBookingsCount }}</h3>
            <p
                class="text-[11px] {{ $unpaidBookingsCount > 0 ? 'text-primary-600' : 'text-gray-400' }} font-medium mt-0.5">
                {{ $unpaidBookingsCount > 0 ? 'Segera lunasi' : 'Tagihan aman' }}
            </p>
        </div>
    </div>

    <!-- Stat 4: Total Riwayat -->
    <div @click="statusFilter = 'all'"
        class="bg-white rounded-3xl p-5 border border-gray-100 hover:border-blue-200 shadow-xs transition cursor-pointer flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
            </svg>
        </div>
        <div>
            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Total Pengajuan</p>
            <h3 class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalTransactionsCount }}</h3>
            <p class="text-[11px] text-gray-400 font-medium mt-0.5">Semua transaksi</p>
        </div>
    </div>
</div>

<!-- Banner Full-Width Hunian Aktif Kamu (Tema Clean White & Orange Solid) -->
@if($activeBookingsCount > 0)
    <div x-data="{ activeStayIdx: 0 }" class="mb-8">
        @foreach($activeBookings as $idx => $stay)
           @php
                $startDate = \Carbon\Carbon::parse($stay->start_date)->startOfDay();
                $endDate = $startDate->copy()->addMonths($stay->duration_months)->startOfDay();
                $today = now()->startOfDay();

                $totalDays = max(1, (int) $startDate->diffInDays($endDate));
                $elapsedDays = $today->lt($startDate) ? 0 : min($totalDays, (int) $startDate->diffInDays($today));
                $progressPercent = round(($elapsedDays / $totalDays) * 100);
                $daysRemaining = $today->gt($endDate) ? 0 : (int) $today->diffInDays($endDate);

                $rawCover = $stay->room->categorized_images['cover'] ?? ($stay->room->images[0] ?? null);
                if (is_array($rawCover)) {
                    $first = reset($rawCover);
                    $coverUrl = is_string($first) ? $first : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                } else {
                    $coverUrl = $rawCover ?: 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                }

                $ownerPhone = preg_replace('/^0/', '62', $stay->room->kost->owner->phone ?? '6285123456789');
                $waText = rawurlencode("Halo Kak {$stay->room->kost->owner->name}, saya penghuni kamar {$stay->room->room_name} di {$stay->room->kost->name} (Kode: {$stay->booking_code}).");
            @endphp

            <div x-show="activeStayIdx === {{ $idx }}"
                 x-transition.opacity.duration.200ms
                 class="bg-white rounded-3xl border border-gray-200/80 shadow-xs overflow-hidden">

                <!-- 1. Top Bar: Status + Switcher Kamar -->
                <div class="px-5 sm:px-7 py-3.5 bg-gray-50/70 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-orange-50 text-primary-600 border border-orange-200/70 text-[11px] font-extrabold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-500"></span>
                            Hunian Aktif Kamu
                        </span>
                        <span class="text-[11px] font-mono font-bold text-gray-500 bg-white border border-gray-200/80 px-2.5 py-1 rounded-lg">
                            {{ $stay->booking_code }}
                        </span>
                    </div>

                    @if($activeBookingsCount > 1)
                        <div class="flex items-center gap-1 bg-gray-200/60 p-1 rounded-xl">
                            @foreach($activeBookings as $navIdx => $navItem)
                                <button type="button"
                                    @click="activeStayIdx = {{ $navIdx }}"
                                    :class="activeStayIdx === {{ $navIdx }} ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500 hover:text-gray-800'"
                                    class="px-3 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer">
                                    Kamar {{ $navIdx + 1 }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 2. Main Body: Foto + Info + Progress -->
                <div class="p-5 sm:p-7 flex flex-col md:flex-row items-start md:items-center gap-5 sm:gap-6">
                    <img src="{{ $coverUrl }}" alt="{{ $stay->room->kost->name }}"
                         class="w-full md:w-36 h-40 md:h-32 rounded-2xl object-cover border border-gray-100 shrink-0">

                    <div class="flex-1 w-full space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div>
                                <h2 class="text-lg sm:text-xl font-extrabold text-gray-900 tracking-tight leading-snug">
                                    {{ $stay->room->kost->name }}
                                </h2>
                                <p class="text-xs sm:text-sm font-semibold text-gray-500 mt-0.5">
                                    {{ $stay->room->room_name }}
                                </p>
                            </div>
                            <span class="inline-flex items-center self-start px-3 py-1 rounded-xl text-[11px] font-extrabold uppercase tracking-wide
                                {{ $stay->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-amber-50 text-amber-700 border border-amber-200/70' }}">
                                {{ $stay->payment_status === 'paid' ? 'Lunas' : 'Menunggu Pelunasan' }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-primary-500 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span>{{ $stay->room->kost->address }}, {{ $stay->room->kost->city }}</span>
                        </p>

                        <!-- Progress Box yang Lebih Rapi -->
                        <div class="pt-1 space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="text-gray-500">
                                    Periode: <strong class="text-gray-800">{{ $startDate->format('d M Y') }}</strong> – <strong class="text-gray-800">{{ $endDate->format('d M Y') }}</strong>
                                    <span class="text-gray-400">({{ $stay->duration_months }} Bln)</span>
                                </span>
                                <span class="font-extrabold text-primary-600">{{ $daysRemaining }} hari tersisa</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-primary-500 rounded-full transition-all duration-300" style="width: {{ max(6, $progressPercent) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Action Footer: Pisahkan Aksi Sekunder & Utama -->
                <div class="px-5 sm:px-7 py-4 bg-gray-50/40 border-t border-gray-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                   <!-- Kiri: Aksi Sekunder (Ringan) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="/kost/{{ $stay->room->kost->slug }}"
                           class="flex-1 sm:flex-initial px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-bold text-xs rounded-xl transition text-center">
                            Detail Kamar
                        </a>
                        @if(!$stay->review)
                            <button type="button"
                                @click="reviewModal = true; actionUrl = '/bookings/{{ $stay->id }}/review'; kostTitle = '{{ addslashes($stay->room->kost->name) }}'"
                                class="flex-1 sm:flex-initial px-4 py-2.5 bg-white hover:bg-orange-50 text-primary-600 border border-orange-200/80 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-3.5 h-3.5">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                                <span>Beri Ulasan</span>
                            </button>
                        @endif

                        @if($stay->status === 'checkout_requested')
                            <span class="px-3.5 py-2.5 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 font-bold text-xs">
                                Menunggu Konfirmasi Check-Out
                            </span>
                        @else
                            <div x-data="{ checkoutModal: false }" class="inline-block flex-1 sm:flex-initial">
                                <button type="button" @click="checkoutModal = true"
                                    class="w-full sm:w-auto px-4 py-2.5 bg-white hover:bg-red-50 text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-200 font-bold text-xs rounded-xl transition cursor-pointer">
                                    Ajukan Check-Out
                                </button>

                                <!-- Modal Pengajuan Check-Out -->
                                <div x-show="checkoutModal" x-cloak
                                     class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs">
                                    <div @click.outside="checkoutModal = false"
                                         class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4 text-left">
                                        <div>
                                            <span class="px-2.5 py-0.5 rounded-md bg-orange-50 text-primary-600 text-[10px] font-extrabold uppercase">Berhenti Sewa</span>
                                            <h3 class="text-base font-extrabold text-gray-900 mt-1">Ajukan Check-Out Kamar</h3>
                                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                                Penghentian sewa lebih awal <strong>tidak memproses refund otomatis</strong> di sistem. Silakan koordinasi serah terima kunci dengan pemilik kost.
                                            </p>
                                        </div>

                                        <form action="/tenant/bookings/{{ $stay->id }}/request-checkout" method="POST" class="space-y-3">
                                            @csrf
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Rencana Keluar</label>
                                                <input type="date" name="checkout_date" min="{{ date('Y-m-d') }}" required
                                                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-800">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Keluar (Opsional)</label>
                                                <textarea name="checkout_reason" rows="2" placeholder="Contoh: Selesai magang / pindah domisili"
                                                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-medium text-gray-800"></textarea>
                                            </div>

                                            <div class="flex items-center justify-end gap-2 pt-2">
                                                <button type="button" @click="checkoutModal = false"
                                                    class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs cursor-pointer">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                    class="px-4 py-2 rounded-xl bg-gray-900 hover:bg-black text-white font-bold text-xs cursor-pointer">
                                                    Kirim Pengajuan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Kanan: Aksi Utama (Tegas) -->
                    <div class="flex items-center gap-2">
                        <a href="https://wa.me/{{ $ownerPhone }}?text={{ $waText }}" target="_blank"
                           class="flex-1 sm:flex-initial px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Chat Pemilik</span>
                        </a>
                        <button type="button"
                            @click="renewModal = true; renewUrl = '/tenant/bookings/{{ $stay->id }}/renew'; renewKostName = '{{ addslashes($stay->room->kost->name . ' - ' . $stay->room->room_name) }}'"
                            class="flex-1 sm:flex-initial px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                            Perpanjang Sewa
                        </button>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
@endif