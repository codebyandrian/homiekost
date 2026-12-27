@extends('layouts.app')

@section('content')
@php
    $canUseWaBilling = in_array(
        strtolower(Auth::user()->getPackageLimits()['name'] ?? 'starter'),
        ['pro', 'enterprise', 'enterprise ads']
    );

    $units = $mainRoom ? $mainRoom->units : collect();
    $totalUnits = $units->count();
    $occupiedCount = $units->where('status', 'occupied')->count();
    $emptyCount = $units->where('status', 'empty')->count();
    $maintenanceCount = $units->where('status', 'maintenance')->count();
    $dueSoonCount = $units->filter(fn($u) => $u->isDueSoon())->count();
    $occupancyRate = $totalUnits > 0 ? round(($occupiedCount / $totalUnits) * 100) : 0;
@endphp

<div class="max-w-6xl mx-auto px-4 py-8" x-data="{
    openModal: false,
    deleteModal: false,
    filter: 'all',
    deleteTarget: { id: null, unit_number: '' },
    unit: {},
    editUnit(data) {
        this.unit = Object.assign({}, data);
        this.openModal = true;
    },
    confirmDelete(id, unitNumber) {
        this.deleteTarget = { id, unit_number: unitNumber };
        this.deleteModal = true;
    },
    isVisible(status, isDueSoon) {
        if (this.filter === 'all') return true;
        if (this.filter === 'due_soon') return isDueSoon;
        return status === this.filter;
    }
}">
    <!-- Header Properti & KPI Bar -->
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs mb-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <a href="{{ url('/owner/kosts') }}" class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700 font-bold transition">
                    ←
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-primary-600 bg-orange-50 px-2.5 py-0.5 rounded-md">
                            Kelola Unit Kamar
                        </span>
                        <span class="text-[10px] font-bold text-gray-500">• {{ $totalUnits }} Kamar</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">{{ $kost->name }}</h1>
                    </div>
            </div>

            @if($mainRoom && $mainRoom->units->count() < $mainRoom->total_rooms)
                <form action="{{ route('owner.kosts.units.generate', $kost->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-primary-500 hover:bg-primary-600 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        + Tambah {{ $mainRoom->total_rooms - $mainRoom->units->count() }} Pintu Kamar
                    </button>
                </form>
            @endif
        </div>

        <!-- Mini KPI Okupansi -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-4 border-t border-gray-100">
            <div class="bg-gray-50 rounded-2xl p-3 border border-gray-100">
                <p class="text-[10px] font-bold text-gray-400 uppercase">Persentase Terisi</p>
                <p class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $occupancyRate }}%</p>
                <div class="w-full h-1.5 bg-gray-200 rounded-full mt-1.5 overflow-hidden">
                    <div class="h-full bg-primary-500 rounded-full" style="width: {{ $occupancyRate }}%"></div>
                </div>
            </div>
            <div class="bg-emerald-50/70 rounded-2xl p-3 border border-emerald-100">
                <p class="text-[10px] font-bold text-emerald-600 uppercase">Kosong</p>
                <p class="text-lg font-extrabold text-emerald-700 mt-0.5">{{ $emptyCount }} <span class="text-xs font-semibold">pintu</span></p>
            </div>
            <div class="bg-blue-50/70 rounded-2xl p-3 border border-blue-100">
                <p class="text-[10px] font-bold text-blue-600 uppercase">Terisi</p>
                <p class="text-lg font-extrabold text-blue-700 mt-0.5">{{ $occupiedCount }} <span class="text-xs font-semibold">pintu</span></p>
            </div>
            <div class="bg-amber-50/70 rounded-2xl p-3 border border-amber-100">
                <p class="text-[10px] font-bold text-amber-600 uppercase">Jatuh Tempo</p>
                <p class="text-lg font-extrabold text-amber-700 mt-0.5">{{ $dueSoonCount }} <span class="text-xs font-semibold">pintu</span></p>
            </div>
            <div class="bg-red-50/70 rounded-2xl p-3 border border-red-100 col-span-2 sm:col-span-1">
                <p class="text-[10px] font-bold text-red-600 uppercase">Perbaikan</p>
                <p class="text-lg font-extrabold text-red-700 mt-0.5">{{ $maintenanceCount }} <span class="text-xs font-semibold">pintu</span></p>
            </div>
        </div>
    </div>

    <!-- Filter Pill Status -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap items-center gap-2">
            @foreach([
                'all' => 'Semua (' . $totalUnits . ')',
                'empty' => 'Kosong (' . $emptyCount . ')',
                'occupied' => 'Terisi (' . $occupiedCount . ')',
                'due_soon' => 'Jatuh Tempo (' . $dueSoonCount . ')',
                'maintenance' => 'Perbaikan (' . $maintenanceCount . ')',
            ] as $key => $label)
                <button type="button"
                    @click="filter = '{{ $key }}'"
                    :class="filter === '{{ $key }}'
                        ? 'bg-gray-900 text-white border-gray-900 shadow-xs'
                        : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'"
                    class="px-3.5 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <p class="text-[11px] text-gray-400 font-medium">Klik pintu atau ikon pensil untuk mengatur unit</p>
    </div>

    <!-- Area Blueprint Denah Bangunan -->
    <div class="rounded-3xl border border-gray-200 bg-slate-50/90 p-5 sm:p-7 shadow-inner"
         style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 18px 18px;">

        <div class="flex items-center justify-center mb-6">
            <span class="px-4 py-1.5 rounded-full bg-white border border-gray-200 shadow-xs text-[10px] font-extrabold uppercase tracking-widest text-gray-500">
                Papan Status Kamar • {{ $kost->name }}
            </span>
        </div>

        @if($units->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
                @foreach($units as $u)
                    @php
                        $isDueSoon = $u->isDueSoon();
                        $theme = match(true) {
                            $u->status === 'maintenance' => [
                                'border' => 'border-red-300 hover:border-red-500',
                                'header' => 'bg-red-500 text-white',
                                'dot'    => 'bg-red-500',
                                'label'  => 'Perbaikan',
                                'bg'     => 'bg-white',
                            ],
                            $isDueSoon => [
                                'border' => 'border-amber-300 hover:border-amber-500',
                                'header' => 'bg-amber-500 text-white',
                                'dot'    => 'bg-amber-500 animate-pulse',
                                'label'  => 'Jatuh Tempo',
                                'bg'     => 'bg-white',
                            ],
                            $u->status === 'occupied' => [
                                'border' => 'border-blue-300 hover:border-blue-500',
                                'header' => 'bg-blue-600 text-white',
                                'dot'    => 'bg-blue-500',
                                'label'  => 'Terisi',
                                'bg'     => 'bg-white',
                            ],
                            default => [
                                'border' => 'border-emerald-300 hover:border-emerald-500',
                                'header' => 'bg-emerald-500 text-white',
                                'dot'    => 'bg-emerald-500',
                                'label'  => 'Kosong',
                                'bg'     => 'bg-white',
                            ],
                        };
                        $waUrl = $canUseWaBilling ? $u->waBillingUrl($kost->name, $mainRoom->price_per_month) : null;
                        $initial = $u->tenant_name ? strtoupper(substr($u->tenant_name, 0, 1)) : '?';
                    @endphp

                    <div x-show="isVisible('{{ $u->status }}', {{ $isDueSoon ? 'true' : 'false' }})"
                         x-transition
                         @click="editUnit({
                            id: {{ $u->id }},
                            unit_number: '{{ $u->unit_number }}',
                            status: '{{ $u->status }}',
                            tenant_name: {{ Js::from($u->tenant_name ?? '') }},
                            tenant_phone: {{ Js::from($u->tenant_phone ?? '') }},
                            start_date: '{{ $u->start_date?->format('Y-m-d') ?? '' }}',
                            end_date: '{{ $u->end_date?->format('Y-m-d') ?? '' }}',
                            payment_status: '{{ $u->payment_status }}',
                            notes: {{ Js::from($u->notes ?? '') }},
                        })"
                        class="group relative rounded-2xl rounded-t-3xl border-2 {{ $theme['border'] }} {{ $theme['bg'] }} shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-200 cursor-pointer flex flex-col overflow-hidden">

                        <!-- Plat Nomor Pintu (Header Lengkungan) -->
                        <div class="{{ $theme['header'] }} px-4 py-2.5 flex items-center justify-between">
                            <span class="text-sm font-extrabold tracking-tight">Pintu {{ $u->unit_number }}</span>
                            <span class="flex items-center gap-1.5 text-[10px] font-bold bg-black/15 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                {{ $theme['label'] }}
                            </span>
                        </div>

                        <!-- Badan Pintu -->
                        <div class="p-4 flex-1 flex flex-col justify-between min-h-[140px]">
                            @if($u->status === 'occupied')
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-extrabold text-sm flex items-center justify-center shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-gray-900 truncate">{{ $u->tenant_name ?: 'Tanpa Nama' }}</p>
                                        <p class="text-[10px] text-gray-500 font-medium">
                                            {{ $u->start_date?->format('d M') ?? '-' }} – {{ $u->end_date?->format('d M y') ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            @elseif($u->status === 'maintenance')
                                <div class="text-center my-auto space-y-1">
                                    <div class="w-9 h-9 rounded-xl bg-red-50 text-red-500 mx-auto flex items-center justify-center text-base">🔧</div>
                                    <p class="text-[11px] font-bold text-red-700 line-clamp-2">{{ $u->notes ?: 'Sedang perbaikan' }}</p>
                                </div>
                            @else
                                <div class="text-center my-auto space-y-1">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center text-base group-hover:scale-110 transition">🔑</div>
                                    <p class="text-xs font-extrabold text-emerald-700">Siap Huni</p>
                                    <p class="text-[10px] text-gray-400">Klik isi penyewa</p>
                                </div>
                            @endif

                            <!-- Footer: Status Bayar + Aksi Cepat (Pensil & Sampah) -->
                            <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                @if($u->status === 'occupied')
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $u->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $u->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                                    </span>
                                @else
                                    <span class="text-[10px] font-semibold text-gray-400">
                                        Unit #{{ $u->unit_number }}
                                    </span>
                                @endif

                                <div class="flex items-center gap-1">
                                    @if($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" @click.stop title="Tagih WA"
                                           class="text-[10px] font-bold px-2 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition">
                                            WA
                                        </a>
                                    @endif
                                    <button type="button"
                                        @click.stop="editUnit({
                                            id: {{ $u->id }},
                                            unit_number: '{{ $u->unit_number }}',
                                            status: '{{ $u->status }}',
                                            tenant_name: {{ Js::from($u->tenant_name ?? '') }},
                                            tenant_phone: {{ Js::from($u->tenant_phone ?? '') }},
                                            start_date: '{{ $u->start_date?->format('Y-m-d') ?? '' }}',
                                            end_date: '{{ $u->end_date?->format('Y-m-d') ?? '' }}',
                                            payment_status: '{{ $u->payment_status }}',
                                            notes: {{ Js::from($u->notes ?? '') }},
                                        })"
                                        title="Edit Pintu {{ $u->unit_number }}"
                                        class="p-1.5 rounded-lg bg-gray-100 hover:bg-orange-50 text-gray-500 hover:text-primary-600 transition cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        @click.stop="confirmDelete({{ $u->id }}, '{{ $u->unit_number }}')"
                                        title="Hapus Pintu {{ $u->unit_number }}"
                                        class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 transition cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-10 text-center border border-dashed border-gray-300">
                <p class="text-sm font-bold text-gray-700">Belum ada denah pintu kamar.</p>
                <p class="text-xs text-gray-500 mt-1">Klik tombol <strong>Tambah Pintu Kamar</strong> di atas untuk membuat otomatis.</p>
            </div>
        @endif
    </div>

    <!-- Modal Edit Kamar -->
    <div x-show="openModal" x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div @click.away="openModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-lg font-extrabold text-gray-900" x-text="'Atur Pintu ' + unit.unit_number"></h3>
                <button type="button" @click="openModal = false" class="text-gray-400 hover:text-gray-700 text-xl cursor-pointer">×</button>
            </div>

            <form :action="'/owner/units/' + unit.id" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor / Nama Pintu</label>
                    <input type="text" name="unit_number" x-model="unit.unit_number" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Status Kamar</label>
                    <select name="status" x-model="unit.status" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <option value="empty">Kosong (Tersedia)</option>
                        <option value="occupied">Terisi</option>
                        <option value="maintenance">Perbaikan / Komplain</option>
                    </select>
                </div>

                <template x-if="unit.status === 'occupied'">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Penyewa</label>
                            <input type="text" name="tenant_name" x-model="unit.tenant_name" placeholder="Misal: Budi Santoso" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp</label>
                            <input type="text" name="tenant_phone" x-model="unit.tenant_phone" placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Mulai Sewa</label>
                                <input type="date" name="start_date" x-model="unit.start_date" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Jatuh Tempo</label>
                                <input type="date" name="end_date" x-model="unit.end_date" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Status Pembayaran Bulan Ini</label>
                            <select name="payment_status" x-model="unit.payment_status" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                                <option value="unpaid">Belum Bayar</option>
                                <option value="paid">Lunas</option>
                            </select>
                        </div>
                    </div>
                </template>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan (Opsional)</label>
                    <textarea name="notes" x-model="unit.notes" rows="2" placeholder="Misal: AC perlu diservis / sudah titip kunci" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"></textarea>
                </div>

                <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                    <button type="button" @click="openModal = false; confirmDelete(unit.id, unit.unit_number)"
                        class="px-3 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition cursor-pointer">
                        Hapus
                    </button>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="openModal = false" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary-500 hover:bg-primary-600 text-white text-xs font-bold cursor-pointer">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Kustom -->
    <div x-show="deleteModal" x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div @click.away="deleteModal = false" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 mx-auto flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-gray-900">Hapus Pintu <span x-text="deleteTarget.unit_number"></span>?</h3>
                <p class="text-xs text-gray-500 mt-1">Data penghuni dan catatan di kamar ini akan ikut terhapus dan tidak dapat dikembalikan.</p>
            </div>
            <form :action="'/owner/units/' + deleteTarget.id" method="POST" class="flex items-center justify-center gap-2 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection