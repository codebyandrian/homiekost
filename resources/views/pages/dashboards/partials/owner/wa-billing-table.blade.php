<!-- Tabel Penghuni Aktif & Tagihan Sekali Tekan WA -->
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-md bg-orange-50 text-primary-600 text-[10px] font-extrabold uppercase">Fitur Paket Pro & Enterprise</span>
            </div>
            <h3 class="font-extrabold text-gray-900 text-base mt-1">Penghuni Aktif & Tagihan Sekali Tekan WA</h3>
            <p class="text-xs text-gray-500">Pantau status pelunasan per bulan dan kirim pengingat tagihan WhatsApp dalam satu klik.</p>
        </div>
        <span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-100 self-start sm:self-auto">
            {{ $approvedBookings->count() }} Penghuni Aktif
        </span>
    </div>

    @if($approvedBookings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4">Penghuni</th>
                        <th class="py-3.5 px-4">Kost & Kamar</th>
                        <th class="py-3.5 px-4">Skema & Progres Bayar</th>
                        <th class="py-3.5 px-4">Jatuh Tempo & Tagihan</th>
                        <th class="py-3.5 px-4 text-right">Aksi Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($approvedBookings as $activeBooking)
                        @php
                            $isMonthly = ($activeBooking->payment_scheme ?? 'full') === 'monthly' && $activeBooking->duration_months > 1;
                            $paidMonths = $activeBooking->paid_months > 0 ? $activeBooking->paid_months : ($isMonthly ? 1 : $activeBooking->duration_months);
                            $nextMonthNum = $paidMonths + 1;
                            $isFullyPaid = $paidMonths >= $activeBooking->duration_months;

                            $rawPhone = preg_replace('/[^0-9]/', '', $activeBooking->tenant->phone ?? '');
                            $waPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : $rawPhone;

                            $monthlyBill = $activeBooking->room->price_per_month ?? 0;
                            $dueDateFormatted = $activeBooking->due_date ? date('d M Y', strtotime($activeBooking->due_date)) : '-';

                            $waMsg = rawurlencode(
                                "Halo Kak {$activeBooking->tenant->name},\n\n"
                                . "Berikut pengingat tagihan sewa kamar dari *{$activeBooking->room->kost->name}* (Homiekost):\n"
                                . "- Kode Sewa: *{$activeBooking->booking_code}*\n"
                                . "- Kamar: *{$activeBooking->room->room_name}*\n"
                                . "- Tagihan Periode: *Bulan ke-{$nextMonthNum} dari {$activeBooking->duration_months} Bulan*\n"
                                . "- Nominal Tagihan: *Rp" . number_format($monthlyBill, 0, ',', '.') . "*\n"
                                . "- Jatuh Tempo: *{$dueDateFormatted}*\n\n"
                                . "Mohon konfirmasi jika sudah melakukan pembayaran ya Kak. Terima kasih!"
                            );
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900 text-sm block">{{ $activeBooking->tenant->name }}</span>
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
                            </td>
                            <td class="py-3.5 px-4">
                                @if($isFullyPaid)
                                    <span class="text-xs font-bold text-emerald-600">Lunas Seluruh Periode</span>
                                @else
                                    <span class="font-extrabold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-lg border border-amber-100 inline-block">
                                        {{ $dueDateFormatted }}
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
                                        @else
                                            <span class="text-gray-400 italic text-[11px]">No HP kosong</span>
                                        @endif

                                        <form action="/owner/bookings/{{ $activeBooking->id }}/mark-installment-paid" method="POST"
                                              onsubmit="return confirm('Konfirmasi pelunasan sewa bulan ke-{{ $nextMonthNum }} untuk {{ addslashes($activeBooking->tenant->name) }}?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-gray-900 hover:bg-black text-white rounded-xl font-bold text-[11px] transition cursor-pointer">
                                                Lunas Bln {{ $nextMonthNum }}
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[11px] font-semibold text-gray-400">Tidak ada tagihan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-8 text-center text-gray-400 text-xs">
            Belum ada penghuni aktif di properti kost milikmu saat ini.
        </div>
    @endif
</div>