<!-- 1. Modal Form Ulasan -->
<div x-show="reviewModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="reviewModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 space-y-5">
        <div>
            <h3 class="text-xl font-extrabold text-gray-900">Tulis Ulasan & Rating</h3>
            <p class="text-xs text-gray-500 mt-1">Bagikan pengalamanmu menginap di <strong x-text="kostTitle" class="text-gray-800"></strong></p>
        </div>

        <form :action="actionUrl" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Rating Bintang</label>
                <select name="rating" required class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800 cursor-pointer">
                    <option value="5">5/5 - Sangat Puas</option>
                    <option value="4">4/5 - Bagus & Nyaman</option>
                    <option value="3">3/5 - Cukup Baik</option>
                    <option value="2">2/5 - Kurang Memuaskan</option>
                    <option value="1">1/5 - Buruk</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Komentar & Ulasan Teks</label>
                <textarea name="comment" rows="4" required placeholder="Tulis ulasan jujur mengenai kebersihan, fasilitas, dan kenyamanan kamar..."
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="reviewModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal Buat Laporan Komplain Fasilitas -->
<div x-show="complaintModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="complaintModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-gray-100 space-y-5">
        <div>
            <h3 class="text-xl font-extrabold text-gray-900">Laporkan Kerusakan / Keluhan</h3>
            <p class="text-xs text-gray-500 mt-1">Tiket laporan akan langsung diteruskan ke pemilik kost untuk ditindaklanjuti.</p>
        </div>

        <form action="/tenant/complaints" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kamar Aktif</label>
                <select name="room_id" required class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                    @foreach($bookings->whereIn('status', ['approved', 'active'])->unique('room_id') as $activeB)
                        <option value="{{ $activeB->room_id }}">{{ $activeB->room->kost->name }} — {{ $activeB->room->room_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Kendala</label>
                    <select name="category" required class="w-full px-3 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800">
                        <option value="Listrik & AC">Listrik & AC</option>
                        <option value="Air & Kamar Mandi">Air & Kamar Mandi</option>
                        <option value="WiFi & Internet">WiFi & Internet</option>
                        <option value="Furnitur & Pintu">Furnitur & Pintu</option>
                        <option value="Kebersihan & Lainnya">Kebersihan & Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tingkat Urgensi</label>
                    <select name="priority" required class="w-full px-3 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800">
                        <option value="medium">Sedang (Normal)</option>
                        <option value="high">Tinggi (Mendesak)</option>
                        <option value="low">Rendah (Minor)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Keluhan</label>
                <input type="text" name="title" required placeholder="Contoh: AC kamar tidak dingin / air menetes"
                    class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Detail Kronologi / Keterangan</label>
                <textarea name="description" rows="3" required placeholder="Jelaskan kondisi kerusakan secara singkat..."
                    class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Bukti (Opsional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-primary-600">
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="complaintModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal Perpanjang Sewa Cepat (One-Click Renewal) -->
<div x-show="renewModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="renewModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 space-y-5">
        <div>
            <span class="text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg bg-orange-50 text-primary-600">Perpanjang Masa Sewa</span>
            <h3 class="text-xl font-extrabold text-gray-900 mt-2" x-text="renewKostName"></h3>
            <p class="text-xs text-gray-500 mt-1">Tanggal mulai sewa baru otomatis menyambung setelah periode aktif berakhir.</p>
        </div>

        <form :action="renewUrl" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Durasi Perpanjangan</label>
                <select name="duration_months" required class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800 cursor-pointer">
                    <option value="1">1 Bulan (+ Biaya Platform Rp5.000)</option>
                    <option value="3">3 Bulan (+ Biaya Platform Rp5.000)</option>
                    <option value="6">6 Bulan (+ Biaya Platform Rp5.000)</option>
                    <option value="12">12 Bulan (+ Biaya Platform Rp5.000)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="renewModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">Buat Tagihan Midtrans</button>
            </div>
        </form>
    </div>
</div>