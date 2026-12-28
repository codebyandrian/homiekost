<!-- 4 Kartu KPI Keuangan Eksekutif -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Pendapatan Kotor (Revenue)</p>
        <p class="text-xl font-extrabold text-gray-900 mt-1.5">Rp{{ number_format($totalPeriodIncome, 0, ',', '.') }}</p>
        <p class="text-[11px] text-gray-500 mt-1">Dari {{ $propertyFinancials->sum('active_tenants') }} kontrak sewa aktif</p>
    </div>

    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Beban Operasional (OPEX)</p>
        <p class="text-xl font-extrabold text-red-600 mt-1.5">- Rp{{ number_format($totalPeriodExpense, 0, ',', '.') }}</p>
        <p class="text-[11px] text-gray-500 mt-1">Utilitas, perawatan & operasional</p>
    </div>

    <div class="p-4 rounded-2xl {{ $totalPeriodNet >= 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-red-50/70 border-red-200' }} border">
        <div class="flex items-center justify-between">
            <p class="text-[11px] font-bold uppercase tracking-wider {{ $totalPeriodNet >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                Laba / Rugi Bersih (Net)
            </p>
            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $totalPeriodNet >= 0 ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }}">
                {{ $totalPeriodNet >= 0 ? 'Untung' : 'Rugi' }}
            </span>
        </div>
        <p class="text-xl font-extrabold {{ $totalPeriodNet >= 0 ? 'text-emerald-700' : 'text-red-700' }} mt-1.5">
            {{ $totalPeriodNet >= 0 ? '+' : '-' }} Rp{{ number_format(abs($totalPeriodNet), 0, ',', '.') }}
        </p>
        <p class="text-[11px] {{ $totalPeriodNet >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1">
            Selisih bersih setelah biaya operasional
        </p>
    </div>

    <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-200/80">
        <p class="text-[11px] font-bold uppercase tracking-wider text-primary-700">Profit Margin Bersih</p>
        <p class="text-xl font-extrabold text-primary-600 mt-1.5">{{ $overallProfitMargin }}%</p>
        <p class="text-[11px] text-gray-600 mt-1">
            {{ $overallProfitMargin >= 50 ? 'Efisiensi biaya sangat sehat' : ($overallProfitMargin > 0 ? 'Margin positif terjaga' : 'Perlu evaluasi biaya operasional') }}
        </p>
    </div>
</div>

<!-- Visualisasi Grafik (2 Kolom: Bar Chart Perbandingan Properti + Doughnut Distribusi Biaya) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Bar Chart Perbandingan Properti -->
    <div class="lg:col-span-8 p-5 rounded-2xl border border-gray-100 bg-gray-50/40">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-extrabold text-gray-900">Komparasi Arus Kas per Unit Properti</h3>
                <p class="text-[11px] text-gray-500">Perbandingan Pemasukan, Pengeluaran, dan Laba Bersih (dalam Rupiah)</p>
            </div>
        </div>
        <div class="relative h-64 w-full">
            <canvas id="propertyProfitChart"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart Komposisi Pengeluaran -->
    <div class="lg:col-span-4 p-5 rounded-2xl border border-gray-100 bg-gray-50/40 flex flex-col justify-between">
        <div>
            <h3 class="text-sm font-extrabold text-gray-900">Struktur Biaya Operasional</h3>
            <p class="text-[11px] text-gray-500">Proporsi pengeluaran berdasarkan kategori</p>
        </div>

        @if($expenseByCategory->count() > 0)
            <div class="relative h-48 w-full my-2">
                <canvas id="expenseCategoryChart"></canvas>
            </div>
        @else
            <div class="my-auto py-10 text-center">
                <p class="text-xs font-bold text-gray-400">Belum ada biaya tercatat</p>
                <p class="text-[11px] text-gray-400 mt-1">Klik "Catat Pengeluaran" untuk melihat grafik proporsi biaya.</p>
            </div>
        @endif

        <div class="pt-2 border-t border-gray-200/60 flex items-center justify-between text-[11px]">
            <span class="text-gray-500 font-semibold">Rasio Biaya / Pendapatan</span>
            <span class="font-extrabold text-gray-900">
                {{ $totalPeriodIncome > 0 ? round(($totalPeriodExpense / $totalPeriodIncome) * 100, 1) : 0 }}%
            </span>
        </div>
    </div>
</div>

<!-- Script Inisialisasi Chart.js -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const propertyLabels = @json($propertyFinancials->pluck('kost_name')->values());
    const incomeData = @json($propertyFinancials->pluck('income')->values());
    const expenseData = @json($propertyFinancials->pluck('expense')->values());
    const netData = @json($propertyFinancials->pluck('net_profit')->values());

    const barCtx = document.getElementById('propertyProfitChart');
    if (barCtx && propertyLabels.length > 0) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: propertyLabels,
                datasets: [
                    {
                        label: 'Pemasukan Sewa',
                        data: incomeData,
                        backgroundColor: '#f97316',
                        borderRadius: 8,
                        barPercentage: 0.65,
                    },
                    {
                        label: 'Biaya Operasional',
                        data: expenseData,
                        backgroundColor: '#ef4444',
                        borderRadius: 8,
                        barPercentage: 0.65,
                    },
                    {
                        label: 'Laba Bersih',
                        data: netData,
                        backgroundColor: '#10b981',
                        borderRadius: 8,
                        barPercentage: 0.65,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 10, usePointStyle: true, font: { size: 11, weight: 'bold' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.label + ': Rp' + Number(ctx.raw).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6' },
                        ticks: {
                            font: { size: 10 },
                            callback: (val) => {
                                const prefix = val < 0 ? '-Rp' : 'Rp';
                                const absVal = Math.abs(val);
                                if (absVal >= 1000000) return prefix + (absVal / 1000000).toFixed(1) + ' Jt';
                                if (absVal >= 1000) return prefix + (absVal / 1000).toFixed(0) + ' Rb';
                                return prefix + absVal;
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    }

    const catLabels = @json($expenseByCategory->keys()->values());
    const catValues = @json($expenseByCategory->values()->values());
    const pieCtx = document.getElementById('expenseCategoryChart');

    if (pieCtx && catLabels.length > 0) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: ['#f97316', '#3b82f6', '#10b981', '#8b5cf6', '#6b7280'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, usePointStyle: true, font: { size: 10, weight: 'bold' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const v = Number(ctx.raw);
                                return ctx.dataset.label + ': ' + (v < 0 ? '-Rp' : 'Rp') + Math.abs(v).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>