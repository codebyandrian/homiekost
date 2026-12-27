<nav x-data="{ open: false, profileOpen: false }" class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <!-- Logo Homiekost -->
            <a href="/" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.png') }}"
                    alt="Homiekost Logo"
                    class="w-10 h-10 rounded-xl object-contain transition duration-300 group-hover:scale-105 shrink-0">
                <span class="text-2xl font-bold tracking-tight text-gray-900">
                    Homie<span class="text-primary-500">kost</span>
                </span>
            </a>

            <!-- Desktop Menu Links -->
            <div class="hidden md:flex items-center space-x-7 text-sm font-medium">
                <a href="/#cari" class="text-gray-600 hover:text-primary-500 transition">Cari Kost</a>
                <a href="/#alur" class="text-gray-600 hover:text-primary-500 transition">Alur Sewa</a>
                <a href="/#fitur" class="text-gray-600 hover:text-primary-500 transition">Keunggulan</a>
                <a href="/#faq" class="text-gray-600 hover:text-primary-500 transition">FAQ</a>
                <a href="/#mitra" class="text-gray-600 hover:text-primary-500 transition">Sewa Properti (Mitra)</a>
            </div>

            <!-- Desktop Auth / Profile Area -->
            <div class="hidden md:flex items-center space-x-3">
                @auth
                    <!-- Profile Dropdown for Logged-In Users -->
                    <div class="relative" @click.away="profileOpen = false">
                        <button @click="profileOpen = !profileOpen" class="flex items-center gap-2.5 px-3 py-2 rounded-2xl bg-gray-50 border border-gray-200/80 hover:bg-white transition cursor-pointer">
                            <div class="w-8 h-8 rounded-xl bg-primary-500 text-white flex items-center justify-center font-extrabold text-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-xs font-bold text-gray-800">{{ auth()->user()->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-gray-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div x-show="profileOpen" x-transition class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 text-xs font-medium" x-cloak>
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-gray-400 font-normal">Login sebagai</p>
                                <p class="font-bold text-gray-900 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            @if(auth()->user()->role === 'admin')
                                <a href="/admin/dashboard" class="block px-4 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-primary-500 transition">Panel Admin</a>
                            @elseif(auth()->user()->role === 'owner')
                                <a href="/owner/dashboard" class="block px-4 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-primary-500 transition">Dashboard Mitra</a>
                            @else
                                <a href="/tenant/dashboard" class="block px-4 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-primary-500 transition">Riwayat Sewa Saya</a>
                            @endif

                            <!-- Link Pengaturan Profil Ditambahkan di Sini -->
                            <a href="/profile" class="block px-4 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-primary-500 transition">
                                Pengaturan Profil
                            </a>

                            <form action="/logout" method="POST" class="border-t border-gray-100 mt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-red-600 hover:bg-red-50 font-bold transition cursor-pointer">
                                    Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest Buttons -->
                    <a href="/login" class="px-5 py-2.5 text-sm font-semibold text-gray-700 hover:text-primary-500 transition">Masuk</a>
                    <a href="/register" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary-500 hover:bg-primary-600 rounded-xl shadow-md shadow-orange-100 transition duration-200">Daftar</a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-600 hover:text-gray-900 focus:outline-none p-2">
                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>