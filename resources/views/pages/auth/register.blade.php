@extends('layouts.app')

@section('title', 'Daftar - Homiekost')

@section('content')
<div class="min-h-[calc(100vh-80px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50/60"
     x-data="{
        role: '{{ old('role', $defaultRole) }}',
        showPassword: false,
        showConfirmPassword: false,
        termsModal: false
     }">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100">

        <!-- Logo & Header -->
        <div class="text-center mb-7">
            <a href="/" class="inline-flex items-center justify-center mb-4 group">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Homiekost Logo"
                     class="w-12 h-12 rounded-2xl object-contain transition duration-300 group-hover:scale-105">
            </a>
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Buat Akun Homiekost</h2>
            <p class="mt-1.5 text-xs sm:text-sm text-gray-500">Pilih jenis akun dan lengkapi data dirimu</p>
        </div>

        <form class="space-y-4" action="/register" method="POST">
            @csrf

            <!-- Role Selector Tabs -->
            <div class="grid grid-cols-2 gap-1.5 p-1.5 bg-gray-100 rounded-2xl mb-2">
                <button type="button" @click="role = 'tenant'"
                        :class="role === 'tenant' ? 'bg-white text-primary-600 shadow-sm font-bold' : 'text-gray-500 font-semibold hover:text-gray-700'"
                        class="py-2.5 text-xs rounded-xl transition cursor-pointer">
                    Pencari Kost
                </button>
                <button type="button" @click="role = 'owner'"
                        :class="role === 'owner' ? 'bg-white text-primary-600 shadow-sm font-bold' : 'text-gray-500 font-semibold hover:text-gray-700'"
                        class="py-2.5 text-xs rounded-xl transition cursor-pointer">
                    Mitra Pemilik Kost
                </button>
            </div>
            <input type="hidden" name="role" :value="role">

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4.5 h-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai KTP"
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-orange-100 text-sm text-gray-900 placeholder:text-gray-400 outline-none transition">
                </div>
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4.5 h-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-orange-100 text-sm text-gray-900 placeholder:text-gray-400 outline-none transition">
                </div>
                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4.5 h-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                    </span>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx"
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-orange-100 text-sm text-gray-900 placeholder:text-gray-400 outline-none transition">
                </div>
                @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password + Toggle Mata -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4.5 h-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </span>
                    <input :type="showPassword ? 'text' : 'password'" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full pl-10 pr-11 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-orange-100 text-sm text-gray-900 placeholder:text-gray-400 outline-none transition">
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition cursor-pointer"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Confirm Password + Toggle Mata -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4.5 h-4.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </span>
                    <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required placeholder="Ulangi kata sandi"
                        class="w-full pl-10 pr-11 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-orange-100 text-sm text-gray-900 placeholder:text-gray-400 outline-none transition">
                    <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition cursor-pointer"
                            :aria-label="showConfirmPassword ? 'Sembunyikan konfirmasi kata sandi' : 'Lihat konfirmasi kata sandi'">
                        <svg x-show="!showConfirmPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg x-show="showConfirmPassword" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Checkbox Syarat & Ketentuan -->
            <div class="flex items-start gap-2.5 pt-1">
                <input id="terms"
                       type="checkbox"
                       name="terms"
                       required
                       class="mt-0.5 w-4 h-4 rounded border-gray-300 text-primary-500 focus:ring-primary-500 cursor-pointer">
                <label for="terms" class="text-xs text-gray-600 leading-relaxed cursor-pointer">
                    Saya menyetujui
                    <button type="button"
                            @click="termsModal = true"
                            class="font-bold text-primary-500 hover:text-primary-600 hover:underline cursor-pointer">
                        Syarat & Ketentuan
                    </button>
                    <span x-text="role === 'owner' ? 'Mitra Pemilik Kost' : 'Pencari Kost'"></span>
                    Homiekost.
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow-md shadow-orange-200 transition cursor-pointer mt-2">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-7 pt-6 text-xs text-gray-500 border-t border-gray-100">
            Sudah punya akun?
            <a href="/login" class="font-bold text-primary-500 hover:text-primary-600 hover:underline transition">Masuk di sini</a>
        </div>

    </div>

    <!-- Include Modal Syarat & Ketentuan dari file terpisah -->
    @include('pages.auth.terms-modal')
</div>
@endsection