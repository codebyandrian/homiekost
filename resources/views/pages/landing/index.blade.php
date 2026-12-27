@extends('layouts.app')

@section('title', 'Homiekost - Platform Sewa Kost Terpercaya')

@section('content')
    <!-- 1. Hero & Search Bar -->
    @include('pages.landing.sections.hero')

    <!-- 1B. Banner Rekomendasi Utama (Khusus Mitra Enterprise Ads) -->
    @if(isset($spotlightKosts) && $spotlightKosts->count() > 0)
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-primary-600 text-[11px] font-extrabold uppercase tracking-wider">
                        Rekomendasi Utama • Mitra Enterprise
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mt-2">
                        Hunian Pilihan Teratas
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                        Properti eksklusif dengan layanan prioritas dan fasilitas terverifikasi langsung oleh tim Homiekost.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach($spotlightKosts as $spot)
                    @php
                        $spotRoom = $spot->rooms->first();
                        $spotPrice = $spotRoom ? $spotRoom->price_per_month : 0;
                        $spotAvail = $spotRoom ? $spotRoom->available_rooms : 0;
                        $spotImage = ($spotRoom && !empty($spotRoom->images)) ? $spotRoom->images[0] : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                    @endphp

                    <a href="/kost/{{ $spot->slug }}" class="group bg-white rounded-3xl border-2 border-primary-500/80 overflow-hidden shadow-xs hover:border-primary-500 transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-48 w-full bg-gray-100 overflow-hidden">
                                <img src="{{ $spotImage }}" alt="{{ $spot->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-xl bg-primary-500 text-white text-[11px] font-extrabold uppercase tracking-wider">
                                    Rekomendasi Utama
                                </span>
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-xl bg-gray-900 text-white text-[11px] font-bold uppercase">
                                    {{ $spot->type }}
                                </span>
                            </div>

                            <div class="p-5 space-y-2">
                                <div class="flex items-center justify-between text-[11px] font-bold">
                                    <span class="text-emerald-600">Terverifikasi Resmi</span>
                                    <span class="text-gray-500">Sisa {{ $spotAvail }} Kamar</span>
                                </div>
                                <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-primary-600 transition line-clamp-1">
                                    {{ $spot->name }}
                                </h3>
                                <p class="text-xs text-gray-500 line-clamp-1">{{ $spot->address }}, {{ $spot->city }}</p>
                            </div>
                        </div>

                        <div class="px-5 py-4 bg-orange-50/50 border-t border-orange-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-gray-400 block">Mulai dari</span>
                                <span class="text-base font-extrabold text-primary-600">Rp{{ number_format($spotPrice, 0, ',', '.') }}<span class="text-xs font-semibold text-gray-500">/bln</span></span>
                            </div>
                            <span class="px-3.5 py-2 rounded-xl bg-primary-500 text-white font-bold text-xs">
                                Lihat Detail
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 1C. Jelajahi Berdasarkan Lokasi (Tab Kampus & Pekerja) -->
    @include('pages.landing.sections.explore-location')

    <!-- 2. Featured Kost List -->
    @include('pages.landing.sections.featured-kost')

    <!-- 3. Alur Booking -->
    @include('pages.landing.sections.booking-flow')

    <!-- 4. Why Choose Us -->
    @include('pages.landing.sections.why-us')

    <!-- 5. FAQ Accordion -->
    @include('pages.landing.sections.faq')

    <!-- 6. Mitra Business Banner -->
    @include('pages.landing.sections.mitra-banner')
@endsection