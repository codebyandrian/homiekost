<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Rekomendasi Kost Populer
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Pilihan terbanyak dengan fasilitas lengkap dan ulasan terbaik dari penghuni.
                </p>
            </div>
            <a href="/#cari"
                class="inline-flex items-center gap-1 text-sm font-bold text-primary-500 hover:text-primary-600 transition">
                <span>Lihat Semua Kost</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredKosts as $kost)
                @php
                    $mainRoom = $kost->rooms->first();
                    $price = $mainRoom ? $mainRoom->price_per_month : 0;
                    $available = $mainRoom ? "Sisa {$mainRoom->available_rooms} Kamar" : 'Penuh';
                    $image = ($mainRoom && !empty($mainRoom->images)) ? $mainRoom->images[0] : 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80';
                @endphp

                <x-kost-card :type="ucfirst($kost->type)" :title="$kost->name" :slug="$kost->slug" :location="$kost->address . ', ' . $kost->city" :price="$price" rating="4.9" :available="$available" :image="$image"
                    :tier="$kost->owner ? $kost->owner->getActivePackage() : 'starter'" />
            @endforeach
        </div>

    </div>
</section>