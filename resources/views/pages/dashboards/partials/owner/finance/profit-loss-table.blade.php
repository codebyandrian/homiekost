<!-- Tabel Rincian Profit & Loss per Properti -->
<div class="space-y-3">
    <div class="flex items-center justify-between">
        <h3 class="text-sm font-extrabold text-gray-900">Rincian Laporan Laba / Rugi per Properti</h3>
        <span class="text-[11px] font-semibold text-gray-400">Diurutkan berdasarkan unit terdaftar</span>
    </div>

    <div class="overflow-x-auto border border-gray-100 rounded-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                    <th class="py-3.5 px-4">Properti & Okupansi</th>
                    <th class="py-3.5 px-4">Pemasukan Sewa</th>
                    <th class="py-3.5 px-4">Biaya Operasional</th>
                    <th class="py-3.5 px-4">Laba / Rugi Bersih</th>
                    <th class="py-3.5 px-4">Profit Margin</th>
                    <th class="py-3.5 px-4 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs">
                @forelse($propertyFinancials as $item)
                    <tr class="hover:bg-gray-50/70 transition">
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-gray-900">{{ $item['kost_name'] }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[11px] text-gray-500">{{ $item['city'] }}</span>
                                <span class="text-gray-300">•</span>
                                <span class="text-[11px] font-semibold text-primary-600">
                                    Terisi {{ $item['occupied_rooms'] }}/{{ $item['total_rooms'] }} Kamar ({{ $item['occupancy_rate'] }}%)
                                </span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-gray-800 whitespace-nowrap">
                            Rp{{ number_format($item['income'], 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-red-600 whitespace-nowrap">
                            Rp{{ number_format($item['expense'], 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 font-extrabold whitespace-nowrap {{ $item['net_profit'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $item['net_profit'] >= 0 ? '+' : '-' }} Rp{{ number_format(abs($item['net_profit']), 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="w-28">
                                <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                    <span class="{{ $item['profit_margin'] >= 0 ? 'text-gray-800' : 'text-red-600' }}">{{ $item['profit_margin'] }}%</span>
                                </div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $item['profit_margin'] >= 0 ? 'bg-primary-500' : 'bg-red-500' }}"
                                         style="width: {{ min(100, max(5, abs($item['profit_margin']))) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            @if($item['net_profit'] > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px]">
                                    UNTUNG
                                </span>
                            @elseif($item['net_profit'] === 0)
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[11px]">
                                    IMPAS (BEP)
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 border border-red-200 font-bold text-[11px]">
                                    RUGI
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400">
                            Belum ada properti kost terdaftar untuk dihitung laporan keuangannya.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Pengeluaran Operasional Tercatat -->
@if($expenses->count() > 0)
    <div class="pt-2 space-y-3">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-500">Log Pengeluaran Operasional Terbaru</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($expenses->take(6) as $exp)
                <div class="p-3.5 rounded-2xl border border-gray-100 bg-gray-50/70 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-white border border-gray-200 text-[10px] font-bold text-gray-700">
                                {{ $exp->category }}
                            </span>
                            <span class="text-[11px] font-semibold text-primary-600 truncate">{{ $exp->kost->name ?? '-' }}</span>
                        </div>
                        <p class="text-xs font-bold text-gray-900 mt-1 truncate">{{ $exp->title }}</p>
                        <p class="text-[11px] text-gray-400">{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}{{ $exp->notes ? ' • ' . $exp->notes : '' }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs font-extrabold text-red-600">-Rp{{ number_format($exp->amount, 0, ',', '.') }}</span>
                        <form action="/owner/expenses/{{ $exp->id }}" method="POST" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 transition cursor-pointer" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif