<div id="wishlist" class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-8 scroll-mt-24">

    <!-- KIRI (7 Kolom): Wishlist / Kost Tersimpan -->
    <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="flex items-center justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-extrabold text-gray-900">Kost Tersimpan (Wishlist)</h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar properti pilihan yang kamu simpan untuk dibandingkan.</p>
            </div>
            <span class="px-3 py-1 rounded-xl bg-orange-50 text-primary-600 text-xs font-bold">
                {{ isset($wishlists) ? $wishlists->count() : 0 }} Tersimpan
            </span>
        </div>

        @if(isset($wishlists) && $wishlists->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($wishlists as $wish)
                    @php
                        $wKost = $wish->kost;
                        $firstRoom = $wKost->rooms->first();
                        $rawWImg = $wRoom->categorized_images['cover'] ?? ($wRoom->images[0] ?? null);
if (is_array($rawWImg)) {
    $first = reset($rawWImg);
    $wImg = is_string($first) ? $first : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
} else {
    $wImg = $rawWImg ?: 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
}
                        $minPrice = $wKost->rooms->min('price_per_month') ?? 0;
                    @endphp

                    <div class="rounded-2xl border border-gray-100 bg-gray-50/70 overflow-hidden flex flex-col justify-between group hover:border-orange-200 transition">
                        <div>
                            <div class="relative h-32 bg-gray-200 overflow-hidden">
                                <img src="{{ $wImg }}" alt="{{ $wKost->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase text-white
                                    {{ strtolower($wKost->type) === 'putra' ? 'bg-blue-500' : (strtolower($wKost->type) === 'putri' ? 'bg-pink-500' : 'bg-purple-500') }}">
                                    {{ ucfirst($wKost->type) }}
                                </span>

                                <form action="/tenant/wishlists/{{ $wKost->id }}/toggle" method="POST" class="absolute top-2.5 right-2.5">
                                    @csrf
                                    <button type="submit" title="Hapus dari Wishlist"
                                        class="w-7 h-7 rounded-lg bg-white/90 hover:bg-white text-red-500 flex items-center justify-center shadow-xs transition cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-4 h-4">
                                            <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <div class="p-4 space-y-1">
                                <h4 class="font-extrabold text-gray-900 text-sm line-clamp-1">{{ $wKost->name }}</h4>
                                <p class="text-[11px] text-gray-500 line-clamp-1">{{ $wKost->address }}, {{ $wKost->city }}</p>
                                <p class="text-xs font-extrabold text-primary-500 pt-1">
                                    Rp{{ number_format($minPrice, 0, ',', '.') }} <span class="text-[11px] font-normal text-gray-400">/ bulan</span>
                                </p>
                            </div>
                        </div>

                        <div class="px-4 pb-4">
                            <a href="/kost/{{ $wKost->slug ?? $wKost->id }}"
                               class="block w-full py-2 text-center bg-white hover:bg-primary-500 text-gray-800 hover:text-white border border-gray-200 hover:border-primary-500 font-bold text-xs rounded-xl transition">
                                Lihat Kamar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada kost yang disimpan</p>
                <p class="text-xs text-gray-400 mt-1">Klik tombol "Simpan" pada halaman detail kost untuk menambahkannya ke daftar ini.</p>
            </div>
        @endif
    </div>

    <!-- KANAN (5 Kolom): Papan Pengumuman Kost (Kost Bulletin) -->
    <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="pb-4 border-b border-gray-100">
            <h3 class="text-lg font-extrabold text-gray-900">Papan Pengumuman Kost</h3>
            <p class="text-xs text-gray-500 mt-0.5">Informasi dan pemberitahuan resmi dari pemilik kost tempatmu tinggal.</p>
        </div>

        @if(isset($announcements) && $announcements->count() > 0)
            <div class="space-y-3">
                @foreach($announcements as $ann)
                    <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/90 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-lg
                                {{ $ann->type === 'urgent' ? 'bg-red-100 text-red-600' : ($ann->type === 'maintenance' ? 'bg-amber-100 text-amber-700' : 'bg-orange-100 text-primary-600') }}">
                                {{ $ann->type === 'urgent' ? 'Penting' : ($ann->type === 'maintenance' ? 'Pemeliharaan' : 'Info Penghuni') }}
                            </span>
                            <span class="text-[11px] text-gray-400">{{ $ann->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xs sm:text-sm">{{ $ann->title }}</h4>
                        <p class="text-xs text-gray-600 leading-relaxed">{{ $ann->content }}</p>
                        <p class="text-[11px] font-semibold text-gray-400 pt-1">{{ $ann->kost->name }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada pengumuman terbaru</p>
                <p class="text-xs text-gray-400 mt-1">Pemberitahuan pemeliharaan atau info kost dari pemilik akan muncul di sini.</p>
            </div>
        @endif
    </div>

</div>