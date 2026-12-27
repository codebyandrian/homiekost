@php
    $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $currentPkgOwner = auth()->user()->getActivePackage();
    $periodLabel = $periodMode === 'monthly'
        ? ($monthNames[$selectedMonth] . ' ' . $selectedYear)
        : 'Akumulasi Seluruh Periode';
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div id="laporan-keuangan" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-7" x-data="{ expenseModal: false, periodMode: '{{ $periodMode }}' }">

    <!-- Header Laporan Eksekutif & Filter -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 border-b border-gray-100 pb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold text-primary-600 uppercase tracking-wider bg-orange-50 px-3 py-1 rounded-lg">
                    Executive Financial Report
                </span>
                <span class="text-[11px] font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-lg">
                    Periode: {{ $periodLabel }}
                </span>
                @if($currentPkgOwner === 'enterprise')
                    <span class="text-[10px] font-bold text-purple-700 bg-purple-50 border border-purple-200 px-2.5 py-0.5 rounded-lg">
                        Enterprise Analytics
                    </span>
                @endif
            </div>
            <h2 class="text-xl font-extrabold text-gray-900 mt-2 tracking-tight">Laporan Laba / Rugi & Arus Kas Properti</h2>
            <p class="text-xs text-gray-500 mt-0.5">Analisis pendapatan kotor, beban operasional, okupansi kamar, dan margin keuntungan bersih tiap unit kost.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="/owner/dashboard" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="finance">
                <select name="period_mode" x-model="periodMode"
                    class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:outline-none cursor-pointer">
                    <option value="all">Semua Waktu (Akumulasi)</option>
                    <option value="monthly">Filter Per Bulan</option>
                </select>

                <template x-if="periodMode === 'monthly'">
                    <div class="flex items-center gap-2">
                        <select name="month" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:outline-none cursor-pointer">
                            @foreach($monthNames as $num => $name)
                                <option value="{{ $num }}" {{ $selectedMonth === $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:outline-none cursor-pointer">
                            @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                                <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </template>

                <button type="submit" class="px-3.5 py-2 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer">
                    Terapkan
                </button>
            </form>

            <button type="button" @click="expenseModal = true"
                class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition inline-flex items-center gap-1.5 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Catat Pengeluaran</span>
            </button>

            <button type="button" onclick="window.print()"
                class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition inline-flex items-center gap-1.5 cursor-pointer">
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- 1. Kartu KPI & Visualisasi Grafik -->
    @include('pages.dashboards.partials.owner.finance.kpi-and-charts')

    <!-- 2. Tabel Rincian Laba/Rugi & Log Pengeluaran -->
    @include('pages.dashboards.partials.owner.finance.profit-loss-table')

    <!-- 3. Modal Catat Pengeluaran -->
    @include('pages.dashboards.partials.owner.finance.expense-modal')

</div>