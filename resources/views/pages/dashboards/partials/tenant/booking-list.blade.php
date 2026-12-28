@php
    $bookingItemsData = $bookings->map(function($b) {
        return [
            'id' => $b->id,
            'status' => $b->status,
            'is_approved' => in_array($b->status, ['approved', 'active', 'completed']),
        ];
    })->values();
@endphp

<div class="space-y-5" x-data="{
    checkinModal: false,
    checkinUrl: '',
    checkinKostName: '',
    currentPage: 1,
    perPage: 4,
    items: {{ $bookingItemsData->toJson() }},
    get filteredIds() {
        return this.items
            .filter(item => {
                if (statusFilter === 'all') return true;
                if (statusFilter === 'approved') return item.is_approved;
                return item.status === statusFilter;
            })
            .map(item => item.id);
    },
    get totalPages() {
        return Math.max(1, Math.ceil(this.filteredIds.length / this.perPage));
    },
    get paginatedIds() {
        const start = (this.currentPage - 1) * this.perPage;
        return this.filteredIds.slice(start, start + this.perPage);
    },
    isVisible(id) {
        return this.paginatedIds.includes(id);
    }
}" x-init="$watch('statusFilter', () => { currentPage = 1 })">

    <!-- Header Daftar + Filter Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-gray-900">Riwayat & Tagihan Sewa</h2>
            <p class="text-xs text-gray-500">Kelola pembayaran online dan berikan ulasan setelah pengajuan disetujui.</p>
        </div>

        <!-- Filter Tabs Alpine.js -->
        <div class="flex items-center gap-1.5 bg-gray-100/90 p-1.5 rounded-2xl overflow-x-auto">
            @foreach([
                'all' => 'Semua',
                'approved' => 'Disetujui',
                'pending' => 'Menunggu',
                'rejected' => 'Ditolak'
            ] as $key => $label)
                <button type="button"
                    @click="statusFilter = '{{ $key }}'; currentPage = 1"
                    :class="statusFilter === '{{ $key }}'
                        ? 'bg-white text-gray-900 shadow-xs'
                        : 'text-gray-500 hover:text-gray-800'"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    @if($bookings->count() > 0)
        <div class="space-y-4">
            @foreach($bookings as $booking)
                @php
                    $rawThumb = $booking->room->categorized_images['cover'] ?? ($booking->room->images[0] ?? null);
