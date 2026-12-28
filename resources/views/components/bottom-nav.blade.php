<!-- Floating Bottom Navigation Bar (Khusus Mobile) -->
<nav class="md:hidden fixed bottom-4 inset-x-4 z-50 max-w-md mx-auto">
    <div class="bg-white/95 backdrop-blur-md border border-gray-200/80 shadow-xl shadow-gray-900/10 rounded-full px-2 py-2 flex items-center justify-around">

        <!-- 1. Cari Kost -->
        <a href="/#cari"
           class="flex flex-col items-center justify-center px-3 py-1.5 rounded-full transition {{ request()->is('/') ? 'bg-orange-50 text-primary-600' : 'text-gray-400 hover:text-gray-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <span class="text-[10px] font-bold mt-0.5">Cari</span>
        </a>

        <!-- 2. Dinamis Sesuai Role (Penyewa -> Favorit, Selainnya -> Paket) -->
        @if(auth()->check() && auth()->user()->role === 'tenant')
            <a href="/tenant/dashboard#wishlist"
               class="flex flex-col items-center justify-center px-3 py-1.5 rounded-full transition text-gray-400 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                </svg>
                <span class="text-[10px] font-bold mt-0.5">Favorit</span>
            </a>
        @else
            <a href="/pricing"
               class="flex flex-col items-center justify-center px-3 py-1.5 rounded-full transition {{ request()->is('pricing*') ? 'bg-orange-50 text-primary-600' : 'text-gray-400 hover:text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                </svg>
                <span class="text-[10px] font-bold mt-0.5">Paket</span>
            </a>
        @endif

        <!-- 3. My Kost / Dashboard -->
        @php
            $dashboardUrl = auth()->check()
                ? (auth()->user()->role === 'admin' ? '/admin/dashboard' : (auth()->user()->role === 'owner' ? '/owner/dashboard' : '/tenant/dashboard'))
                : '/login';
            $isDashboardActive = request()->is('tenant/dashboard*', 'owner/dashboard*', 'admin/dashboard*');
        @endphp
        <a href="{{ $dashboardUrl }}"
           class="flex flex-col items-center justify-center px-3 py-1.5 rounded-full transition {{ $isDashboardActive ? 'bg-orange-50 text-primary-600' : 'text-gray-400 hover:text-gray-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span class="text-[10px] font-bold mt-0.5">My Kost</span>
        </a>

        <!-- 4. Akun / Profil -->
        <a href="{{ auth()->check() ? '/profile' : '/login' }}"
           class="flex flex-col items-center justify-center px-3 py-1.5 rounded-full transition {{ request()->is('profile*', 'login*') ? 'bg-orange-50 text-primary-600' : 'text-gray-400 hover:text-gray-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            <span class="text-[10px] font-bold mt-0.5">{{ auth()->check() ? 'Akun' : 'Masuk' }}</span>
        </a>

    </div>
</nav>