<div x-data="{
    detailModal: false,
    selectedKost: null,
    openDetail(data) {
        this.selectedKost = data;
        this.detailModal = true;
    }
}" @keydown.escape.window="detailModal = false" class="space-y-6">

    <!-- Antrean Verifikasi -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">Antrean Verifikasi Properti</h3>
                <p class="text-xs text-gray-500">Properti baru dari Mitra yang menunggu persetujuan tayang.</p>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-xl text-xs font-bold">{{ $pendingCount }} Menunggu</span>
        </div>

        @if($pendingKosts->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6">Nama Properti</th>
                            <th class="py-4 px-6">Pemilik</th>
                            <th class="py-4 px-6">Tipe & Lokasi</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pendingKosts as $kost)
                            @php
                                $firstRoom = $kost->rooms->first();
                                $ownerTier = $kost->owner ? $kost->owner->getActivePackage() : 'starter';
                                $detailPayload = [
                                    'id' => $kost->id,
                                    'name' => $kost->name,
                                    'type' => strtoupper($kost->type),
                                    'city' => $kost->city,
                                    'address' => $kost->address,
                                    'nearby_campus' => $kost->nearby_campus ?? '-',
                                    'description' => $kost->description ?? 'Tidak ada deskripsi.',
                                    'is_verified' => (bool) $kost->is_verified,
                                    'owner_name' => $kost->owner->name ?? '-',
                                    'owner_email' => $kost->owner->email ?? '-',
                                    'owner_phone' => $kost->owner->phone ?? '-',
                                    'owner_tier' => strtoupper($ownerTier),
                                    'room_name' => $firstRoom->room_name ?? '-',
                                    'price' => $firstRoom ? 'Rp' . number_format($firstRoom->price_per_month, 0, ',', '.') : '-',
                                    'total_rooms' => $firstRoom->total_rooms ?? 0,
                                    'facilities' => ($firstRoom && is_array($firstRoom->facilities)) ? $firstRoom->facilities : [],
                                    'images' => ($firstRoom && is_array($firstRoom->images)) ? array_values(array_filter($firstRoom->images)) : [],
                                    'verify_url' => "/admin/kosts/{$kost->id}/verify",
                                    'reject_url' => "/admin/kosts/{$kost->id}/reject",
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-4 px-6 font-bold text-gray-900">{{ $kost->name }}</td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-800 block">{{ $kost->owner->name ?? '-' }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $kost->owner->email ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-gray-100 text-gray-700 mr-1">{{ $kost->type }}</span>
                                    <span>{{ $kost->city }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                            @click="openDetail({{ Js::from($detailPayload) }})"
                                            class="px-3.5 py-2 bg-blue-50 hover:bg-blue-500 text-blue-600 hover:text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Detail
                                        </button>
                                        <button type="button"
                                            @click="openModal('verify', '/admin/kosts/{{ $kost->id }}/verify', '{{ addslashes($kost->name) }}', '{{ addslashes($kost->owner->name ?? '-') }}')"
                                            class="px-3.5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                            Setujui
                                        </button>
                                        <button type="button"
                                            @click="openModal('reject', '/admin/kosts/{{ $kost->id }}/reject', '{{ addslashes($kost->name) }}', '{{ addslashes($kost->owner->name ?? '-') }}')"
                                            class="px-3.5 py-2 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Semua properti sudah diverifikasi.</div>
        @endif
    </div>

    @if(!($onlyPending ?? false))
        <!-- Daftar Properti Aktif -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Properti Aktif & Tayang</h3>
                    <p class="text-xs text-gray-500">Seluruh properti kost yang telah lolos verifikasi.</p>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold">{{ $verifiedKosts->count() }} Tayang</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6">Nama Properti</th>
                            <th class="py-4 px-6">Pemilik</th>
                            <th class="py-4 px-6">Paket Mitra</th>
                            <th class="py-4 px-6">Kota</th>
                            <th class="py-4 px-6 text-center">Takedown</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($verifiedKosts as $kost)
                            @php $tier = $kost->owner ? $kost->owner->getActivePackage() : 'starter'; @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-4 px-6 font-bold text-gray-900">{{ $kost->name }}</td>
                                <td class="py-4 px-6">{{ $kost->owner->name ?? '-' }}</td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                        {{ $tier === 'enterprise' ? 'bg-purple-100 text-purple-700' : ($tier === 'pro' ? 'bg-orange-100 text-primary-700' : 'bg-gray-100 text-gray-600') }}">
                                        {{ $tier }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">{{ $kost->city }}</td>
                                <td class="py-4 px-6 text-center">
                                    <button type="button" @click="openModal('reject', '/admin/kosts/{{ $kost->id }}/reject', '{{ addslashes($kost->name) }}', '{{ addslashes($kost->owner->name ?? '-') }}')"
                                        class="text-[11px] font-bold text-red-500 hover:underline cursor-pointer">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Modal Detail Inspeksi Properti -->
    <template x-teleport="body">
        <div x-show="detailModal"
             x-cloak
             x-transition.opacity
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">

            <div @click.outside="detailModal = false"
                 x-show="selectedKost"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 class="w-full max-w-3xl bg-white rounded-3xl shadow-2xl overflow-hidden text-left max-h-[90vh] flex flex-col">

                <!-- Header Modal -->
                <div class="p-5 sm:p-6 border-b border-gray-100 flex items-start justify-between gap-4 shrink-0">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase bg-orange-100 text-primary-600" x-text="selectedKost?.type"></span>
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase bg-gray-100 text-gray-700" x-text="'Paket: ' + selectedKost?.owner_tier"></span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-gray-900" x-text="selectedKost?.name"></h3>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="selectedKost?.address + ', ' + selectedKost?.city"></p>
                    </div>
                    <button type="button" @click="detailModal = false"
                            class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 cursor-pointer shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body Modal -->
                <div class="p-5 sm:p-6 space-y-5 overflow-y-auto">

                    <!-- Galeri Foto -->
                    <div class="space-y-2">
                        <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Galeri Foto Properti</h4>
                        <template x-if="selectedKost?.images && selectedKost.images.length > 0">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <template x-for="(img, idx) in selectedKost.images" :key="idx">
                                    <a :href="img" target="_blank" class="block h-28 rounded-xl overflow-hidden border border-gray-200 hover:opacity-90 transition">
                                        <img :src="img" alt="Foto Properti" class="w-full h-full object-cover">
                                    </a>
                                </template>
                            </div>
                        </template>
                        <template x-if="!selectedKost?.images || selectedKost.images.length === 0">
                            <div class="p-4 rounded-xl bg-gray-50 border border-dashed border-gray-200 text-xs text-gray-400 text-center">
                                Belum ada foto yang diunggah oleh mitra.
                            </div>
                        </template>
                    </div>

                    <!-- Grid Info Kamar & Pemilik -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 space-y-1.5 text-xs">
                            <h4 class="font-bold text-gray-900 mb-2">Informasi Kamar & Tarif</h4>
                            <p><span class="text-gray-500">Tipe Kamar:</span> <strong class="text-gray-800" x-text="selectedKost?.room_name"></strong></p>
                            <p><span class="text-gray-500">Harga Sewa:</span> <strong class="text-primary-600" x-text="selectedKost?.price + ' / bulan'"></strong></p>
                            <p><span class="text-gray-500">Kapasitas:</span> <strong class="text-gray-800" x-text="selectedKost?.total_rooms + ' kamar'"></strong></p>
                            <p><span class="text-gray-500">Kampus Terdekat:</span> <strong class="text-gray-800" x-text="selectedKost?.nearby_campus"></strong></p>
                        </div>

                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 space-y-1.5 text-xs">
                            <h4 class="font-bold text-gray-900 mb-2">Informasi Mitra Pemilik</h4>
                            <p><span class="text-gray-500">Nama:</span> <strong class="text-gray-800" x-text="selectedKost?.owner_name"></strong></p>
                            <p><span class="text-gray-500">Email:</span> <strong class="text-gray-800" x-text="selectedKost?.owner_email"></strong></p>
                            <p><span class="text-gray-500">No. HP / WA:</span> <strong class="text-gray-800" x-text="selectedKost?.owner_phone"></strong></p>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div class="space-y-2">
                        <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Fasilitas</h4>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="fac in selectedKost?.facilities" :key="fac">
                                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-primary-700 border border-orange-100 text-[11px] font-bold" x-text="fac"></span>
                            </template>
                            <span x-show="!selectedKost?.facilities || selectedKost.facilities.length === 0" class="text-xs text-gray-400">Tidak ada fasilitas tercatat.</span>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Deskripsi & Peraturan</h4>
                        <p class="text-xs text-gray-600 leading-relaxed whitespace-pre-line bg-gray-50 p-4 rounded-2xl border border-gray-100" x-text="selectedKost?.description"></p>
                    </div>
                </div>

                <!-- Footer Tombol Aksi -->
                <div class="p-4 sm:p-5 border-t border-gray-100 bg-gray-50/70 flex items-center justify-end gap-2.5 shrink-0">
                    <button type="button" @click="detailModal = false"
                            class="px-4 py-2.5 bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 font-bold text-xs rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                    <button type="button"
                            @click="detailModal = false; openModal('reject', selectedKost.reject_url, selectedKost.name, selectedKost.owner_name)"
                            class="px-4 py-2.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Tolak Properti
                    </button>
                    <button type="button"
                            @click="detailModal = false; openModal('verify', selectedKost.verify_url, selectedKost.name, selectedKost.owner_name)"
                            class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Setujui & Tayangkan
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>