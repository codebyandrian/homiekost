<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h3 class="font-extrabold text-gray-900 text-base">Monitoring Semua Transaksi Booking</h3>
            <p class="text-xs text-gray-500">Total {{ $totalBookings }} transaksi • {{ $dpBookingsCount }} menggunakan skema DP 10%.</p>
        </div>
        <div class="flex gap-1.5">
            <button type="button" @click="bookingFilter = 'all'" :class="bookingFilter === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">Semua</button>
            <button type="button" @click="bookingFilter = 'dp'" :class="bookingFilter === 'dp' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">DP 10%</button>
            <button type="button" @click="bookingFilter = 'paid'" :class="bookingFilter === 'paid' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">Lunas</button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-gray-600">
            <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                <tr>
                    <th class="py-4 px-6">Kode & Penyewa</th>
                    <th class="py-4 px-6">Properti & Kamar</th>
                    <th class="py-4 px-6">Skema</th>
                    <th class="py-4 px-6">Nominal & Fee</th>
                    <th class="py-4 px-6">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($allBookings as $b)
                    <tr x-show="bookingFilter === 'all' || (bookingFilter === 'dp' && '{{ $b->payment_scheme }}' === 'dp') || (bookingFilter === 'paid' && '{{ $b->payment_status }}' === 'paid')"
                        class="hover:bg-gray-50/60 transition">
                        <td class="py-4 px-6">
                            <span class="font-mono font-bold text-primary-600 block">{{ $b->booking_code }}</span>
                            <span class="font-semibold text-gray-800">{{ $b->tenant->name ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $b->room->kost->name ?? '-' }}</span>
                            <span class="text-[11px] text-gray-400">{{ $b->room->room_name ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                {{ $b->payment_scheme === 'dp' ? 'bg-orange-100 text-primary-600' : ($b->payment_scheme === 'monthly' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                {{ $b->payment_scheme === 'dp' ? 'DP 10%' : ($b->payment_scheme === 'monthly' ? 'Per Bulan' : 'Bayar Penuh') }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">Rp{{ number_format($b->total_price, 0, ',', '.') }}</span>
                            <span class="text-[11px] text-emerald-600 font-semibold">Fee: Rp{{ number_format($b->platform_fee ?? 0, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase {{ $b->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $b->payment_status === 'paid' ? 'Lunas' : 'Menunggu' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>