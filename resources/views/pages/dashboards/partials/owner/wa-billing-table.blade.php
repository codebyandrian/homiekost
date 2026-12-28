@php
    $totalActive = $approvedBookings->count();
    $unpaidCount = 0;
    $overdueCount = 0;
    $paidCount = 0;
    $totalUnpaidAmount = 0;
    $billingRowsMeta = [];

    foreach ($approvedBookings as $b) {
        $isM = ($b->payment_scheme ?? 'full') === 'monthly' && $b->duration_months > 1;
        $pM = $b->paid_months > 0 ? $b->paid_months : ($isM ? 1 : $b->duration_months);
        $fullyPaid = $pM >= $b->duration_months;

        $dueCarbon = $b->due_date ? \Carbon\Carbon::parse($b->due_date) : null;
        $isOver = !$fullyPaid && $dueCarbon && $dueCarbon->isPast() && !$dueCarbon->isToday();
        $rowStatus = $fullyPaid ? 'paid' : ($isOver ? 'overdue' : 'unpaid');
        $cleanN = trim(str_replace('(Penyewa)', '', $b->tenant->name));

        $billingRowsMeta[] = [
            'id' => $b->id,
            'status' => $rowStatus,
            'search' => strtolower($cleanN . ' ' . $b->room->kost->name . ' ' . $b->room->room_name . ' ' . ($b->tenant->phone ?? '')),
        ];

        if ($fullyPaid) {
            $paidCount++;
        } else {
            $unpaidCount++;
            $totalUnpaidAmount += ($b->room->price_per_month ?? 0);
            if ($isOver) {
                $overdueCount++;
            }
        }
    }
@endphp

