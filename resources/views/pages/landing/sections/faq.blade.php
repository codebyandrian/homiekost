<section id="faq" class="py-16 bg-gray-50" x-data="{ active: null }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <span class="text-xs font-semibold uppercase tracking-wider text-primary-500 bg-orange-100 px-3 py-1 rounded-full">
                Pertanyaan Umum
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mt-3 mb-2">
                Sering Ditanyakan (FAQ)
            </h2>
            <p class="text-sm text-gray-500">
                Informasi seputar layanan sewa, pembayaran, dan kemitraan di Homiekost.
            </p>
        </div>

        <!-- Accordion Items -->
        <div class="space-y-4">
            
            <!-- Item 1 -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <button @click="active = (active === 1 ? null : 1)" class="w-full p-5 text-left font-bold text-gray-900 flex justify-between items-center gap-4 hover:text-primary-500 transition cursor-pointer">
                    <span class="text-sm sm:text-base">Bagaimana cara memesan atau menyewa kamar kost di Homiekost?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
                         class="w-5 h-5 text-primary-500 transition duration-200 shrink-0" :class="{ 'rotate-180': active === 1 }">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="active === 1" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-3">
                    Kamu cukup mencari kriteria kost melalui widget pencarian, memilih kamar yang diminati, mengisi tanggal mulai sewa, lalu menekan tombol "Ajukan Sewa". Setelah disetujui pemilik kost, pembayaran dapat dilakukan secara langsung di platform.
                </div>
            </div>

            <!-- Item 2 -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <button @click="active = (active === 2 ? null : 2)" class="w-full p-5 text-left font-bold text-gray-900 flex justify-between items-center gap-4 hover:text-primary-500 transition cursor-pointer">
                    <span class="text-sm sm:text-base">Apakah ada biaya tambahan atau perantara saat melakukan transaksi?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
                         class="w-5 h-5 text-primary-500 transition duration-200 shrink-0" :class="{ 'rotate-180': active === 2 }">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="active === 2" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-3">
                    Tidak ada. Homiekost menerapkan prinsip harga transparan. Seluruh harga yang tertera di platform adalah harga resmi yang ditetapkan langsung oleh pemilik kost mitra tanpa markup tersembunyi.
                </div>
            </div>

            <!-- Item 3 -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <button @click="active = (active === 3 ? null : 3)" class="w-full p-5 text-left font-bold text-gray-900 flex justify-between items-center gap-4 hover:text-primary-500 transition cursor-pointer">
                    <span class="text-sm sm:text-base">Apakah saya bisa melakukan survey lokasi fisik terlebih dahulu?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
                         class="w-5 h-5 text-primary-500 transition duration-200 shrink-0" :class="{ 'rotate-180': active === 3 }">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="active === 3" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-3">
                    Bisa! Pada halaman detail kost, tersedia fitur "Jadwalkan Survey" di mana kamu bisa menentukan tanggal dan jam kunjungan untuk bertemu langsung dengan pemilik/pengelola kost.
                </div>
            </div>

            <!-- Item 4 -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <button @click="active = (active === 4 ? null : 4)" class="w-full p-5 text-left font-bold text-gray-900 flex justify-between items-center gap-4 hover:text-primary-500 transition cursor-pointer">
                    <span class="text-sm sm:text-base">Bagaimana cara mendaftarkan kost saya sebagai Pemilik (Mitra)?</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
                         class="w-5 h-5 text-primary-500 transition duration-200 shrink-0" :class="{ 'rotate-180': active === 4 }">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="active === 4" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-3">
                    Pemilik kost cukup membuat akun dengan memilih opsi pendaftaran "Mitra Pemilik Kost", melengkapi data diri, serta mengunggah detail properti, foto kamar, dan aturan sewa melalui Dashboard Mitra.
                </div>
            </div>

        </div>

    </div>
</section>