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
            <p class="text-xs text-gray-500">Kelola pengajuan sewa baru dan konfirmasi check-out penghuni.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="flex flex-wrap items-center gap-1 bg-gray-100 p-1 rounded-xl">
                @foreach([
                    'all' => 'Semua',
                    'pending' => 'Pending',
                    'approved' => 'Disetujui',
                    'checkout_requested' => 'Check-Out',
                    'completed' => 'Selesai',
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
                            $cleanTenantName = trim(str_replace('(Penyewa)', '', $booking->tenant->name));
                        @endphp
                        <tr x-show="isRowVisible({{ $booking->id }})" class="hover:bg-gray-50/60 transition {{ $booking->status === 'checkout_requested' ? 'bg-amber-50/20' : '' }}">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-primary-600 block">{{ $booking->booking_code }}</span>
                                <span class="font-bold text-gray-900 text-sm block">{{ $cleanTenantName }}</span>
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
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] uppercase inline-block">Pending</span>
                                @elseif(in_array($booking->status, ['approved', 'active']))
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-lg font-bold text-[11px] uppercase inline-block">Disetujui</span>
                                @elseif($booking->status === 'checkout_requested')
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] uppercase inline-block">Minta Check-Out</span>
                                @elseif($booking->status === 'completed')
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg font-bold text-[11px] uppercase inline-block">Selesai</span>
                                    @if($booking->checked_out_at)
                                        <span class="block text-[10px] text-gray-400 mt-1">
                                            Out: {{ \Carbon\Carbon::parse($booking->checked_out_at)->format('d M Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-lg font-bold text-[11px] uppercase inline-block">Ditolak</span>
                                    @if($booking->payment_status === 'refund_pending')
                                        <span class="block text-[10px] font-semibold text-amber-600 mt-1">Refund Diproses Admin</span>
                                    @elseif($booking->payment_status === 'refunded')
                                        <span class="block text-[10px] font-semibold text-emerald-600 mt-1">Dana Sudah Di-refund</span>
                                    @endif
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($booking->status === 'pending')
                                    @php
                                        $availableUnits = \App\Models\RoomUnit::where('room_id', $booking->room_id)
                                            ->where('status', '!=', 'occupied')
                                            ->orderBy('unit_number')
                                            ->get();
                                    @endphp
                                    <div x-data="{ approveModal: false }" class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                            @click="approveModal = true"
                                            class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Setujui
                                        </button>

                                        <button type="button"
                                            @click="openModal('reject', '/owner/bookings/{{ $booking->id }}/reject', '{{ $booking->booking_code }}', '{{ addslashes($cleanTenantName) }}')"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Tolak
                                        </button>

                                        <!-- Modal Setujui + Pilih Pintu Kamar -->
                                        <div x-show="approveModal" x-cloak
                                             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs">
                                            <div @click.outside="approveModal = false"
                                                 class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-left whitespace-normal">
                                                <h3 class="text-base font-extrabold text-gray-900">Setujui Pengajuan Sewa</h3>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    <strong class="text-gray-800">{{ $cleanTenantName }}</strong>
                                                    • <span class="font-mono font-bold text-primary-600">{{ $booking->booking_code }}</span>
                                                </p>

                                                <form action="/owner/bookings/{{ $booking->id }}/approve" method="POST" class="mt-4 space-y-3">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                            Pilih Pintu / Unit Kamar <span class="text-gray-400 font-normal">(Otomatis update Papan Status)</span>
                                                        </label>
                                                        <select name="room_unit_id"
                                                                class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-xs bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">
                                                            <option value="">— Pilih unit nanti secara manual —</option>
                                                            @foreach($availableUnits as $unit)
                                                                <option value="{{ $unit->id }}">{{ $unit->unit_number }} (Kosong)</option>
                                                            @endforeach
                                                        </select>
                                                        @if($availableUnits->isEmpty())
                                                            <p class="text-[10px] text-amber-600 mt-1">
                                                                Belum ada unit pintu berstatus Kosong untuk tipe kamar ini.
                                                            </p>
                                                        @endif
                                                    </div>

                                                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                                                        <button type="button" @click="approveModal = false"
                                                            class="w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition cursor-pointer">
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                            class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition cursor-pointer">
                                                            Ya, Setujui
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($booking->status === 'checkout_requested')
                                    <div x-data="{ confirmCheckoutModal: false }" class="flex justify-center">
                                        <button type="button" @click="confirmCheckoutModal = true"
                                            class="px-3 py-1.5 bg-gray-900 hover:bg-black text-white font-bold text-[11px] rounded-xl transition cursor-pointer whitespace-nowrap">
                                            Konfirmasi Check-Out
                                        </button>

                                        <!-- Modal Konfirmasi Check-Out (Rapi & Centered) -->
                                        <div x-show="confirmCheckoutModal" x-cloak
                                             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs">
                                            <div @click.outside="confirmCheckoutModal = false"
                                                 class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-center whitespace-normal">

                                                <!-- Ikon Tengah -->
                                                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                                    </svg>
                                                </div>

                                                <!-- Judul & Deskripsi -->
                                                <h3 class="text-base font-extrabold text-gray-900">Konfirmasi Check-Out?</h3>
                                                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                                    Selesaikan masa sewa atas nama <strong class="text-gray-800">{{ $cleanTenantName }}</strong>
                                                    <span class="block font-mono text-[11px] text-gray-400 mt-0.5">{{ $booking->booking_code }}</span>
                                                </p>

                                                @php
                                                    $isEscrowHeld = $booking->payment_method === 'midtrans'
                                                        && $booking->payment_status === 'paid'
                                                        && $booking->payout_status === 'held';
                                                    $netEscrow = max(0, (int) $booking->total_price - (int) $booking->platform_fee);
                                                @endphp

                                                <div class="mt-3 space-y-2">
                                                    <div class="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-100 text-[11px] font-semibold text-emerald-700">
                                                        Kuota kamar akan otomatis bertambah <strong>+1</strong>
                                                    </div>

                                                    @if($isEscrowHeld)
                                                        <div class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200/80 text-[11px] font-semibold text-amber-700">
                                                            Dana Escrow <strong>Rp{{ number_format($netEscrow, 0, ',', '.') }}</strong> akan langsung cair ke Saldo Siap Tarik
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Tombol Sejajar 50:50 -->
                                                <form action="/owner/bookings/{{ $booking->id }}/confirm-checkout" method="POST"
                                                      class="grid grid-cols-2 gap-2.5 mt-5">
                                                    @csrf
                                                    <button type="button" @click="confirmCheckoutModal = false"
                                                        class="w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition cursor-pointer">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                        class="w-full py-2.5 rounded-xl bg-gray-900 hover:bg-black text-white font-bold text-xs transition cursor-pointer">
                                                        Ya, Konfirmasi
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($booking->status === 'completed')
                                    <span class="text-[11px] text-emerald-600 font-semibold text-center block">Sudah Check-Out</span>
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