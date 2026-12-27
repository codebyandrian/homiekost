@extends('layouts.dashboard')

@section('title', 'Properti & Kamar Saya - Homiekost')

@section('content')
@php
    $user = auth()->user();
    $pkg = $user->getActivePackage();
    $maxKost = $pkg === 'starter' ? 1 : ($pkg === 'pro' ? 5 : 999);
    $usedKost = $kosts->count();
    $canAddMore = $usedKost < $maxKost;
@endphp

<div class="space-y-6" x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-600 font-bold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header & Info Kuota Paket -->
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold text-primary-600 uppercase tracking-wider bg-orange-50 px-2.5 py-0.5 rounded-lg">
                    Manajemen Inventaris Unit
                </span>
                <span class="text-[11px] font-bold text-gray-600 bg-gray-100 px-2.5 py-0.5 rounded-lg">
                    Kuota Paket {{ ucfirst($pkg) }}: {{ $usedKost }} / {{ $maxKost === 999 ? 'Unlimited' : $maxKost }} Properti
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mt-2">Properti & Kamar Saya</h1>
            <p class="text-xs text-gray-500 mt-0.5">Kelola daftar kost, foto ruangan, tarif sewa bulanan, dan ketersediaan stok kamar.</p>
        </div>

        @if($canAddMore)
            <a href="/owner/kosts/create"
               class="px-5 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition inline-flex items-center gap-2 self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Properti Baru</span>
            </a>
        @else
            <a href="/pricing"
               class="px-5 py-3 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition inline-flex items-center gap-2 self-start sm:self-auto">
                <span>Kuota Penuh • Upgrade Paket</span>
            </a>
        @endif
    </div>

    <!-- Grid Kartu Properti -->
    @if($kosts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($kosts as $kost)
                @php
                    $mainRoom = $kost->rooms->first();
                    $price = $mainRoom ? $mainRoom->price_per_month : 0;
                    $image = ($mainRoom && !empty($mainRoom->images)) ? $mainRoom->images[0] : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                    $totalR = $mainRoom ? $mainRoom->total_rooms : 0;
                    $availR = $mainRoom ? $mainRoom->available_rooms : 0;
                    $occupiedR = max(0, $totalR - $availR);
                    $occPercent = $totalR > 0 ? round(($occupiedR / $totalR) * 100) : 0;
                @endphp

                <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="relative h-44 w-full bg-gray-100 overflow-hidden">
                            <img src="{{ $image }}" alt="{{ $kost->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider text-white
                                {{ strtolower($kost->type) === 'putra' ? 'bg-blue-600' : (strtolower($kost->type) === 'putri' ? 'bg-pink-600' : 'bg-purple-600') }}">
                                {{ $kost->type }}
                            </span>

                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[11px] font-bold
                                {{ $kost->is_verified ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                                {{ $kost->is_verified ? 'Terverifikasi' : 'Menunggu Review' }}
                            </span>
                        </div>

                        <div class="p-5 space-y-3">
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-base line-clamp-1">{{ $kost->name }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $kost->address }}, {{ $kost->city }}</p>
                            </div>

                            @if($mainRoom)
                                <div class="p-3.5 bg-gray-50 rounded-2xl border border-gray-100 space-y-2.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-gray-700 truncate pr-2">{{ $mainRoom->room_name }}</span>
                                        <span class="text-primary-600 font-extrabold shrink-0">Rp{{ number_format($price, 0, ',', '.') }}/bln</span>
                                    </div>

                                    <!-- Bar Okupansi Kamar -->
                                    <div>
                                        <div class="flex justify-between text-[11px] mb-1">
                                            <span class="text-gray-500 font-semibold">Terisi {{ $occupiedR }}/{{ $totalR }} Kamar ({{ $occPercent }}%)</span>
                                            <span class="font-bold text-emerald-600">Sisa {{ $availR }}</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-primary-500 rounded-full" style="width: {{ $occPercent }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Aksi -->
                    <div class="p-5 pt-0 flex items-center gap-2">
                        <a href="/kost/{{ $kost->slug }}" target="_blank"
                           class="px-3 py-2.5 bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 font-bold text-xs rounded-xl transition"
                           title="Lihat Tampilan Publik">
                            Lihat
                        </a>
                        <a href="/owner/kosts/{{ $kost->id }}/edit"
                           class="flex-1 py-2.5 text-center bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition">
                            Edit Properti
                        </a>
                        <a href="{{ route('owner.kosts.units', $kost->id) }}"
                            class="px-3 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 text-primary-600 text-xs font-bold transition shrink-0">
                                Kamar
                        </a>
                        <button type="button"
                            @click="deleteUrl = '/owner/kosts/{{ $kost->id }}'; deleteName = '{{ addslashes($kost->name) }}'; deleteModal = true"
                            class="p-2.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white rounded-xl transition cursor-pointer"
                            title="Hapus Properti">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-xs space-y-4 max-w-lg mx-auto">
            <h3 class="text-lg font-extrabold text-gray-900">Belum Ada Properti Kost</h3>
            <p class="text-xs text-gray-500">Daftarkan unit kost milikmu untuk mulai menerima pengajuan sewa dari calon penghuni.</p>
            <a href="/owner/kosts/create" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition">
                Tambah Properti Sekarang
            </a>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus Properti -->
    <div x-show="deleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.away="deleteModal = false" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-xl space-y-4">
            <h3 class="text-base font-extrabold text-gray-900">Hapus Properti Kost?</h3>
            <p class="text-xs text-gray-600 leading-relaxed">
                Anda akan menghapus <strong class="text-gray-900" x-text="deleteName"></strong> beserta seluruh data kamar dan riwayat terkait. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="deleteModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Ya, Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection