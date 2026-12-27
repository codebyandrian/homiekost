<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <span class="text-xs font-semibold text-gray-400 uppercase">Total Pemasukan Platform</span>
        <p class="text-2xl font-extrabold text-emerald-600 mt-2">Rp{{ number_format($totalPlatformIncome, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <span class="text-xs font-semibold text-gray-400 uppercase">Dari Paket Mitra (Pro/Ent)</span>
        <p class="text-2xl font-extrabold text-purple-600 mt-2">Rp{{ number_format($subscriptionRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <span class="text-xs font-semibold text-gray-400 uppercase">Dari Fee Transaksi Rp5.000</span>
        <p class="text-2xl font-extrabold text-primary-600 mt-2">Rp{{ number_format($platformRevenue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="font-extrabold text-gray-900 text-base">Riwayat Langganan Paket Mitra</h3>
        <p class="text-xs text-gray-500">Daftar pembayaran paket Pro (Rp99.000) dan Enterprise Ads (Rp249.000).</p>
    </div>

    @if($subscriptions->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6">Mitra</th>
                        <th class="py-4 px-6">Paket</th>
                        <th class="py-4 px-6">Nominal</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($subscriptions as $sub)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6 font-bold text-gray-900">{{ $sub->user->name ?? '-' }}</td>
                            <td class="py-4 px-6 uppercase font-bold text-purple-700">{{ $sub->package_type ?? $sub->plan ?? '-' }}</td>
                            <td class="py-4 px-6 font-bold text-gray-900">Rp{{ number_format($sub->amount ?? 0, 0, ',', '.') }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase {{ in_array($sub->status, ['paid', 'active', 'success']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $sub->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-500">{{ $sub->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-8 text-center text-gray-400 text-xs">Belum ada transaksi langganan paket Mitra yang tercatat.</div>
    @endif
</div>