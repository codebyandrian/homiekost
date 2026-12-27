<section id="cari" class="relative bg-cover bg-center py-20 lg:py-28 overflow-visible" style="background-image: url('{{ asset('images/hero-room.jpg') }}');">
    
    <!-- Gradient Tipis & Transparan (Tanpa Blur) agar Gambar Tetap HD & Cerah -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/15 to-black/30"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        
        <div class="max-w-3xl mx-auto text-center space-y-6">
            
            <!-- Badge Info -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/20 text-white border border-white/30 text-xs font-semibold uppercase tracking-wider backdrop-blur-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-orange-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                </svg>
                <span>Platform Sewa Kost Modern</span>
            </div>

            <!-- Headline Utama (Dipertajam dengan drop-shadow) -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight drop-shadow-md">
                Temukan Kost Nyaman & Aman Sesuai Kantongmu
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-white/95 font-medium max-w-2xl mx-auto drop-shadow-sm">
                Cari, bandingkan, dan sewa kamar kost di sekitar kampus atau lokasi kerjamu secara instan, fleksibel, dan transparan.
            </p>

            <!-- Floating Search Box Widget (Style Traveloka & Papikost) -->
            <div class="pt-4 max-w-4xl mx-auto">
                <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl p-4 sm:p-6 border border-white/40 text-left">
                    <form action="/search" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-center">
                        
                        <!-- Input Lokasi (Trigger Popup Modal) -->
                        <div x-data="{
                                showModal: false,
                                modalTab: 'kota',
                                search: '{{ request('location', '') }}',
                                popularCities: [
                                    { name: 'Semarang', image: '{{ asset('images/kota/semarang.png') }}' },
                                    { name: 'Yogyakarta', image: '{{ asset('images/kota/yogyakarta.png') }}' },
                                    { name: 'Jakarta', image: '{{ asset('images/kota/jakarta.png') }}' },
                                    { name: 'Bandung', image: '{{ asset('images/kota/bandung.png') }}' },
                                    { name: 'Surabaya', image: '{{ asset('images/kota/surabaya.png') }}' },
                                ],
                                cities: ['Semarang', 'Yogyakarta', 'Jakarta', 'Bandung', 'Surabaya', 'Solo', 'Malang'],
                                campuses: [
                                    { code: 'UDINUS', logo: '{{ asset('images/kampus/udinus.png') }}' },
                                    { code: 'UNDIP', logo: '{{ asset('images/kampus/undip.png') }}' },
                                    { code: 'UNNES', logo: '{{ asset('images/kampus/unnes.png') }}' },
                                    { code: 'UGM', logo: '{{ asset('images/kampus/ugm.png') }}' },
                                    { code: 'UI', logo: '{{ asset('images/kampus/ui.png') }}' },
                                    { code: 'ITB', logo: '{{ asset('images/kampus/itb.png') }}' },
                                    { code: 'UNAIR', logo: '{{ asset('images/kampus/unair.png') }}' },
                                ],
                                selectAndClose(val) {
                                    this.search = val;
                                    this.showModal = false;
                                }
                             }"
                             @keydown.escape.window="showModal = false">

                            <!-- Kotak Input di Hero (Klik untuk buka modal) -->
                            <div @click="showModal = true"
                                 class="flex flex-col gap-1 p-3 bg-gray-50/90 rounded-2xl border border-gray-200 hover:border-primary-500 hover:bg-white transition cursor-pointer">
                                <label class="text-xs font-semibold text-gray-500 flex items-center gap-1.5 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-primary-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                    Lokasi
                                </label>
                                <input type="text"
                                       name="location"
                                       x-model="search"
                                       readonly
                                       placeholder="Kampus / Kota"
                                       class="w-full bg-transparent text-sm font-semibold text-gray-800 focus:outline-none placeholder:font-normal placeholder:text-gray-400 cursor-pointer">
                            </div>

                            <!-- Popup Modal Pencarian Lokasi -->
                            <template x-teleport="body">
                                <div x-show="showModal"
                                     x-cloak
                                     x-transition.opacity
                                     class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">

                                    <!-- Card Modal -->
                                    <div @click.outside="showModal = false"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden text-left">

                                        <!-- Header: Close + Search Input -->
                                        <div class="flex items-center gap-3 p-4 sm:p-5 border-b border-gray-100">
                                            <button type="button" @click="showModal = false"
                                                    class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 cursor-pointer shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>

                                            <input type="text"
                                                   x-model="search"
                                                   placeholder="Cari lokasi, nama kampus, atau nama kost..."
                                                   class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-sm font-semibold text-gray-800 focus:outline-none transition">
                                        </div>

                                        <!-- Body Modal -->
                                        <div class="p-4 sm:p-6 space-y-5 max-h-[65vh] overflow-y-auto">
                                            <!-- Highlight 5 Kota Populer (Thumbnail Foto) -->
                                            <div class="grid grid-cols-5 gap-2 sm:gap-3">
                                                <template x-for="city in popularCities" :key="city.name">
                                                    <button type="button"
                                                            @click="selectAndClose(city.name)"
                                                            class="group flex flex-col items-center p-2 rounded-2xl border border-gray-100 hover:border-primary-500 hover:bg-orange-50/40 transition cursor-pointer">
                                                        <img :src="city.image" :alt="city.name"
                                                             class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl object-cover group-hover:scale-105 transition">
                                                        <span class="text-[11px] font-bold text-gray-800 mt-1.5 truncate w-full text-center" x-text="city.name"></span>
                                                    </button>
                                                </template>
                                            </div>

                                            <!-- Tab Switcher: Kota Besar / Kampus -->
                                            <div class="grid grid-cols-2 p-1 bg-gray-100 rounded-xl">
                                                <button type="button" @click="modalTab = 'kota'"
                                                        :class="modalTab === 'kota' ? 'bg-white text-primary-600 shadow-xs font-bold' : 'text-gray-500 font-semibold'"
                                                        class="py-2 text-xs sm:text-sm rounded-lg transition cursor-pointer">
                                                    Daerah / Kota
                                                </button>
                                                <button type="button" @click="modalTab = 'kampus'"
                                                        :class="modalTab === 'kampus' ? 'bg-white text-primary-600 shadow-xs font-bold' : 'text-gray-500 font-semibold'"
                                                        class="py-2 text-xs sm:text-sm rounded-lg transition cursor-pointer">
                                                    Kampus
                                                </button>
                                            </div>

                                            <!-- Isi Tab Kota -->
                                            <div x-show="modalTab === 'kota'" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                                <template x-for="city in cities" :key="city">
                                                    <button type="button"
                                                            @click="selectAndClose(city)"
                                                            :class="search === city ? 'border-primary-500 bg-orange-50 text-primary-600' : 'border-gray-100 bg-gray-50 text-gray-800 hover:border-primary-400'"
                                                            class="py-3 px-3 rounded-xl border text-xs sm:text-sm font-bold transition cursor-pointer"
                                                            x-text="city">
                                                    </button>
                                                </template>
                                            </div>

                                            <!-- Isi Tab Kampus -->
                                            <div x-show="modalTab === 'kampus'" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                                <template x-for="campus in campuses" :key="campus.code">
                                                    <button type="button"
                                                            @click="selectAndClose(campus.code)"
                                                            :class="search === campus.code ? 'border-primary-500 bg-orange-50 text-primary-600' : 'border-gray-100 bg-gray-50 text-gray-800 hover:border-primary-400'"
                                                            class="flex items-center gap-2 py-2.5 px-3 rounded-xl border text-xs sm:text-sm font-bold transition cursor-pointer">
                                                        <img :src="campus.logo" :alt="campus.code" class="w-6 h-6 object-contain shrink-0">
                                                        <span x-text="campus.code"></span>
                                                    </button>
                                                </template>
                                            </div>
                                        </div>

                                        <!-- Footer Tombol Terapkan -->
                                        <div class="p-4 border-t border-gray-100 bg-gray-50/70 flex justify-center">
                                            <button type="button"
                                                    @click="showModal = false"
                                                    class="px-8 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-sm rounded-2xl shadow-lg shadow-orange-500/25 transition cursor-pointer">
                                                Terapkan Lokasi
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Input Tipe Kost -->
                        <div class="flex flex-col gap-1 p-3 bg-gray-50/90 rounded-2xl border border-gray-200 focus-within:border-primary-500 focus-within:bg-white transition">
                            <label class="text-xs font-semibold text-gray-500 flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-primary-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                Tipe Kost
                            </label>
                            <select name="type" class="w-full bg-transparent text-sm font-semibold text-gray-800 focus:outline-none cursor-pointer">
                                <option value="">Semua Tipe</option>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                                <option value="campur">Campur</option>
                            </select>
                        </div>

                        <!-- Periode Sewa -->
                        <div class="flex flex-col gap-1 p-3 bg-gray-50/90 rounded-2xl border border-gray-200 focus-within:border-primary-500 focus-within:bg-white transition">
                            <label class="text-xs font-semibold text-gray-500 flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-primary-500">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                Periode Sewa
                            </label>
                            <select name="period" class="w-full bg-transparent text-sm font-semibold text-gray-800 focus:outline-none cursor-pointer">
                                <option value="monthly">Bulanan</option>
                                <option value="yearly">Tahunan</option>
                            </select>
                        </div>

                        <!-- Tombol Cari -->
                        <button type="submit" class="w-full h-full min-h-[52px] bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-2xl shadow-lg shadow-orange-500/30 transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <span>Cari Kost</span>
                        </button>

                    </form>
                </div>
            </div>

            <!-- Quick Stats Badge -->
            <div class="pt-4 flex flex-wrap justify-center items-center gap-6 sm:gap-10 text-white/95 text-xs sm:text-sm font-medium drop-shadow-sm">
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
                    <span>100% Kamar Terverifikasi</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-primary-400"></div>
                    <span>Sewa Instan & Transparan</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                    <span>Tanpa Biaya Perantara</span>
                </div>
            </div>

        </div>

    </div>
</section>