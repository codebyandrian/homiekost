@props([
    'type' => 'Putri',
    'title',
    'slug',
    'location',
    'price',
    'rating' => '4.8',
    'available' => 'Sisa 2 Kamar',
    'image',
    'tier' => 'starter',
])

<div class="bg-white rounded-3xl overflow-hidden border {{ $tier === 'enterprise' ? 'border-primary-500/70' : 'border-gray-100' }} shadow-xs hover:border-primary-500 transition duration-300 flex flex-col h-full group">
    <!-- Image Header -->
    <a href="/kost/{{ $slug }}" class="relative h-48 sm:h-52 w-full overflow-hidden bg-gray-100 block">
        <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        
        <!-- Type Badge -->
        <span class="absolute top-3 left-3 px-3 py-1 rounded-xl text-xs font-bold uppercase tracking-wider
            {{ strtolower($type) === 'putra' ? 'bg-blue-600 text-white' : (strtolower($type) === 'putri' ? 'bg-pink-600 text-white' : 'bg-purple-600 text-white') }}">
            {{ $type }}
        </span>

        <!-- Tier / Verification Badge (Pojok Kanan Atas) -->
        @if($tier === 'enterprise')
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-primary-500 text-white">
                Mitra Utama
            </span>
        @elseif($tier === 'pro')
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-emerald-600 text-white">
                Terverifikasi
            </span>
        @endif

        <!-- Availability Badge -->
        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-900 text-white">
            {{ $available }}
        </span>
    </a>

    <!-- Body -->
    <div class="p-5 flex flex-col flex-grow justify-between">
        <div>
            <!-- Location & Rating -->
            <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                <span class="flex items-center gap-1 font-medium text-gray-600 truncate">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3.5 h-3.5 text-primary-500 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    {{ $location }}
                </span>
                <span class="flex items-center gap-1 font-bold text-gray-800 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-3.5 h-3.5 text-amber-400">
                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                    </svg>
                    {{ $rating }}
                </span>
            </div>

            <!-- Title -->
            <a href="/kost/{{ $slug }}" class="block mb-2">
                <h3 class="font-bold text-gray-900 text-base line-clamp-1 group-hover:text-primary-500 transition">
                    {{ $title }}
                </h3>
            </a>

            <!-- Mitra Prioritas Pill (Jika Pro / Enterprise) -->
            @if($tier === 'enterprise')
                <div class="mb-3">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-orange-50 border border-orange-200 text-primary-600 text-[10px] font-extrabold uppercase">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 shrink-0">
                            <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                        </svg>
                        <span>Rekomendasi Utama</span>
                    </span>
                </div>
            @elseif($tier === 'pro')
                <div class="mb-3">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold uppercase">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 shrink-0">
                            <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                        </svg>
                        <span>Mitra Prioritas</span>
                    </span>
                </div>
            @endif

            <!-- Facility Badges -->
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-1 bg-gray-50 text-gray-600 rounded-md border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3 h-3 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856a9.375 9.375 0 0113.788 0M1.924 8.674a13.5 13.5 0 0120.152 0M12 18.75h.008v.008H12v-.008z" />
                    </svg>
                    WiFi
                </span>
                <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-1 bg-gray-50 text-gray-600 rounded-md border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3 h-3 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-6-16.5v16.5" />
                    </svg>
                    AC
                </span>
                <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-1 bg-gray-50 text-gray-600 rounded-md border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-3 h-3 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    KM Dalam
                </span>
            </div>
        </div>

        <!-- Footer Price -->
        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
            <div>
                <span class="text-xs text-gray-400 block">Mulai dari</span>
                <span class="text-base font-extrabold text-primary-500">Rp{{ number_format($price, 0, ',', '.') }}</span>
                <span class="text-xs text-gray-500">/ bln</span>
            </div>
            <a href="/kost/{{ $slug }}" class="px-3.5 py-2 text-xs font-semibold text-primary-600 bg-orange-50 hover:bg-primary-500 hover:text-white rounded-xl transition">
                Detail
            </a>
        </div>
    </div>
</div>