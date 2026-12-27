<footer class="bg-white border-t border-gray-100 pt-12 pb-8 text-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-gray-100">
            
            <!-- Col 1: Brand -->
            <div class="md:col-span-1">
                <a href="/" class="flex items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo.png') }}"
                        alt="Homiekost Logo"
                        class="w-8 h-8 rounded-lg object-contain shrink-0">
                    <span class="text-xl font-bold text-gray-900">Homie<span class="text-primary-500">kost</span></span>
                </a>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Platform Technopreneurship pencarian & manajemen persewaan kost terpercaya.
                </p>
            </div>

            <!-- Col 2: Navigasi -->
            <div>
                <h4 class="font-bold text-gray-900 mb-3 text-xs uppercase tracking-wider">Layanan</h4>
                <ul class="space-y-2 text-gray-600 text-xs">
                    <li><a href="#" class="hover:text-primary-500 transition">Cari Kost Putra</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Cari Kost Putri</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Kost Sekitar Kampus</a></li>
                </ul>
            </div>

            <!-- Col 3: Mitra -->
            <div>
                <h4 class="font-bold text-gray-900 mb-3 text-xs uppercase tracking-wider">Pemilik Kost</h4>
                <ul class="space-y-2 text-gray-600 text-xs">
                    <li><a href="#" class="hover:text-primary-500 transition">Daftar Mitra Properti</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Dashboard Mitra</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Simulasi Pendapatan</a></li>
                </ul>
            </div>

            <!-- Col 4: Kontak -->
            <div>
                <h4 class="font-bold text-gray-900 mb-3 text-xs uppercase tracking-wider">Dukungan</h4>
                <ul class="space-y-2 text-gray-600 text-xs">
                    <li><a href="#" class="hover:text-primary-500 transition">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-primary-500 transition">Kebijakan Privasi</a></li>
                </ul>
            </div>

        </div>

        <!-- Copyright -->
        <div class="pt-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Homiekost Inc. All rights reserved. Proyek Technopreneurship.
        </div>

    </div>
</footer>