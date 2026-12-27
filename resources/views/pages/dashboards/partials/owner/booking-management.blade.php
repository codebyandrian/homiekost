@php
    $ownerBookingIds = $bookings->map(function($b) {
        return [
            'id' => $b->id,
            'status' => in_array($b->status, ['approved', 'active']) ? 'approved' : $b->status,
        ];
    })->values();
@endphp

<!-- Tabel Pengajuan Sewa Masuk (Dengan Filter & Pagination 4 Baris) -->
<div id="pengajuan-sewa" class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden"
     x-data="{
         ownerFilter: 'all',
         currentPage: 1,
         perPage: 4,
         rows: {{ \Illuminate\Support\Js::from($ownerBookingIds) }},
         get filteredIds() {
             return this.rows
                 .filter(r => this.ownerFilter === 'all' ? true : r.status === this.ownerFilter)
                 .map(r => r.id);
         },
         get totalPages() {
             return Math.max(1, Math.ceil(this.filteredIds.length / this.perPage));
         },
         get paginatedIds() {
             const start = (this.currentPage - 1) * this.perPage;
             return this.filteredIds.slice(start, start + this.perPage);
         },
         isRowVisible(id) {
             return this.paginatedIds.includes(id);
         }
     }">

    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="font-extrabold text-gray-900 text-base">Pengajuan Sewa Masuk</h3>
            <p class="text-xs text-gray-500">Daftar calon penyewa yang mengajukan sewa kamar kost milikmu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-xl">
                @foreach([
                    'all' => 'Semua',
                    'pending' => 'Pending',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak'
                ] as $fKey => $fLabel)
                    <button type="button"
                        @click="ownerFilter = '{{ $fKey }}'; currentPage = 1"
                        :class="ownerFilter === '{{ $fKey }}' ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500 hover:text-gray-800'"
                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer">
                        {{ $fLabel }}
                    </button>
                @endforeach
            </div>

            <span class="px-3 py-1 bg-orange-50 text-primary-600 rounded-xl text-xs font-bold">
                <span x-text="filteredIds.length"></span> Transaksi
            </span>
        </div>
    </div>

    @if($bookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4">Kode & Penyewa</th>
                        <th class="py-3.5 px-4">Kost & Kamar</th>
                        <th class="py-3.5 px-4">Periode & Skema</th>
                        <th class="py-3.5 px-4">Total Biaya</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                        @php
                            $isMonthlyBooking = ($booking->payment_scheme ?? 'full') === 'monthly' && $booking->duration_months > 1;
                        @endphp
                        <tr x-show="isRowVisible({{ $booking->id }})" class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-primary-600 block">{{ $booking->booking_code }}</span>
                                <span class="font-bold text-gray-900 text-sm block">{{ $booking->tenant->name }}</span>
                                <span class="text-[11px] text-gray-400">{{ $booking->tenant->phone ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-800 block">{{ $booking->room->kost->name }}</span>
                                <span class="text-gray-500">{{ $booking->room->room_name }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-gray-800 block">{{ date('d M Y', strtotime($booking->start_date)) }}</span>
                                <span class="text-gray-500">{{ $booking->duration_months }} Bulan</span>
                                <span class="block mt-1">
                                    @if($isMonthlyBooking)
                                        <span class="px-2 py-0.5 rounded-md bg-orange-50 text-primary-600 text-[10px] font-bold">Bayar Per Bulan</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-bold">Bayar Rapel</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-gray-900 whitespace-nowrap">
                                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                @if($isMonthlyBooking)
                                    <span class="block text-[10px] font-semibold text-gray-400">DP Bulan ke-1</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($booking->status === 'pending')
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] uppercase">Pending</span>
                                @elseif(in_array($booking->status, ['approved', 'active']))
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-lg font-bold text-[11px] uppercase">Disetujui</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-lg font-bold text-[11px] uppercase">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($booking->status === 'pending')
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button" 
                                            @click="openModal('approve', '/owner/bookings/{{ $booking->id }}/approve', '{{ $booking->booking_code }}', '{{ addslashes($booking->tenant->name) }}')"
                                            class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Setujui
                                        </button>

                                        <button type="button" 
                                            @click="openModal('reject', '/owner/bookings/{{ $booking->id }}/reject', '{{ $booking->booking_code }}', '{{ addslashes($booking->tenant->name) }}')"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="text-[11px] text-gray-400 italic text-center block">Selesai Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="filteredIds.length === 0" x-cloak class="p-8 text-center text-gray-400 text-xs">
            Tidak ada pengajuan sewa pada status ini.
        </div>

        <div x-show="totalPages > 1" x-cloak class="px-6 py-4 bg-gray-50/70 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-gray-500">
                Halaman <strong class="text-gray-900" x-text="currentPage"></strong> dari <strong class="text-gray-900" x-text="totalPages"></strong>
            </p>

            <div class="flex items-center gap-1.5">
                <button type="button"
                    @click="if (currentPage > 1) currentPage--"
                    :disabled="currentPage === 1"
                    :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 cursor-pointer'"
                    class="px-3 py-1.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-bold transition">
                    Sebelumnya
                </button>

                <template x-for="page in totalPages" :key="page">
                    <button type="button"
                        @click="currentPage = page"
                        :class="currentPage === page
                            ? 'bg-primary-500 text-white border-primary-500'
                            : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'"
                        class="w-7 h-7 rounded-xl border text-xs font-bold transition cursor-pointer"
                        x-text="page">
                    </button>
                </template>

                <button type="button"
                    @click="if (currentPage < totalPages) currentPage++"
                    :disabled="currentPage === totalPages"
                    :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 cursor-pointer'"
                    class="px-3 py-1.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-bold transition">
                    Berikutnya
                </button>
            </div>
        </div>
    @else
        <div class="p-8 text-center text-gray-400 text-xs">
            Belum ada pengajuan sewa yang masuk untuk properti kamu.
        </div>
    @endif
</div>