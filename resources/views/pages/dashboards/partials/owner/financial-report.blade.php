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

<style>
@media print {
    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    body {
        background: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Sembunyikan sidebar, topbar, dan elemen navigasi dashboard */
    aside, nav, header, .print-hidden {
        display: none !important;
    }

    /* Pastikan area laporan full width tanpa shadow */
    main, #top, #laporan-keuangan {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        max-width: 100% !important;
        width: 100% !important;
        background: #ffffff !important;
    }

    /* Hindari card/chart/tabel terpotong di tengah halaman */
    .print-avoid-break {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }
}
</style>

<div id="laporan-keuangan" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-7" x-data="{ expenseModal: false, periodMode: '{{ $periodMode }}' }">

    <!-- KOP LAPORAN KHUSUS CETAK / PDF -->
    <div class="hidden print:flex items-start justify-between border-b-2 border-gray-900 pb-4 mb-5">
        <div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#f97316] text-white font-black text-base flex items-center justify-center">
                    H
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-gray-900">homiekost</span>
                    <span class="block text-[9px] font-bold uppercase tracking-widest text-[#f97316] -mt-1">Executive Financial Report</span>
                </div>
            </div>
            <p class="text-[11px] text-gray-500 mt-2">
                Mitra Pemilik: <strong class="text-gray-900">{{ auth()->user()->name }}</strong>
                @if(auth()->user()->email) • {{ auth()->user()->email }} @endif
            </p>
        </div>

        <div class="text-right">
            <p class="text-sm font-extrabold text-gray-900">Laporan Laba / Rugi & Arus Kas</p>
            <p class="text-[11px] font-semibold text-gray-600 mt-0.5">Periode: {{ $periodLabel }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
        </div>
    </div>

    <!-- Header Laporan Eksekutif & Filter (Disembunyikan saat cetak) -->
    <div class="print:hidden flex flex-col xl:flex-row xl:items-center justify-between gap-4 border-b border-gray-100 pb-6">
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

    <!-- FOOTER & TANDA TANGAN KHUSUS CETAK / PDF -->
    <div class="hidden print:flex items-end justify-between pt-6 mt-6 border-t border-gray-200 print-avoid-break">
        <div class="text-[10px] text-gray-400 space-y-0.5">
            <p class="font-bold text-gray-600">Dokumen ini dibuat secara otomatis oleh sistem Homiekost.</p>
            <p>Data mencakup pendapatan sewa terealisasi dan beban operasional tercatat pada periode {{ $periodLabel }}.</p>
        </div>

        <div class="text-center w-48">
            <p class="text-[10px] text-gray-500 mb-10">Semarang, {{ now()->format('d M Y') }}</p>
            <div class="border-t border-gray-800 pt-1">
                <p class="text-xs font-extrabold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-gray-500">Pemilik Properti</p>
            </div>
        </div>
    </div>

</div>