<!-- Tabel Penghuni Aktif & Tagihan Sekali Tekan WA -->
<div class="space-y-5"
     x-data="{
         filter: 'all',
         search: '',
         page: 1,
         perPage: 5,
         rows: {{ \Illuminate\Support\Js::from($billingRowsMeta) }},
         get filteredIds() {
             const q = this.search.toLowerCase();
             return this.rows.filter(r => {
                 const matchFilter = this.filter === 'all'
                     || (this.filter === 'unpaid' && r.status !== 'paid')
                     || r.status === this.filter;
                 const matchSearch = !q || r.search.includes(q);
                 return matchFilter && matchSearch;
             }).map(r => r.id);
         },
         get totalFiltered() {
             return this.filteredIds.length;
         },
         get totalPages() {
             return Math.max(1, Math.ceil(this.totalFiltered / this.perPage));
         },
         get startIndex() {
             return (this.page - 1) * this.perPage;
         },
         get endIndex() {
             return Math.min(this.page * this.perPage, this.totalFiltered);
         },
         isVisible(id) {
             const idx = this.filteredIds.indexOf(id);
             return idx !== -1 && idx >= this.startIndex && idx < this.endIndex;
         }
     }"
     x-effect="if (page > totalPages) page = 1">

    <!-- 3 Mini Summary Card -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Perlu Ditagih</p>
                <p class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $unpaidCount }} <span class="text-xs font-semibold text-gray-400">Penghuni</span></p>
                <p class="text-[11px] font-semibold text-primary-600 mt-0.5">Rp{{ number_format($totalUnpaidAmount, 0, ',', '.') }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-primary-500 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border {{ $overdueCount > 0 ? 'border-red-200 bg-red-50/30' : 'border-gray-100' }} shadow-xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Terlambat Bayar</p>
                <p class="text-xl font-extrabold {{ $overdueCount > 0 ? 'text-red-600' : 'text-gray-900' }} mt-0.5">{{ $overdueCount }} <span class="text-xs font-semibold text-gray-400">Penghuni</span></p>
                <p class="text-[11px] font-semibold {{ $overdueCount > 0 ? 'text-red-600' : 'text-emerald-600' }} mt-0.5">
                    {{ $overdueCount > 0 ? 'Segera tindak lanjuti' : 'Tidak ada tunggakan' }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl {{ $overdueCount > 0 ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Lunas Periode Ini</p>
                <p class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $paidCount }} <span class="text-xs font-semibold text-gray-400">Penghuni</span></p>
                <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">Dari {{ $totalActive }} penghuni aktif</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Card Utama Tabel -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <!-- Header & Filter Bar -->
        <div class="p-6 border-b border-gray-100 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="px-2.5 py-0.5 rounded-md bg-orange-50 text-primary-600 text-[10px] font-extrabold uppercase">Fitur Paket Pro & Enterprise</span>
                    <h3 class="font-extrabold text-gray-900 text-base mt-1">Penghuni Aktif & Tagihan Sekali Tekan WA</h3>
                    <p class="text-xs text-gray-500">Pantau status pelunasan per bulan dan kirim pengingat tagihan WhatsApp dalam satu klik.</p>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-100 self-start sm:self-auto">
                    {{ $totalActive }} Penghuni Aktif
                </span>
            </div>

            <!-- Filter Pill + Search -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" @click="filter = 'all'; page = 1"
                        :class="filter === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer">
                        Semua ({{ $totalActive }})
                    </button>
                    <button type="button" @click="filter = 'unpaid'; page = 1"
                        :class="filter === 'unpaid' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer">
                        Perlu Ditagih ({{ $unpaidCount }})
                    </button>
                    <button type="button" @click="filter = 'overdue'; page = 1"
                        :class="filter === 'overdue' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer">
                        Terlambat ({{ $overdueCount }})
                    </button>
                    <button type="button" @click="filter = 'paid'; page = 1"
                        :class="filter === 'paid' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer">
                        Lunas ({{ $paidCount }})
                    </button>
                </div>

                <div class="relative w-full sm:w-64">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="text" x-model="search" @input="page = 1" placeholder="Cari nama / kost / kamar..."
                        class="w-full pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-medium text-gray-800 focus:outline-none focus:border-primary-400 transition">
                </div>
            </div>
        </div>

        @if($totalActive > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-4">Penghuni</th>
                            <th class="py-3.5 px-4">Kost & Kamar</th>
                            <th class="py-3.5 px-4">Skema & Progres</th>
                            <th class="py-3.5 px-4">Jatuh Tempo & Tagihan</th>
                            <th class="py-3.5 px-4 text-right">Aksi WA & Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($approvedBookings as $activeBooking)
                            @php
                                $isMonthly = ($activeBooking->payment_scheme ?? 'full') === 'monthly' && $activeBooking->duration_months > 1;
                                $paidMonths = $activeBooking->paid_months > 0 ? $activeBooking->paid_months : ($isMonthly ? 1 : $activeBooking->duration_months);
                                $nextMonthNum = $paidMonths + 1;
                                $isFullyPaid = $paidMonths >= $activeBooking->duration_months;

                                $dueDateCarbon = $activeBooking->due_date ? \Carbon\Carbon::parse($activeBooking->due_date) : null;
                                $isOverdue = !$isFullyPaid && $dueDateCarbon && $dueDateCarbon->isPast() && !$dueDateCarbon->isToday();
                                $overdueDays = $isOverdue ? $dueDateCarbon->diffInDays(now()) : 0;

                                $cleanName = trim(str_replace('(Penyewa)', '', $activeBooking->tenant->name));

                                $rawPhone = preg_replace('/[^0-9]/', '', $activeBooking->tenant->phone ?? '');
                                $waPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : $rawPhone;

                                $monthlyBill = $activeBooking->room->price_per_month ?? 0;
                                $dueDateFormatted = $dueDateCarbon ? $dueDateCarbon->format('d M Y') : '-';
                                $endDateFormatted = $activeBooking->start_date
                                    ? \Carbon\Carbon::parse($activeBooking->start_date)->addMonths(max(1, $activeBooking->duration_months))->format('d M Y')
                                    : null;

                                $waMsg = rawurlencode(
                                    "Halo Kak {$cleanName},\n\n"
                                    . "Berikut pengingat tagihan sewa kamar dari *{$activeBooking->room->kost->name}* (Homiekost):\n"
                                    . "- Kode Sewa: *{$activeBooking->booking_code}*\n"
                                    . "- Kamar: *{$activeBooking->room->room_name}*\n"
                                    . "- Tagihan Periode: *Bulan ke-{$nextMonthNum} dari {$activeBooking->duration_months} Bulan*\n"
                                    . "- Nominal Tagihan: *Rp" . number_format($monthlyBill, 0, ',', '.') . "*\n"
                                    . "- Jatuh Tempo: *{$dueDateFormatted}*\n\n"
                                    . "Mohon konfirmasi jika sudah melakukan pembayaran ya Kak. Terima kasih!"
                                );

                                $waPaidMsg = rawurlencode(
                                    "Halo Kak {$cleanName},\n\n"
                                    . "Terima kasih, pembayaran sewa *{$activeBooking->room->kost->name}* ({$activeBooking->room->room_name}) periode {$activeBooking->duration_months} bulan sudah tercatat *LUNAS*.\n"
                                    . ($endDateFormatted ? "Masa sewa aktif hingga *{$endDateFormatted}*.\n\n" : "\n")
                                    . "Jika ada kendala fasilitas atau rencana perpanjangan sewa, silakan kabari ya Kak!"
                                );
                            @endphp
                            <tr x-show="isVisible({{ $activeBooking->id }})"
                                class="hover:bg-gray-50/70 transition {{ $isOverdue ? 'bg-red-50/20' : '' }}">
                                <td class="py-3.5 px-4 {{ $isOverdue ? 'border-l-4 border-l-red-500' : '' }}">
                                    <span class="font-bold text-gray-900 text-sm block">{{ $cleanName }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $activeBooking->tenant->phone ?? 'No HP belum diisi' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-gray-800 block">{{ $activeBooking->room->kost->name }}</span>
                                    <span class="text-gray-500">{{ $activeBooking->room->room_name }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($isMonthly)
                                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-primary-600 border border-orange-200 font-bold text-[11px] inline-block">
                                            Per Bulan ({{ $paidMonths }}/{{ $activeBooking->duration_months }} Lunas)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 font-bold text-[11px] inline-block">
                                            Rapel Lunas ({{ $activeBooking->duration_months }} Bln)
                                        </span>
                                    @endif
                                    @if($endDateFormatted)
                                        <span class="block text-[10px] text-gray-400 mt-1">Berakhir {{ $endDateFormatted }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($isFullyPaid)
                                        <span class="text-xs font-bold text-emerald-600">Lunas Seluruh Periode</span>
                                    @else
                                        <span class="font-extrabold px-2.5 py-0.5 rounded-lg border inline-block {{ $isOverdue ? 'text-red-700 bg-red-50 border-red-200' : 'text-amber-700 bg-amber-50 border-amber-100' }}">
                                            {{ $dueDateFormatted }}
                                            @if($isOverdue)
                                                • Telat {{ $overdueDays }} hr
                                            @endif
                                        </span>
                                        <span class="block text-[11px] font-bold text-primary-600 mt-1">
                                            Tagihan Bln ke-{{ $nextMonthNum }}: Rp{{ number_format($monthlyBill, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if(!$isFullyPaid)
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            @if($waPhone)
                                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank"
                                                   class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold text-[11px] inline-flex items-center gap-1 transition">
                                                    <span>Tagih WA</span>
                                                </a>
                                            @endif
                                            <form action="/owner/bookings/{{ $activeBooking->id }}/mark-installment-paid" method="POST"
                                                  onsubmit="return confirm('Konfirmasi pelunasan sewa bulan ke-{{ $nextMonthNum }} untuk {{ addslashes($cleanName) }}?')">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1.5 bg-gray-900 hover:bg-black text-white rounded-xl font-bold text-[11px] transition cursor-pointer">
                                                    Lunas Bln {{ $nextMonthNum }}
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        @if($waPhone)
                                            <a href="https://wa.me/{{ $waPhone }}?text={{ $waPaidMsg }}" target="_blank"
                                               class="px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-[11px] inline-flex items-center gap-1.5 transition">
                                                <span>Chat WA</span>
                                            </a>
                                        @else
                                            <span class="text-[11px] font-semibold text-gray-400">No HP kosong</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Empty state saat filter/pencarian tidak cocok -->
            <div x-show="totalFiltered === 0" x-cloak class="p-8 text-center text-gray-400 text-xs">
                Tidak ada data penghuni yang sesuai dengan filter atau pencarian.
            </div>

            <!-- Bar Pagination -->
            <div x-show="totalPages > 1" x-cloak
                 class="px-6 py-4 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <span class="text-gray-500 font-medium">
                    Menampilkan <strong class="text-gray-800" x-text="(startIndex + 1) + '-' + endIndex"></strong>
                    dari <strong class="text-gray-800" x-text="totalFiltered"></strong> penghuni
                </span>

                <div class="flex items-center gap-1.5">
                    <button type="button"
                            @click="if (page > 1) page--"
                            :disabled="page === 1"
                            class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition cursor-pointer">
                        Sebelumnya
                    </button>

                    <span class="px-3 py-1.5 font-bold text-gray-600">
                        <span x-text="page"></span> / <span x-text="totalPages"></span>
                    </span>

                    <button type="button"
                            @click="if (page < totalPages) page++"
                            :disabled="page === totalPages"
                            class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition cursor-pointer">
                        Berikutnya
                    </button>
                </div>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">
                Belum ada penghuni aktif di properti kost milikmu saat ini.
            </div>
        @endif
    </div>
</div>