if (is_array($rawThumb)) {
    $first = reset($rawThumb);
    $thumbImg = is_string($first) ? $first : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
} else {
    $thumbImg = $rawThumb ?: 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
}
                    $endDate = \Carbon\Carbon::parse($booking->start_date)->addMonths($booking->duration_months)->endOfDay();
                    $isRejected = $booking->status === 'rejected';
                    $isApproved = in_array($booking->status, ['approved', 'active', 'completed']);
                    $isCompleted = $isApproved && ($booking->status === 'completed' || now()->gt($endDate));
                @endphp

               <div x-show="isVisible({{ $booking->id }})"
                     x-transition
                     class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-xs hover:border-orange-200/80 transition flex flex-col gap-4">

                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5 w-full">
                        <!-- Info Kiri + Thumbnail -->
                        <div class="flex items-start sm:items-center gap-4">
                            <img src="{{ $thumbImg }}" alt="{{ $booking->room->kost->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-gray-100 shrink-0">

                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-primary-600 bg-orange-50 border border-orange-100 px-2.5 py-0.5 rounded-lg">
                                        {{ $booking->booking_code }}
                                    </span>
                                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                        {{ $booking->status === 'pending' ? 'bg-amber-100 text-amber-700' : ($isCompleted ? 'bg-gray-100 text-gray-600' : ($isApproved ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600')) }}">
                                        {{ $booking->status === 'pending' ? 'Menunggu Konfirmasi' : ($isCompleted ? 'Selesai' : ($isApproved ? 'Disetujui' : 'Ditolak')) }}
                                    </span>
                                    @if(!$isRejected)
                                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                            {{ $booking->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ $booking->payment_method === 'midtrans' ? ($booking->payment_status === 'paid' ? 'Lunas (Midtrans)' : 'Belum Bayar (Midtrans)') : 'Tunai (COD)' }}
                                        </span>
                                    @endif
                                    @if($booking->payment_method === 'midtrans' && $booking->payment_status === 'paid')
                                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                            {{ $booking->payout_status === 'released' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                                            {{ $booking->payout_status === 'released' ? 'Dana Diteruskan' : 'Dana Diamankan' }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-extrabold text-gray-900 text-base sm:text-lg leading-snug">
                                    <a href="/kost/{{ $booking->room->kost->id }}" class="hover:text-primary-500 transition">
                                        {{ $booking->room->kost->name }} — {{ $booking->room->room_name }}
                                    </a>
                                </h3>

                                <p class="text-xs text-gray-500 flex flex-wrap items-center gap-x-3 gap-y-1">
                                    <span>Mulai Sewa: <strong class="text-gray-700">{{ date('d M Y', strtotime($booking->start_date)) }}</strong> ({{ $booking->duration_months }} Bulan)</span>
                                    @if($booking->platform_fee > 0)
                                        <span class="text-gray-300">•</span>
                                        <span>Termasuk Biaya Platform Rp{{ number_format($booking->platform_fee, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Harga & Tombol Aksi Kanan -->
                        <div class="flex flex-row md:flex-col justify-between items-center md:items-end gap-3 w-full md:w-auto border-t md:border-t-0 pt-4 md:pt-0 border-gray-100 shrink-0">
                            <div class="text-left md:text-right">
                                <span class="text-[11px] text-gray-400 block">Total Biaya</span>
                                <span class="text-lg sm:text-xl font-extrabold {{ $isRejected ? 'text-gray-400 line-through' : 'text-primary-500' }}">
                                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2">
                                @if($booking->payment_status === 'paid')
                                    <a href="/tenant/bookings/{{ $booking->id }}/invoice"
                                       class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition inline-flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-gray-600">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                        <span>Invoice</span>
                                    </a>
                                @endif

                                @if($isApproved && $booking->payment_status === 'paid' && $booking->payment_method === 'midtrans')
                                    @if($booking->payout_status === 'held')
                                        <button type="button"
                                                @click="checkinModal = true; checkinUrl = '/tenant/bookings/{{ $booking->id }}/confirm-checkin'; checkinKostName = '{{ addslashes($booking->room->kost->name . ' — ' . $booking->room->room_name) }}'"
                                                class="px-3.5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Konfirmasi Check-in</span>
                                        </button>
                                    @elseif($booking->payout_status === 'released')
                                        <span class="px-3 py-2 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-xl text-xs font-bold inline-flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            <span>Sudah Check-in</span>
                                        </span>
                                    @endif
                                @endif

                                @if(!$isRejected && $booking->payment_method === 'midtrans' && $booking->payment_status === 'unpaid' && $booking->snap_token)
                                    <button type="button"
                                            onclick="snap.pay('{{ $booking->snap_token }}', {
                                                onSuccess: function(result){
                                                    fetch('/tenant/bookings/{{ $booking->id }}/mark-as-paid', {
                                                        method: 'POST',
                                                        headers: {
                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                            'Content-Type': 'application/json'
                                                        }
                                                    }).then(() => location.reload());
                                                },
                                                onPending: function(result){ location.reload(); },
                                                onError: function(result){ alert('Pembayaran gagal!'); }
                                            })"
                                            class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                        </svg>
                                        <span>Bayar Sekarang</span>
                                    </button>
                                @endif

                                @if($isApproved)
                                    @if(!$booking->review)
                                        <button type="button"
                                            @click="reviewModal = true; actionUrl = '/bookings/{{ $booking->id }}/review'; kostTitle = '{{ addslashes($booking->room->kost->name) }}'"
                                            class="px-4 py-2.5 bg-amber-400 hover:bg-amber-500 text-gray-900 font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-4 h-4 text-gray-900">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                            <span>Beri Ulasan</span>
                                        </button>
                                    @else
                                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-2 rounded-xl border border-emerald-100 inline-flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-3.5 h-3.5 text-amber-400">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                            <span>Ulasan ({{ $booking->review->rating }}/5)</span>
                                        </span>
                                    @endif
                                @endif

                                @if($isRejected)
                                    <a href="/kost/{{ $booking->room->kost->slug }}"
                                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                                        Lihat Kost Lain
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Box Refund Full-Width di Bawah Kartu --}}
                    @if($isRejected && $booking->payment_status === 'refund_pending')
                        <div x-data="{ refundModal: false }" class="w-full p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200/80">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                <div>
                                    <p class="text-xs font-extrabold text-amber-800">Pengajuan Ditolak • Menunggu Refund</p>
                                    @if($booking->refund_account_number)
                                        <p class="text-[11px] text-amber-700 mt-0.5">
                                            Rekening tujuan: <strong>{{ $booking->refund_bank_name }} - {{ $booking->refund_account_number }}</strong> (a.n. {{ $booking->refund_account_name }})
                                        </p>
                                    @else
                                        <p class="text-[11px] text-amber-700 mt-0.5">
                                            Isi rekening / e-wallet kamu agar Admin Homiekost dapat segera mengembalikan dana.
                                        </p>
                                    @endif
                                </div>

                                <button type="button" @click="refundModal = true"
                                    class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-bold transition cursor-pointer whitespace-nowrap shrink-0">
                                    {{ $booking->refund_account_number ? 'Ubah Rekening' : 'Isi Rekening Refund' }}
                                </button>
                            </div>

                            <!-- Modal Form Rekening Refund -->
                            <div x-show="refundModal" x-cloak
                                 class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs">
                                <div @click.outside="refundModal = false"
                                     class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-left">
                                    <h3 class="text-base font-extrabold text-gray-900">Rekening Pengembalian Dana</h3>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Kode Booking: <span class="font-mono font-bold text-gray-700">{{ $booking->booking_code }}</span>
                                    </p>

                                    <form action="/tenant/bookings/{{ $booking->id }}/refund-account" method="POST" class="mt-4 space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Bank / E-Wallet</label>
                                            <input type="text" name="refund_bank_name"
                                                   value="{{ $booking->refund_bank_name }}"
                                                   placeholder="Contoh: BCA, Mandiri, DANA, GoPay"
                                                   required
                                                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Nomor Rekening / No. HP E-Wallet</label>
                                            <input type="text" name="refund_account_number"
                                                   value="{{ $booking->refund_account_number }}"
                                                   placeholder="Contoh: 1234567890"
                                                   required
                                                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Nama Pemilik Rekening</label>
                                            <input type="text" name="refund_account_name"
                                                   value="{{ $booking->refund_account_name }}"
                                                   placeholder="Sesuai buku tabungan / akun"
                                                   required
                                                   class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 outline-none">
                                        </div>

                                        <div class="grid grid-cols-2 gap-2.5 pt-2">
                                            <button type="button" @click="refundModal = false"
                                                class="w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition cursor-pointer">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                class="w-full py-2.5 rounded-xl bg-gray-900 hover:bg-black text-white font-bold text-xs transition cursor-pointer">
                                                Simpan Rekening
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @elseif($isRejected && $booking->payment_status === 'refunded')
                        <div class="w-full p-3 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-[11px] text-emerald-700 font-semibold">
                            Dana telah dikembalikan oleh Admin Homiekost
                            @if($booking->refunded_at)
                                pada {{ \Carbon\Carbon::parse($booking->refunded_at)->format('d M Y') }}
                            @endif
                            @if($booking->refund_bank_name)
                                ke <strong>{{ $booking->refund_bank_name }} - {{ $booking->refund_account_number }}</strong>.
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- State Kosong Jika Filter Tab Tidak Memiliki Data -->
        <div x-show="filteredIds.length === 0" x-cloak class="bg-white rounded-3xl p-8 border border-gray-100 text-center">
            <p class="text-sm font-bold text-gray-800">Tidak ada riwayat pada kategori status ini</p>
            <p class="text-xs text-gray-500 mt-1">Pilih tab status lain di pojok kanan atas untuk melihat pengajuan lainnya.</p>
        </div>

        <!-- Pagination Controls (Putih & Oranye Solid) -->
        <div x-show="totalPages > 1" x-cloak class="bg-white rounded-2xl p-4 border border-gray-100 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-gray-500">
                Menampilkan halaman <strong class="text-gray-900" x-text="currentPage"></strong> dari <strong class="text-gray-900" x-text="totalPages"></strong>
                (<span x-text="filteredIds.length"></span> total transaksi)
            </p>

            <div class="flex items-center gap-1.5">
                <button type="button"
                    @click="if (currentPage > 1) currentPage--"
                    :disabled="currentPage === 1"
                    :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 cursor-pointer'"
                    class="px-3 py-2 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-bold transition flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                    <span>Sebelumnya</span>
                </button>

                <template x-for="page in totalPages" :key="page">
                    <button type="button"
                        @click="currentPage = page"
                        :class="currentPage === page
                            ? 'bg-primary-500 text-white border-primary-500 shadow-2xs'
                            : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'"
                        class="w-8 h-8 rounded-xl border text-xs font-bold transition cursor-pointer"
                        x-text="page">
                    </button>
                </template>

                <button type="button"
                    @click="if (currentPage < totalPages) currentPage++"
                    :disabled="currentPage === totalPages"
                    :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 cursor-pointer'"
                    class="px-3 py-2 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-bold transition flex items-center gap-1">
                    <span>Berikutnya</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    @else
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-xs text-center max-w-xl mx-auto py-12">
            <div class="w-16 h-16 bg-orange-100 text-primary-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pengajuan Sewa</h3>
            <p class="text-xs text-gray-500 mb-6">Kamu belum memiliki riwayat pengajuan sewa kamar kost aktif saat ini.</p>
            <a href="/#cari" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition">
                Mulai Cari Kost Sekarang
            </a>
        </div>
    @endif

    <!-- Modal Konfirmasi Check-in Custom -->
<div x-show="checkinModal"
     x-cloak
     @keydown.escape.window="checkinModal = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     style="display: none;">

    <!-- Backdrop Gelap + Blur -->
    <div x-show="checkinModal"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="checkinModal = false"
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs"></div>

    <!-- Box Modal -->
    <div x-show="checkinModal"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="relative w-full max-w-md bg-white rounded-3xl p-6 sm:p-7 shadow-2xl border border-gray-100 z-10">

        <!-- Ikon Shield / Check -->
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
            </svg>
        </div>

        <!-- Judul & Deskripsi -->
        <div class="text-center space-y-2">
            <h3 class="text-lg font-extrabold text-gray-900">
                Konfirmasi Check-in Kamar?
            </h3>
            <p class="text-xs font-bold text-primary-600" x-text="checkinKostName"></p>
            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed pt-1">
                Pastikan kamu sudah tiba dan kondisi kamar sesuai deskripsi. Setelah dikonfirmasi, <strong class="text-gray-700">dana sewa akan dilepaskan</strong> ke pemilik kost.
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-6 flex flex-col-reverse sm:flex-row items-center gap-2.5">
            <button type="button"
                    @click="checkinModal = false"
                    class="w-full sm:flex-1 py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">
                Batal
            </button>

            <form :action="checkinUrl" method="POST" class="w-full sm:flex-1">
                @csrf
                <button type="submit"
                        class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                    Ya, Sudah Sesuai
                </button>
            </form>
        </div>
    </div>
</div>
</div>