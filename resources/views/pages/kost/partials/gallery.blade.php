@php
    $cat = ($mainRoom && is_array($mainRoom->categorized_images)) ? $mainRoom->categorized_images : [];
    $allImgs = ($mainRoom && is_array($mainRoom->images)) ? $mainRoom->images : [];

    // Helper: ubah nilai (string atau array) menjadi array bersih
    $toArr = function ($val, $fallback = null) {
        if (is_array($val)) {
            $filtered = array_values(array_filter($val));
            if (count($filtered) > 0) return $filtered;
        } elseif (!empty($val)) {
            return [$val];
        }
        return $fallback ? [$fallback] : [];
    };

    $coverList = $toArr($cat['cover'] ?? null, $allImgs[0] ?? 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80');
    $roomList  = $toArr($cat['room'] ?? null, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80');
    $bathList  = $toArr($cat['bathroom'] ?? null, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80');
    $facList   = $toArr($cat['facility'] ?? null, 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=800&q=80');

    // String tunggal untuk thumbnail grid utama (bebas error htmlspecialchars)
    $coverImg = $coverList[0];
    $roomImg  = $roomList[0];
    $bathImg  = $bathList[0];
    $facImg   = $facList[0];
    $extraImg = $coverList[1] ?? ($roomList[1] ?? ($allImgs[1] ?? $coverImg));

    // URL video tour (opsional)
    $videoTourList = $toArr($cat['video_tour'] ?? null);

    // Masukkan semua foto multi-angle ke $galleryItems dengan kategori yang sesuai
    $galleryItems = collect();
    foreach ($coverList as $url) $galleryItems->push(['url' => $url, 'category' => 'Teras / Tampak Depan']);
    foreach ($roomList as $url)  $galleryItems->push(['url' => $url, 'category' => 'Area Kamar']);
    foreach ($bathList as $url)  $galleryItems->push(['url' => $url, 'category' => 'Kamar Mandi']);
    foreach ($facList as $url)   $galleryItems->push(['url' => $url, 'category' => 'Fasilitas Bersama']);

    // Tambahan foto lain di $mainRoom->images jika belum ada di $galleryItems
    foreach ($allImgs as $imgItem) {
        if (is_string($imgItem) && !$galleryItems->contains('url', $imgItem)) {
            $galleryItems->push([
                'url' => $imgItem,
                'category' => 'Area Kamar',
            ]);
        }
    }
@endphp

<div x-data="{
    galleryModal: false,
    activeCategory: 'Semua',
    images: {{ $galleryItems->values()->toJson() }},
    get filteredImages() {
        if (this.activeCategory === 'Semua') return this.images;
        return this.images.filter(img => img.category === this.activeCategory);
    }
}" class="mb-8">

    <!-- Bento Grid Galeri Full-Width (1 Besar Kiri + 2x2 Grid Kanan) -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 rounded-3xl overflow-hidden">
        
        <!-- Foto Utama Kiri (6 Kolom) -->
        <div @click="activeCategory = 'Teras / Tampak Depan'; galleryModal = true"
             class="md:col-span-6 relative h-72 sm:h-[400px] bg-gray-100 overflow-hidden group cursor-pointer">
            <img src="{{ $coverImg }}" alt="{{ $kost->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            <span class="absolute bottom-4 left-4 px-3.5 py-1.5 bg-black/65 backdrop-blur-md text-white text-xs font-bold rounded-xl">
                Teras / Tampak Depan
            </span>

            @if(count($videoTourList) > 0)
                <div x-show="activeCategory === 'Video Tour'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($videoTourList as $idx => $vUrl)
                        <div class="rounded-2xl overflow-hidden bg-black shadow-md border border-gray-200 flex flex-col">
                            <video src="{{ $vUrl }}" controls preload="metadata" class="w-full max-h-[60vh] object-contain">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                            <div class="px-3 py-2 bg-gray-900 text-white text-[11px] font-bold">
                                Video Tour #{{ $idx + 1 }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- 4 Foto Grid Kanan (6 Kolom, dibagi 2x2) -->
        <div class="md:col-span-6 grid grid-cols-2 gap-3 h-72 sm:h-[400px]">
            <!-- Kotak 1: Area Kamar -->
            <div @click="activeCategory = 'Area Kamar'; galleryModal = true"
                 class="relative bg-gray-100 overflow-hidden group cursor-pointer">
                <img src="{{ $roomImg }}" alt="Area Kamar" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute bottom-3 left-3 px-2.5 py-1 bg-black/65 backdrop-blur-md text-white text-[11px] font-bold rounded-lg">
                    Area Kamar
                </span>
            </div>

            <!-- Kotak 2: Kamar Mandi -->
            <div @click="activeCategory = 'Kamar Mandi'; galleryModal = true"
                 class="relative bg-gray-100 overflow-hidden group cursor-pointer">
                <img src="{{ $bathImg }}" alt="Kamar Mandi" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute bottom-3 left-3 px-2.5 py-1 bg-black/65 backdrop-blur-md text-white text-[11px] font-bold rounded-lg">
                    Kamar Mandi
                </span>
            </div>

            <!-- Kotak 3: Fasilitas Bersama -->
            <div @click="activeCategory = 'Fasilitas Bersama'; galleryModal = true"
                 class="relative bg-gray-100 overflow-hidden group cursor-pointer">
                <img src="{{ $facImg }}" alt="Fasilitas Bersama" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute bottom-3 left-3 px-2.5 py-1 bg-black/65 backdrop-blur-md text-white text-[11px] font-bold rounded-lg">
                    Fasilitas Bersama
                </span>
            </div>

            <!-- Kotak 4: Tombol Lihat Semua Foto -->
            <div @click="activeCategory = 'Semua'; galleryModal = true"
                 class="relative bg-gray-900 overflow-hidden group cursor-pointer">
                <img src="{{ $extraImg }}" alt="Semua Foto" class="w-full h-full object-cover opacity-55 group-hover:scale-105 group-hover:opacity-45 transition duration-300">
                <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-3 text-center">
                    <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-xs flex items-center justify-center mb-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-extrabold tracking-tight">Lihat semua foto</span>
                    <span class="text-[11px] text-gray-200 mt-0.5">+{{ $galleryItems->count() }} dokumentasi</span>
                </div>
            </div>
        </div>

    </div>

    

<!-- Modal Galeri Lengkap per Kategori -->
    <div x-show="galleryModal"
         x-transition.opacity
         class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6"
         x-cloak>
        <div @click.away="galleryModal = false" class="bg-white rounded-3xl max-w-5xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
            <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-gray-900">Galeri Foto {{ $kost->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Filter foto berdasarkan kategori ruangan properti.</p>
                    </div>
                    <button type="button" @click="galleryModal = false" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    @foreach(['Semua', 'Teras / Tampak Depan', 'Area Kamar', 'Kamar Mandi', 'Fasilitas Bersama'] as $cat)
                        <button type="button"
                            @click="activeCategory = '{{ $cat }}'"
                            :class="activeCategory === '{{ $cat }}'
                                ? 'bg-primary-500 text-white border-primary-500 shadow-xs'
                                : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-bold whitespace-nowrap transition cursor-pointer">
                            {{ $cat }}
                        </button>
                    @endforeach

                    @if(count($videoTourList) > 0)
                        <button type="button"
                            @click="activeCategory = 'Video Tour'"
                            :class="activeCategory === 'Video Tour'
                                ? 'bg-primary-500 text-white border-primary-500 shadow-xs'
                                : 'bg-orange-50 text-primary-600 border-orange-200 hover:bg-orange-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-bold whitespace-nowrap transition cursor-pointer flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
                                <path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.348c1.295.712 1.295 2.573 0 3.285L7.28 19.991c-1.25.687-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />
                            </svg>
                            Video Tour
                        </button>
                    @endif
                </div>
            </div>

            <div class="p-5 sm:p-6 overflow-y-auto flex-1 bg-gray-50/50">
                <!-- Tampilan Video Tour -->
                @if(count($videoTourList) > 0)
                    <div x-show="activeCategory === 'Video Tour'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($videoTourList as $idx => $vUrl)
                            <div class="rounded-2xl overflow-hidden bg-black shadow-lg border border-gray-200 flex flex-col">
                                <video src="{{ $vUrl }}" controls preload="metadata" class="w-full max-h-[60vh] object-contain">
                                    Browser Anda tidak mendukung pemutar video.
                                </video>
                                <div class="px-3 py-2 bg-gray-900 text-white text-[11px] font-bold">
                                    Video Tour #{{ $idx + 1 }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Grid Foto (Disembunyikan saat tab Video Tour aktif) -->
                <div x-show="activeCategory !== 'Video Tour'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="(img, idx) in filteredImages" :key="idx">
                        <div class="group relative rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-xs aspect-4/3">
                            <img :src="img.url" :alt="img.category" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <span x-text="img.category" class="absolute bottom-3 left-3 bg-black/70 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>