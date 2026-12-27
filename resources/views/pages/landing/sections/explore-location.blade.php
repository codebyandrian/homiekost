<!-- Section: Jelajahi Berdasarkan Lokasi (Opsi 2 Final: Logo Kanan Bawah 100% Jelas) -->
<section class="py-16 bg-gray-50/60 border-b border-gray-100" x-data="{ tab: 'kampus' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header & Tab Switcher -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Jelajahi Berdasarkan Lokasi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Temukan kost nyaman di sekitar kampus atau kota besar favorit di Indonesia
                </p>
            </div>

            <!-- Pill Tab Switcher -->
            <div class="inline-flex p-1.5 bg-gray-200/70 rounded-2xl self-start sm:self-auto shrink-0">
                <button type="button"
                        @click="tab = 'kampus'"
                        :class="tab === 'kampus'
                            ? 'bg-white text-primary-600 shadow-sm font-bold'
                            : 'text-gray-500 font-semibold hover:text-gray-800'"
                        class="px-5 py-2.5 text-xs sm:text-sm rounded-xl transition cursor-pointer">
                    Sekitar Kampus
                </button>
                <button type="button"
                        @click="tab = 'kota'"
                        :class="tab === 'kota'
                            ? 'bg-white text-primary-600 shadow-sm font-bold'
                            : 'text-gray-500 font-semibold hover:text-gray-800'"
                        class="px-5 py-2.5 text-xs sm:text-sm rounded-xl transition cursor-pointer">
                    Kota Besar
                </button>
            </div>
        </div>

        <!-- Tab 1: Sekitar Kampus -->
        <div x-show="tab === 'kampus'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">

            @php
                $campuses = [
                    ['code' => 'UDINUS', 'area' => 'Semarang', 'logo' => 'images/kampus/udinus.png'],
                    ['code' => 'UNDIP', 'area' => 'Semarang', 'logo' => 'images/kampus/undip.png'],
                    ['code' => 'UNNES', 'area' => 'Semarang', 'logo' => 'images/kampus/unnes.png'],
                    ['code' => 'UGM', 'area' => 'Yogyakarta', 'logo' => 'images/kampus/ugm.png'],
                    ['code' => 'UI', 'area' => 'Depok / Jakarta', 'logo' => 'images/kampus/ui.png'],
                    ['code' => 'ITB', 'area' => 'Bandung', 'logo' => 'images/kampus/itb.png'],
                    ['code' => 'UNAIR', 'area' => 'Surabaya', 'logo' => 'images/kampus/unair.png'],
                ];
            @endphp

            @foreach($campuses as $campus)
                <a href="{{ url('/search?location=' . urlencode($campus['code'])) }}"
                   class="group relative overflow-hidden p-5 h-32 bg-white rounded-3xl border border-gray-200/80 hover:border-primary-500 hover:shadow-lg hover:shadow-orange-100/70 transition duration-200 flex flex-col justify-between">
                    <!-- Logo 100% Jelas di Kanan Bawah -->
                    <img src="{{ asset($campus['logo']) }}"
                         alt="Logo {{ $campus['code'] }}"
                         class="absolute right-3 bottom-3 w-16 h-16 sm:w-18 sm:h-18 object-contain group-hover:scale-110 transition duration-300 pointer-events-none">

                    <div class="relative z-10 pr-16">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-primary-600 transition">
                            {{ $campus['code'] }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $campus['area'] }}
                        </p>
                    </div>

                    <span class="relative z-10 inline-flex items-center gap-1 text-[11px] font-bold text-primary-600 opacity-0 group-hover:opacity-100 transition">
                        Cari kost
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                </a>
            @endforeach

            <!-- Kartu Lihat Semua -->
            <a href="{{ url('/search') }}"
               class="group p-5 h-32 bg-orange-50/60 hover:bg-primary-500 rounded-3xl border border-dashed border-primary-300 hover:border-primary-500 transition duration-200 flex flex-col items-center justify-center text-center">
                <span class="inline-flex items-center gap-1.5 text-sm font-extrabold text-primary-600 group-hover:text-white transition">
                    Lihat Semua
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"
                         class="w-4 h-4 group-hover:translate-x-1 transition">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
                <span class="text-[11px] text-gray-500 group-hover:text-orange-100 mt-1 transition">
                    Kampus lainnya
                </span>
            </a>
        </div>

<!-- Tab 2: Kota Besar (Foto Full + Gradient Overlay) -->
        <div x-show="tab === 'kota'"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">

            @php
                $cities = [
                    ['name' => 'Semarang', 'desc' => 'Jawa Tengah', 'image' => 'images/kota/semarang.png'],
                    ['name' => 'Yogyakarta', 'desc' => 'DI Yogyakarta', 'image' => 'images/kota/yogyakarta.png'],
                    ['name' => 'Jakarta', 'desc' => 'DKI Jakarta', 'image' => 'images/kota/jakarta.png'],
                    ['name' => 'Bandung', 'desc' => 'Jawa Barat', 'image' => 'images/kota/bandung.png'],
                    ['name' => 'Surabaya', 'desc' => 'Jawa Timur', 'image' => 'images/kota/surabaya.png'],
                    ['name' => 'Solo', 'desc' => 'Jawa Tengah', 'image' => 'images/kota/solo.png'],
                    ['name' => 'Malang', 'desc' => 'Jawa Timur', 'image' => 'images/kota/malang.png'],
                ];
            @endphp

            @foreach($cities as $city)
                <a href="{{ url('/search?location=' . urlencode($city['name'])) }}"
                   class="group relative overflow-hidden h-32 sm:h-36 rounded-3xl bg-gray-900 border border-gray-200/80 hover:border-primary-500 hover:shadow-xl hover:shadow-orange-100/70 transition duration-300 flex flex-col justify-end p-5">
                    <!-- Foto Full Background -->
                    <img src="{{ asset($city['image']) }}"
                         alt="Kota {{ $city['name'] }}"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">

                    <!-- Gradient Overlay supaya teks tetap terbaca jelas -->
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/40 to-transparent group-hover:from-gray-900/95 transition"></div>

                    <!-- Teks di atas foto -->
                    <div class="relative z-10 flex items-end justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-extrabold text-white leading-tight group-hover:text-orange-300 transition">
                                {{ $city['name'] }}
                            </h3>
                            <p class="text-xs text-gray-200/90 mt-0.5">
                                {{ $city['desc'] }}
                            </p>
                        </div>

                        <span class="w-7 h-7 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-white flex items-center justify-center group-hover:bg-primary-500 group-hover:border-primary-500 transition shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach

            <!-- Kartu Lihat Semua -->
            <a href="{{ url('/search') }}"
               class="group p-5 h-32 sm:h-36 bg-orange-50/60 hover:bg-primary-500 rounded-3xl border border-dashed border-primary-300 hover:border-primary-500 transition duration-200 flex flex-col items-center justify-center text-center">
                <span class="inline-flex items-center gap-1.5 text-sm font-extrabold text-primary-600 group-hover:text-white transition">
                    Lihat Semua
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"
                         class="w-4 h-4 group-hover:translate-x-1 transition">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
                <span class="text-[11px] text-gray-500 group-hover:text-orange-100 mt-1 transition">
                    Kota lainnya
                </span>
            </a>
        </div>
    </div>
</section>