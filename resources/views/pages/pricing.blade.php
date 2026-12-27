@extends('layouts.app')

@section('title', 'Paket Kemitraan Pemilik Kost - Homiekost')

@section('content')
<!-- Script Midtrans Snap JS -->
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="pricingHandler()">
    
    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs sm:text-sm text-emerald-700 font-bold flex items-center gap-2 max-w-2xl mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs sm:text-sm text-red-600 font-bold flex items-center gap-2 max-w-2xl mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-600 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @php
        $currentPkg = auth()->check() ? auth()->user()->getActivePackage() : null;
    @endphp

    <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="text-xs font-bold text-primary-600 uppercase bg-orange-100 px-3 py-1 rounded-full">Skema Kemitraan</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-3 tracking-tight">Pilih Paket Layanan Homiekost</h1>
        <p class="text-sm text-gray-500 mt-2">Kembangkan bisnis hunian kost kamu dengan jangkauan penyewa lebih luas dan fitur pengelolaan otomatis.</p>
        
        @auth
            <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 bg-orange-50 border border-orange-200 rounded-xl text-xs font-bold text-primary-700">
                <span>Status Paket Aktif Saat Ini: <strong class="uppercase text-primary-600">{{ $currentPkg }}</strong></span>
                @if(auth()->user()->package_expires_at)
                    <span class="text-gray-400">•</span>
                    <span class="text-gray-600 font-semibold">Berlaku hingga {{ \Carbon\Carbon::parse(auth()->user()->package_expires_at)->format('d M Y') }}</span>
                @endif
            </div>
        @endauth
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
        <!-- Starter Plan -->
        <div class="bg-white rounded-3xl p-8 border {{ $currentPkg === 'starter' ? 'border-emerald-300' : 'border-gray-100' }} shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-lg">Uji Coba Gratis</span>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-4">Starter</h3>
                <p class="text-xs text-gray-500 mt-1">Cocok untuk pemilik kost baru yang mau coba platform.</p>
                <div class="my-6">
                    <span class="text-4xl font-extrabold text-gray-900">Rp0</span>
                    <span class="text-xs text-gray-400">/ bulan (Gratis 1 Bulan)</span>
                </div>
                <ul class="space-y-3 text-xs text-gray-600 font-medium border-t border-gray-100 pt-6">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> 1 Properti Kost (Max 3 Kamar)
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Tampil di Pencarian Standar
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Fitur Survei & Chat WhatsApp Direct
                    </li>
                </ul>
            </div>

            @auth
                @if($currentPkg === 'starter')
                    <button type="button" disabled class="mt-8 w-full py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs rounded-xl cursor-default">
                        Paket Aktif Saat Ini
                    </button>
                @else
                    <form action="/pricing/subscribe" method="POST" class="mt-8">
                        @csrf
                        <input type="hidden" name="package_type" value="starter">
                        <button type="submit" class="w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition cursor-pointer">
                            Aktifkan Starter Gratis
                        </button>
                    </form>
                @endif
            @else
                <a href="/login" class="mt-8 block text-center py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition">
                    Mulai Gratis (Login)
                </a>
            @endauth
        </div>

        <!-- Pro Plan (Best Seller) -->
        <div class="bg-white rounded-3xl p-8 border-2 border-primary-500 shadow-xl flex flex-col justify-between relative">
            <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-primary-500 text-white font-bold text-2xs uppercase px-4 py-1 rounded-full">
                Paling Populer
            </span>
            <div>
                <span class="text-xs font-bold text-primary-600 bg-orange-100 px-3 py-1 rounded-lg">Best Seller</span>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-4">Pro</h3>
                <p class="text-xs text-gray-500 mt-1">Untuk pemilik kost menengah yang butuh efisiensi.</p>
                <div class="my-6">
                    <span class="text-4xl font-extrabold text-primary-500">Rp99.000</span>
                    <span class="text-xs text-gray-400">/ bulan</span>
                </div>
                <ul class="space-y-3 text-xs text-gray-600 font-medium border-t border-gray-100 pt-6">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Maksimal 5 Properti Kost (Kamar Tanpa Batas)
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Prioritas Urutan Pencarian
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Badge Terverifikasi
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Pengingat Tagihan Otomatis WA
                    </li>
                </ul>
            </div>

            @auth
                @if($currentPkg === 'pro')
                    <button type="button" disabled class="mt-8 w-full py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs rounded-xl cursor-default">
                        Paket Pro Aktif
                    </button>
                @else
                    <button type="button" @click="payPackage('pro')" class="mt-8 w-full py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Beli Paket Pro
                    </button>
                @endif
            @else
                <a href="/login" class="mt-8 block text-center py-3 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition">
                    Beli Paket Pro (Login)
                </a>
            @endauth
        </div>

        <!-- Enterprise Ads Plan -->
        <div class="bg-white rounded-3xl p-8 border {{ $currentPkg === 'enterprise' ? 'border-emerald-300' : 'border-gray-100' }} shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold text-purple-600 bg-purple-100 px-3 py-1 rounded-lg">Bisnis Skala Besar</span>
                <h3 class="text-2xl font-extrabold text-gray-900 mt-4">Enterprise Ads</h3>
                <p class="text-xs text-gray-500 mt-1">Didesain untuk juragan kost & pengelola profesional.</p>
                <div class="my-6">
                    <span class="text-4xl font-extrabold text-gray-900">Rp249.000</span>
                    <span class="text-xs text-gray-400">/ bulan</span>
                </div>
                <ul class="space-y-3 text-xs text-gray-600 font-medium border-t border-gray-100 pt-6">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Tanpa Batas Jumlah Properti & Kamar
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Banner Rekomendasi Utama
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Fitur Broadcast Promo Penyewa
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> Laporan Keuangan & Laba Rugi
                    </li>
                </ul>
            </div>

            @auth
                @if($currentPkg === 'enterprise')
                    <button type="button" disabled class="mt-8 w-full py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs rounded-xl cursor-default">
                        Paket Enterprise Aktif
                    </button>
                @else
                    <button type="button" @click="payPackage('enterprise')" class="mt-8 w-full py-3 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Beli Enterprise Ads
                    </button>
                @endif
            @else
                <a href="/login" class="mt-8 block text-center py-3 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition">
                    Beli Enterprise Ads (Login)
                </a>
            @endauth
        </div>
    </div>
</div>

<script>
function pricingHandler() {
    return {
        payPackage(packageType) {
            fetch('/pricing/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ package_type: packageType })
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success' && data.snap_token) {
                    snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            fetch('/pricing/subscriptions/' + data.subscription_id + '/mark-as-paid', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            }).then(() => location.reload());
                        },
                        onPending: function(result) { location.reload(); },
                        onError: function(result) { alert('Pembayaran paket gagal!'); },
                        onClose: function() { location.reload(); }
                    });
                } else {
                    alert('Gagal membuat transaksi paket!');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            });
        }
    }
}
</script>
@endsection