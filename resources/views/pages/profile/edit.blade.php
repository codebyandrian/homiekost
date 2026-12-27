@extends(auth()->user()->role === 'tenant' ? 'layouts.app' : 'layouts.dashboard')

@section('title', 'Pengaturan Profil - Homiekost')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:py-8 space-y-8">
    
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Akun</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola informasi pribadi dan keamanan kata sandi akunmu.</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider
            {{ auth()->user()->role === 'admin' ? 'bg-red-100 text-red-700' : (auth()->user()->role === 'owner' ? 'bg-orange-100 text-primary-600' : 'bg-blue-100 text-blue-700') }}">
            Role: {{ auth()->user()->role }}
        </span>
    </div>

    <!-- Section 1: Form Profil -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-6">
        <div>
            <h3 class="text-lg font-extrabold text-gray-900">Informasi Pribadi</h3>
            <p class="text-xs text-gray-500">Perbarui nama lengkap, alamat email, dan nomor WhatsApp kontakmu.</p>
        </div>

        @if(session('success_profile'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success_profile') }}</span>
            </div>
        @endif

        <form action="/profile" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08123456789"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Section 2: Form Ubah Password -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-6">
        <div>
            <h3 class="text-lg font-extrabold text-gray-900">Ubah Kata Sandi</h3>
            <p class="text-xs text-gray-500">Pastikan akunmu menggunakan kata sandi yang kuat dan aman.</p>
        </div>

        @if(session('success_password'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success_password') }}</span>
            </div>
        @endif

        <form action="/profile/password" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required placeholder="••••••••"
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl shadow-md transition cursor-pointer">
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection