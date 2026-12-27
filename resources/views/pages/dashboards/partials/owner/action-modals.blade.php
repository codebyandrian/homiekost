<!-- 1. Modal Konfirmasi Approve / Reject Booking -->
<div x-show="confirmModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="confirmModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 text-center space-y-5">
        <div class="mx-auto w-14 h-14 rounded-2xl flex items-center justify-center"
             :class="modalType === 'approve' ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <div>
            <h3 class="text-xl font-extrabold text-gray-900" x-text="modalType === 'approve' ? 'Konfirmasi Persetujuan' : 'Konfirmasi Penolakan'"></h3>
            <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                Apakah kamu yakin ingin <span class="font-bold" :class="modalType === 'approve' ? 'text-emerald-600' : 'text-red-600'" x-text="modalType === 'approve' ? 'menyetujui' : 'menolak'"></span> pengajuan sewa dari <strong x-text="tenantName" class="text-gray-900"></strong> (<strong x-text="bookingCode" class="text-primary-600 font-mono"></strong>)?
            </p>
        </div>

        <form :action="actionUrl" method="POST" class="grid grid-cols-2 gap-3 pt-2">
            @csrf
            <button type="button" @click="confirmModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
            <button type="submit"
                    :class="modalType === 'approve' ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'"
                    class="py-3 px-4 font-bold text-xs rounded-xl transition cursor-pointer"
                    x-text="modalType === 'approve' ? 'Ya, Setujui' : 'Ya, Tolak'">
            </button>
        </form>
    </div>
</div>

<!-- 2. Modal Tanggapi & Update Status Komplain -->
<div x-show="complaintModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="complaintModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 space-y-5">
        <div>
            <span class="text-[11px] font-mono font-bold text-primary-600 bg-orange-50 px-2.5 py-1 rounded-lg" x-text="complaintCode"></span>
            <h3 class="text-xl font-extrabold text-gray-900 mt-2" x-text="complaintTitle"></h3>
            <p class="text-xs text-gray-500 mt-1">Perbarui status penanganan dan tulis catatan untuk penyewa.</p>
        </div>

        <form :action="complaintActionUrl" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Status Penanganan</label>
                <select name="status" x-model="complaintStatus" required class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                    <option value="open">Menunggu Respon</option>
                    <option value="in_progress">Sedang Diproses / Teknisi Menuju Lokasi</option>
                    <option value="resolved">Selesai Diperbaiki</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggapan Pemilik Kost</label>
                <textarea name="owner_response" x-model="complaintResponse" rows="4" required placeholder="Contoh: Teknisi AC akan datang besok pukul 10.00 WIB untuk pembersihan filter..."
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="complaintModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">Simpan Tanggapan</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal Buat Pengumuman / Broadcast Baru -->
<div x-show="announcementModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-cloak>
    <div @click.away="announcementModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-gray-100 space-y-5">
        <div>
            <h3 class="text-xl font-extrabold text-gray-900">Terbitkan Broadcast & Pengumuman</h3>
            <p class="text-xs text-gray-500 mt-1">Pesan akan tampil langsung pada papan informasi penghuni aktif.</p>
        </div>

        <form action="/owner/announcements" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Properti Kost</label>
                <select name="kost_id" required class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                    @foreach($kosts ?? [] as $k)
                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Broadcast</label>
                <select name="type" required class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                    <option value="promo">Promo & Penawaran Spesial</option>
                    <option value="info">Info Umum Penghuni</option>
                    <option value="maintenance">Jadwal Pemeliharaan / Perbaikan</option>
                    <option value="urgent">Pemberitahuan Penting</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Broadcast / Pengumuman</label>
                <input type="text" name="title" required placeholder="Contoh: Promo Diskon Perpanjangan Sewa 10%"
                    class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan</label>
                <textarea name="content" rows="3" required placeholder="Tuliskan detail promo atau pengumuman untuk penghuni..."
                    class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="announcementModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">Terbitkan</button>
            </div>
        </form>
    </div>
</div>