@extends('layouts.app')

@section('title', 'Cari Kost Impian - Homiekost')

@section('content')
    <div class="bg-gray-50/60 py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Pencarian Kost</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Menampilkan <strong class="text-gray-900">{{ $kosts->count() }}</strong> pilihan kost terverifikasi di
                    Homiekost.
                </p>
            </div>

            <!-- 2 Columns Layout: Filter Sidebar & Results Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Column: Filter Sidebar Widget -->
                <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs sticky top-28">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-5">
                        <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5 text-primary-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 18H7.5M3.75 12h16.5" />
                            </svg>
                            <span>Filter Pencarian</span>
                        </h3>
                        @if(request()->hasAny(['location', 'type', 'min_price', 'max_price', 'sort']))
                            <a href="/search" class="text-xs font-bold text-primary-500 hover:text-primary-600 transition">Reset
                                Filter</a>
                        @endif
                    </div>

                    <form action="/search" method="GET" class="space-y-5">

                        <!-- Search Input Location -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi / Nama Kost</label>
                            <div class="relative">
                                <input type="text" name="location" value="{{ request('location') }}"
                                    placeholder="Contoh: UDINUS, Semarang"
                                    class="w-full pl-9 pr-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor" class="w-4 h-4 text-gray-400 absolute left-3 top-3">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Tipe Kost Select -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe Kost</label>
                            <select name="type"
                                class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                                <option value="">Semua Tipe (Putra, Putri, Campur)</option>
                                <option value="putra" {{ request('type') === 'putra' ? 'selected' : '' }}>Khusus Putra
                                </option>
                                <option value="putri" {{ request('type') === 'putri' ? 'selected' : '' }}>Khusus Putri
                                </option>
                                <option value="campur" {{ request('type') === 'campur' ? 'selected' : '' }}>Kost Campur
                                </option>
                            </select>
                        </div>

                        <!-- Rentang Harga -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Batas Maksimal Harga /
                                Bulan</label>
                            <select name="max_price"
                                class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                                <option value="">Semua Harga</option>
                                <option value="1000000" {{ request('max_price') == '1000000' ? 'selected' : '' }}>
                                    < Rp1.000.000 / bln</option>
                                <option value="1500000" {{ request('max_price') == '1500000' ? 'selected' : '' }}>
                                    < Rp1.500.000 / bln</option>
                                <option value="2000000" {{ request('max_price') == '2000000' ? 'selected' : '' }}>
                                    < Rp2.000.000 / bln</option>
                            </select>
                        </div>

                        <!-- Urutkan Berdasarkan -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Urutkan Berdasarkan</label>
                            <select name="sort"
                                class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                                <option value="">Terbaru</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga
                                    Termurah</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga
                                    Tertinggi</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition cursor-pointer">
                            Terapkan Filter
                        </button>
                    </form>
                </div>

                <!-- Right Column: Kost Cards Grid -->
                <div class="lg:col-span-8">
                    @if($kosts->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($kosts as $kost)
                                @php
                                    $mainRoom = $kost->rooms->first();
                                    $price = $mainRoom ? $mainRoom->price_per_month : 0;
                                    $available = $mainRoom ? "Sisa {$mainRoom->available_rooms} Kamar" : 'Penuh';
                                    $image = ($mainRoom && !empty($mainRoom->images)) ? $mainRoom->images[0] : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                                @endphp

                                <x-kost-card :type="ucfirst($kost->type)" :title="$kost->name" :slug="$kost->slug"
                                    :location="$kost->address . ', ' . $kost->city" :price="$price" rating="4.9"
                                    :available="$available" :image="$image" :tier="$kost->owner ? $kost->owner->getActivePackage() : 'starter'" />
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-xs space-y-4">
                            <div
                                class="w-16 h-16 bg-orange-100 text-primary-500 rounded-2xl flex items-center justify-center mx-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor" class="w-8 h-8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Kost Tidak Ditemukan</h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    Tidak ada kamar kost yang sesuai dengan kriteria filter kamu. Coba sesuaikan kata kunci atau
                                    reset filter.
                                </p>
                            </div>
                            <a href="/search"
                                class="inline-block px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                                Tampilkan Semua Kost
                            </a>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
@endsection