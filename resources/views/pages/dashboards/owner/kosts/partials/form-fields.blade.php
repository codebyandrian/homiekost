@php
    $isEdit = isset($kost);
    $room = $mainRoom ?? null;
    $existingFacilities = $room && is_array($room->facilities) ? implode(', ', $room->facilities) : 'WiFi 100Mbps, AC, Kamar Mandi Dalam, Kasur Springbed';
    $existingCat = ($room && is_array($room->categorized_images)) ? $room->categorized_images : [];
    $existingImages = ($room && is_array($room->images)) ? $room->images : [];

    $normalizeArr = function ($val, $fallback = null) {
        if (is_array($val)) return array_values(array_filter($val));
        if (!empty($val)) return [$val];
        return $fallback ? [$fallback] : [];
    };

    $existingVideos = $normalizeArr($existingCat['video_tour'] ?? null);
@endphp

<div x-data="{
    facilitiesText: '{{ old('facilities', $existingFacilities) }}',
    nearbyCampusText: '{{ old('nearby_campus', $kost->nearby_campus ?? '') }}',
    quickCampuses: ['UDINUS', 'UNDIP', 'UNNES', 'UGM', 'UI', 'ITB', 'UNAIR'],
    toggleCampus(item) {
        let list = this.nearbyCampusText.split(',').map(s => s.trim()).filter(Boolean);
        if (list.includes(item)) {
            list = list.filter(s => s !== item);
        } else {
            list.push(item);
        }
        this.nearbyCampusText = list.join(', ');
    },
    hasCampus(item) {
        return this.nearbyCampusText.split(',').map(s => s.trim()).includes(item);
    },
    quickFacilities: ['WiFi 100Mbps', 'AC', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian', 'Meja Belajar', 'Water Heater', 'Parkir Motor', 'Dapur Bersama', 'CCTV 24 Jam'],
    toggleFacility(item) {
        let list = this.facilitiesText.split(',').map(s => s.trim()).filter(Boolean);
        if (list.includes(item)) {
            list = list.filter(s => s !== item);
        } else {
            list.push(item);
        }
        this.facilitiesText = list.join(', ');
    },
    hasFacility(item) {
        return this.facilitiesText.split(',').map(s => s.trim()).includes(item);
    },
    previews: {
        cover: {{ Js::from($normalizeArr($existingCat['cover'] ?? null, $existingImages[0] ?? null)) }},
        room: {{ Js::from($normalizeArr($existingCat['room'] ?? null, $existingImages[1] ?? null)) }},
        bathroom: {{ Js::from($normalizeArr($existingCat['bathroom'] ?? null, $existingImages[2] ?? null)) }},
        facility: {{ Js::from($normalizeArr($existingCat['facility'] ?? null, $existingImages[3] ?? null)) }},
    },
    activePreview: {
        cover: 0,
        room: 0,
        bathroom: 0,
        facility: 0,
    },
    fileBuffers: {
        cover: new DataTransfer(),
        room: new DataTransfer(),
        bathroom: new DataTransfer(),
        facility: new DataTransfer(),
    },
    addFiles(event, slot) {
        const input = event.target;
        const newFiles = Array.from(input.files || []);
        if (newFiles.length === 0) return;

        newFiles.forEach(file => {
            this.fileBuffers[slot].items.add(file);
            this.previews[slot].push(URL.createObjectURL(file));
        });

        this.$refs['input_' + slot].files = this.fileBuffers[slot].files;
        this.activePreview[slot] = this.previews[slot].length - 1;
        input.value = '';
    },
    removedMedia: [],
    removePreview(slot, index) {
        const url = this.previews[slot][index];
        this.previews[slot].splice(index, 1);

        if (url && url.startsWith('blob:')) {
            const dt = new DataTransfer();
            const existingFiles = Array.from(this.fileBuffers[slot].files);
            const blobBefore = this.previews[slot].slice(0, index).filter(u => u.startsWith('blob:')).length;
            existingFiles.forEach((f, i) => {
                if (i !== blobBefore) dt.items.add(f);
            });
            this.fileBuffers[slot] = dt;
            this.$refs['input_' + slot].files = dt.files;
        } else if (url && !this.removedMedia.includes(url)) {
            this.removedMedia.push(url);
        }

        if (this.activePreview[slot] >= this.previews[slot].length) {
            this.activePreview[slot] = Math.max(0, this.previews[slot].length - 1);
        }
    },
    videoPreviews: {{ Js::from($existingVideos) }},
    activeVideo: 0,
    videoBuffer: new DataTransfer(),
    addVideos(event) {
        const input = event.target;
        const newFiles = Array.from(input.files || []);
        if (newFiles.length === 0) return;

        newFiles.forEach(file => {
            this.videoBuffer.items.add(file);
            this.videoPreviews.push(URL.createObjectURL(file));
        });

        this.$refs.input_tour_video.files = this.videoBuffer.files;
        this.activeVideo = this.videoPreviews.length - 1;
        input.value = '';
    },
    removeVideo(index) {
        const url = this.videoPreviews[index];
        this.videoPreviews.splice(index, 1);

        if (url && url.startsWith('blob:')) {
            const dt = new DataTransfer();
            const existingFiles = Array.from(this.videoBuffer.files);
            const blobBefore = this.videoPreviews.slice(0, index).filter(u => u.startsWith('blob:')).length;
            existingFiles.forEach((f, i) => {
                if (i !== blobBefore) dt.items.add(f);
            });
            this.videoBuffer = dt;
            this.$refs.input_tour_video.files = dt.files;
        } else if (url && !this.removedMedia.includes(url)) {
            this.removedMedia.push(url);
        }

        if (this.activeVideo >= this.videoPreviews.length) {
            this.activeVideo = Math.max(0, this.videoPreviews.length - 1);
        }
    }
    }" class="space-y-8">

    <!-- Section 1: Informasi Dasar Properti -->
    <div class="space-y-4">
        <div class="flex items-center justify-between pb-2.5 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600 bg-orange-50 px-2.5 py-0.5 rounded-md">Langkah 1</span>
                <h3 class="text-sm font-extrabold text-gray-900 mt-1">Informasi & Lokasi Properti</h3>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Properti Kost</label>
            <input type="text" name="name" value="{{ old('name', $kost->name ?? '') }}" required
                placeholder="Contoh: Homie Residence UDINUS"
                class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            @error('name') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kategori Penghuni</label>
                <select name="type" required
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                    <option value="putra" {{ old('type', $kost->type ?? '') === 'putra' ? 'selected' : '' }}>Khusus Putra</option>
                    <option value="putri" {{ old('type', $kost->type ?? '') === 'putri' ? 'selected' : '' }}>Khusus Putri</option>
                    <option value="campur" {{ old('type', $kost->type ?? '') === 'campur' ? 'selected' : '' }}>Kost Campur</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kota / Kabupaten</label>
                <input type="text" name="city" value="{{ old('city', $kost->city ?? 'Semarang') }}" required
                    placeholder="Contoh: Semarang"
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap & Patokan Lokasi</label>
            <input type="text" name="address" value="{{ old('address', $kost->address ?? '') }}" required
                placeholder="Jl. Pendrikan Kidul No. 12, 3 Menit dari Kampus UDINUS"
                class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-700">
                Kampus Terdekat <span class="text-gray-400 font-normal">(Opsional)</span>
            </label>
            <p class="text-[11px] text-gray-500">Pilih dengan mengklik nama kampus di bawah ini:</p>
            <div class="flex flex-wrap gap-1.5 pb-1">
                <template x-for="campus in quickCampuses" :key="campus">
                    <button type="button" @click="toggleCampus(campus)"
                        :class="hasCampus(campus)
                            ? 'bg-primary-500 text-white border-primary-500'
                            : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                        class="px-2.5 py-1 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                        x-text="campus">
                    </button>
                </template>
            </div>
            <div class="pt-1">
                <p class="text-[11px] font-medium text-gray-500 mb-1.5">
                    Atau ketik manual di sini jika kampus belum ada di atas <span class="text-gray-400">(pisahkan dengan koma)</span>:
                </p>
                <input type="text" name="nearby_campus" x-model="nearbyCampusText"
                    placeholder="Contoh: UDINUS, UPGRIS, UNIMUS"
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            </div>
            @error('nearby_campus') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Deskripsi & Peraturan Singkat Kost</label>
            <textarea name="description" rows="3"
                placeholder="Jelaskan kenyamanan lingkungan, akses jalan, jam malam, atau keunggulan kost milikmu..."
                class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">{{ old('description', $kost->description ?? '') }}</textarea>
        </div>
        <!-- Tata Tertib & Peraturan Kost (Terklasifikasi) -->
    <div class="space-y-5 pt-4 border-t border-gray-100">
    <div>
        <h4 class="text-sm font-extrabold text-gray-900">Tata Tertib Properti</h4>
        <p class="text-xs text-gray-500">Pilih ketentuan yang berlaku berdasarkan kategorinya agar tampil rapi di halaman kost.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Khusus (Opsional)</label>
        <textarea name="rule_note" rows="2"
            placeholder="Contoh: 1 Kamar bisa berdua dengan tambahan biaya sesuai ketentuan pemilik kost..."
            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-xs font-semibold text-gray-800 focus:border-primary-500 focus:bg-white focus:outline-none">{{ old('rule_note', $kost->rules['special_note'] ?? ($kost->rules['note'] ?? '')) }}</textarea>
    </div>

    @php
        $rawRules = is_array($kost->rules ?? null) ? $kost->rules : [];
        $savedUmum = old('rules_umum', collect($rawRules['umum'] ?? [])->pluck('text')->toArray());
        $savedTamu = old('rules_tamu', collect($rawRules['tamu'] ?? [])->pluck('text')->toArray());
        $savedPenghuni = old('rules_penghuni', collect($rawRules['penghuni'] ?? [])->pluck('text')->toArray());

        $ruleGroups = [
            'rules_umum' => [
                'title' => 'Aturan Umum',
                'saved' => $savedUmum,
                'items' => [
                    'Akses 24 jam',
                    'Ada jam malam untuk tamu (maksimal pukul 22.00 WIB)',
                    'Wajib sertakan KTP / KTM saat pengajuan sewa',
                    'Dilarang merokok di dalam kamar',
                ],
            ],
            'rules_tamu' => [
                'title' => 'Aturan Tamu',
                'saved' => $savedTamu,
                'items' => [
                    'Tamu menginap dikenakan biaya tambahan sesuai kebijakan kost',
                    'Tamu lawan jenis dilarang masuk ke dalam area kamar',
                    'Tamu wajib melapor kepada penjaga/pemilik kost',
                ],
            ],
            'rules_penghuni' => [
                'title' => 'Aturan Penghuni',
                'saved' => $savedPenghuni,
                'items' => [
                    'Maksimal 2 orang per kamar',
                    'Tidak boleh bawa anak',
                    'Dilarang membawa hewan peliharaan',
                    'Kamar hanya diperuntukkan bagi penyewa terdaftar',
                ],
            ],
        ];
    @endphp

    @foreach($ruleGroups as $inputName => $group)
        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-800">{{ $group['title'] }}</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach($group['items'] as $rule)
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 bg-gray-50/70 hover:border-primary-400 cursor-pointer text-xs font-semibold text-gray-700">
                        <input type="checkbox" name="{{ $inputName }}[]" value="{{ $rule }}"
                            {{ in_array($rule, $group['saved']) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-primary-500 focus:ring-primary-500">
                        <span>{{ $rule }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
    </div>

    <!-- Section 2: Spesifikasi Kamar & Tarif -->
    <div class="space-y-4">
        <div class="flex items-center justify-between pb-2.5 border-b border-gray-100">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600 bg-orange-50 px-2.5 py-0.5 rounded-md">Langkah 2</span>
                <h3 class="text-sm font-extrabold text-gray-900 mt-1">Spesifikasi Kamar, Harga & Fasilitas</h3>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">Tipe / Nama Kamar Utama</label>
            <input type="text" name="room_name" value="{{ old('room_name', $room->room_name ?? 'Kamar Deluxe AC & KM Dalam') }}" required
                placeholder="Contoh: Kamar Deluxe AC"
                class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Harga Sewa per Bulan (Rp)</label>
                <input type="number" name="price_per_month" min="100000" step="50000"
                    value="{{ old('price_per_month', $room->price_per_month ?? 1000000) }}" required
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">
                    Total Kapasitas Kamar
                    @if(isset($maxRoomsAllowed))
                        <span class="text-primary-600 font-bold">(Maks. {{ $maxRoomsAllowed }} kamar sesuai paket)</span>
                    @endif
                </label>
                <input type="number" name="total_rooms" min="1"
                    @if(isset($maxRoomsAllowed)) max="{{ $maxRoomsAllowed }}" @endif
                    value="{{ old('total_rooms', $room->total_rooms ?? 3) }}" required
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            </div>

            <!-- TARUH DI SINI (Ketentuan Listrik) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Ketentuan Listrik</label>
                <select name="electricity"
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                    <option value="token" {{ old('electricity', $kost->rules['electricity'] ?? 'token') === 'token' ? 'selected' : '' }}>
                        Token / Bayar Sendiri (Tidak Termasuk Sewa)
                    </option>
                    <option value="included" {{ old('electricity', $kost->rules['electricity'] ?? '') === 'included' ? 'selected' : '' }}>
                        Sudah Termasuk Listrik (Ditanggung Pemilik)
                    </option>
                </select>
            </div>
            </div>

        <!-- Fasilitas Interaktif (Klik Chip atau Ketik Manual) -->
        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-700">Fasilitas Kamar & Umum</label>
            <p class="text-[11px] text-gray-500">Klik tombol fasilitas yang tersedia di kost Anda:</p>
            <div class="flex flex-wrap gap-1.5 pb-1">
                <template x-for="item in quickFacilities" :key="item">
                    <button type="button" @click="toggleFacility(item)"
                        :class="hasFacility(item)
                            ? 'bg-primary-500 text-white border-primary-500'
                            : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100'"
                        class="px-2.5 py-1 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                        x-text="item">
                    </button>
                </template>
            </div>
            <div class="pt-1">
                <p class="text-[11px] font-medium text-gray-500 mb-1.5">
                    Tambahkan atau sesuaikan fasilitas lainnya di bawah ini <span class="text-gray-400">(pisahkan dengan koma)</span>:
                </p>
                <input type="text" name="facilities" x-model="facilitiesText"
                    placeholder="Contoh: WiFi, AC, Mesin Cuci, Kulkas"
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:border-primary-500 focus:bg-white text-xs font-semibold text-gray-800 focus:outline-none transition">
            </div>
        </div>

<!-- Section 3: Galeri Foto Multi-Angle & Video Tour -->
    <div class="space-y-5">
        <div class="pb-2.5 border-b border-gray-100">
            <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600 bg-orange-50 px-2.5 py-0.5 rounded-md">Langkah 3</span>
            <h3 class="text-sm font-extrabold text-gray-900 mt-1">Galeri Foto Properti & Video Tour</h3>
            <p class="text-xs text-gray-500 mt-0.5">
                Anda bisa memilih <strong>lebih dari 1 foto</strong> di tiap kategori untuk menampilkan berbagai sudut ruangan (POV).
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                ['slot' => 'cover', 'name' => 'image_cover[]', 'label' => '1. Foto Depan / Teras Kost (Utama)'],
                ['slot' => 'room', 'name' => 'image_room[]', 'label' => '2. Foto Area Dalam Kamar'],
                ['slot' => 'bathroom', 'name' => 'image_bathroom[]', 'label' => '3. Foto Kamar Mandi'],
                ['slot' => 'facility', 'name' => 'image_facility[]', 'label' => '4. Foto Area Bersama / Parkir']
            ] as $photo)
                <div class="p-3.5 rounded-2xl border border-gray-200 bg-gray-50/70 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <label class="block text-xs font-bold text-gray-800">{{ $photo['label'] }}</label>
                        <span class="text-[10px] font-bold text-primary-600 bg-orange-50 px-2 py-0.5 rounded-md shrink-0"
                            x-text="previews.{{ $photo['slot'] }}.length + ' foto'"></span>
                    </div>

                    <!-- 1. Kotak Preview Utama (Besar di Atas) -->
                    <div class="relative h-40 w-full rounded-xl bg-white border border-gray-200 overflow-hidden flex items-center justify-center">
                        <template x-if="previews.{{ $photo['slot'] }}.length > 0">
                            <img :src="previews.{{ $photo['slot'] }}[activePreview.{{ $photo['slot'] }}] || previews.{{ $photo['slot'] }}[0]"
                                alt="Preview Utama" class="w-full h-full object-cover">
                        </template>
                        <template x-if="previews.{{ $photo['slot'] }}.length === 0">
                            <span class="text-xs font-semibold text-gray-400">Belum ada foto</span>
                        </template>
                    </div>

                    <!-- 2. Baris Thumbnail + Kotak Tombol [+] -->
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-for="(src, idx) in previews.{{ $photo['slot'] }}" :key="idx">
                            <div class="relative group w-16 h-16 rounded-xl overflow-hidden border-2 cursor-pointer transition shrink-0"
                                :class="activePreview.{{ $photo['slot'] }} === idx ? 'border-primary-500 ring-2 ring-orange-100' : 'border-gray-200 hover:border-gray-300'"
                                @click="activePreview.{{ $photo['slot'] }} = idx">
                                <img :src="src" alt="Thumbnail" class="w-full h-full object-cover">
                                <!-- Tombol Hapus Kecil -->
                                <button type="button" @click.stop="removePreview('{{ $photo['slot'] }}', idx)"
                                    title="Hapus foto ini"
                                    class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-black/70 text-white text-[10px] leading-none flex items-center justify-center hover:bg-red-500 cursor-pointer">
                                    ×
                                </button>
                            </div>
                        </template>

                        <!-- Kotak Tombol [+] -->
                        <label class="w-16 h-16 rounded-xl border-2 border-dashed border-gray-300 bg-white hover:border-primary-500 hover:bg-orange-50/40 text-gray-400 hover:text-primary-600 flex flex-col items-center justify-center cursor-pointer transition shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span class="text-[9px] font-bold">Tambah</span>
                            <!-- Picker sementara (bisa klik berkali-kali) -->
                            <input type="file" accept="image/*" class="hidden" @change="addFiles($event, '{{ $photo['slot'] }}')">
                        </label>
                    </div>

                    <!-- Input asli yang dikirim ke Laravel saat submit -->
                    <input type="file" name="{{ $photo['name'] }}" multiple class="hidden" x-ref="input_{{ $photo['slot'] }}">
                </div>
            @endforeach
        </div>

<!-- Kolom Multi-Video Tour Kamar (Opsional) -->
<div class="p-4 rounded-2xl border border-gray-200 bg-gray-50/70 space-y-3">
    <div class="flex items-center justify-between gap-2">
        <div>
            <label class="block text-xs font-bold text-gray-800">
                5. Video Tour Kamar <span class="text-gray-400 font-normal">(Opsional, bisa lebih dari 1)</span>
            </label>
            <p class="text-[11px] text-gray-500 mt-0.5">
                Klik tombol <strong>+ Tambah</strong> untuk mengunggah beberapa video (MP4/MOV/WebM, maks. 20 MB per video).
            </p>
        </div>
        <span class="text-[10px] font-bold text-primary-600 bg-orange-50 px-2 py-0.5 rounded-md shrink-0"
            x-text="videoPreviews.length + ' video'"></span>
    </div>

    <!-- Preview Video Aktif (Besar) -->
    <template x-if="videoPreviews.length > 0">
        <div class="rounded-xl overflow-hidden bg-black border border-gray-200">
            <video :src="videoPreviews[activeVideo] || videoPreviews[0]" controls class="w-full max-h-64 object-contain"></video>
        </div>
    </template>

    <!-- Daftar Slot Video + Tombol [+ Tambah] -->
    <div class="flex flex-wrap items-center gap-2">
        <template x-for="(vSrc, vIdx) in videoPreviews" :key="vIdx">
            <div class="relative w-20 h-16 rounded-xl overflow-hidden border-2 cursor-pointer transition shrink-0 bg-gray-900 flex items-center justify-center"
                :class="activeVideo === vIdx ? 'border-primary-500 ring-2 ring-orange-100' : 'border-gray-200 hover:border-gray-300'"
                @click="activeVideo = vIdx">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white/90">
                    <path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.348c1.295.712 1.295 2.573 0 3.285L7.28 19.991c-1.25.687-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />
                </svg>
                <span class="absolute bottom-0.5 left-1 text-[9px] font-bold text-white/80" x-text="'Vid ' + (vIdx + 1)"></span>
                <button type="button" @click.stop="removeVideo(vIdx)"
                    title="Hapus video ini"
                    class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-black/70 text-white text-[10px] leading-none flex items-center justify-center hover:bg-red-500 cursor-pointer">
                    ×
                </button>
            </div>
        </template>

        <label class="w-20 h-16 rounded-xl border-2 border-dashed border-gray-300 bg-white hover:border-primary-500 hover:bg-orange-50/40 text-gray-400 hover:text-primary-600 flex flex-col items-center justify-center cursor-pointer transition shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span class="text-[9px] font-bold">Tambah</span>
            <input type="file" accept="video/mp4,video/quicktime,video/webm" class="hidden" @change="addVideos($event)">
        </label>
    </div>

    <!-- Input asli yang dikirim ke Laravel -->
    <input type="file" name="tour_video[]" multiple class="hidden" x-ref="input_tour_video">
        @error('tour_video.*') <p class="text-xs text-red-500 font-semibold">{{ $message }}</p> @enderror
    </div>
        </div>

        <template x-for="(path, idx) in removedMedia" :key="idx">
            <input type="hidden" name="removed_media[]" :value="path">
        </template>
</div>