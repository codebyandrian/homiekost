<!-- Modal Syarat & Ketentuan -->
<div x-show="termsModal"
     x-transition.opacity
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
    <div @click.away="termsModal = false"
         class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-gray-100 overflow-hidden flex flex-col max-h-[85vh]">

        <!-- Header Modal -->
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-gray-900">Syarat & Ketentuan Homiekost</h3>
                <p class="text-[11px] text-gray-500 mt-0.5"
                   x-text="role === 'owner' ? 'Berlaku untuk Mitra Pemilik Kost' : 'Berlaku untuk Pencari Kost / Penyewa'"></p>
            </div>
            <button type="button" @click="termsModal = false" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Isi Aturan (Bisa di-scroll) -->
        <div class="p-6 overflow-y-auto space-y-4 text-xs text-gray-600 leading-relaxed">
            <!-- Khusus Mitra Pemilik Kost -->
            <template x-if="role === 'owner'">
                <div class="space-y-3">
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">1. Keaslian Data Properti</h4>
                        <p>Mitra wajib mencantumkan informasi, harga, fasilitas, dan foto kamar kost yang asli serta sesuai kondisi lapangan. Homiekost berhak menonaktifkan listing yang menyesatkan atau tidak sesuai.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">2. Sistem Pembayaran & Dana Tertahan</h4>
                        <p>Pembayaran sewa online dari penyewa akan ditahan sementara oleh sistem Homiekost dan baru masuk ke <strong>Saldo Siap Tarik</strong> milik Mitra setelah penyewa melakukan <strong>Konfirmasi Check-in</strong>.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">3. Biaya Layanan Platform</h4>
                        <p>Setiap transaksi sewa online yang berhasil dikenakan biaya layanan platform sebesar <strong>Rp5.000</strong> yang dipotong otomatis sebelum dana masuk ke saldo Mitra.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">4. Verifikasi Rekening & Penarikan Saldo</h4>
                        <p>Mitra wajib mendaftarkan data rekening bank yang valid dan menunggu verifikasi Admin sebelum mengajukan penarikan saldo (minimal <strong>Rp10.000</strong>). Pencairan diproses manual oleh Admin Homiekost beserta bukti transfer.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">5. Paket Kemitraan</h4>
                        <p>Fitur tambahan seperti Tagihan WA, Broadcast Promo, dan Laporan Keuangan mengikuti ketentuan paket aktif (Starter, Pro, atau Enterprise Ads) yang dipilih Mitra.</p>
                    </div>
                </div>
            </template>

            <!-- Khusus Pencari Kost / Penyewa -->
            <template x-if="role === 'tenant'">
                <div class="space-y-3">
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">1. Akurasi Data & Pemesanan</h4>
                        <p>Penyewa wajib menggunakan data diri dan nomor WhatsApp yang aktif saat melakukan pendaftaran serta pengajuan sewa kamar.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">2. Keamanan Transaksi & Konfirmasi Check-in</h4>
                        <p>Dana sewa yang dibayarkan secara online ditahan sementara oleh Homiekost demi keamanan. Setelah tiba dan memastikan kondisi kamar sesuai, penyewa wajib menekan tombol <strong>Konfirmasi Check-in</strong> agar dana diteruskan ke pemilik kost.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">3. Survei & Komplain Fasilitas</h4>
                        <p>Penyewa dapat memanfaatkan fitur penjadwalan survei sebelum menyewa dan melaporkan kendala fasilitas melalui menu Komplain di dashboard selama masa sewa berlangsung.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-1">4. Kepatuhan Aturan Kost</h4>
                        <p>Penyewa wajib mematuhi tata tertib yang berlaku di masing-masing properti kost serta menjaga kebersihan dan fasilitas kamar.</p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Footer Modal -->
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/70 flex justify-end">
            <button type="button"
                    @click="termsModal = false"
                    class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Saya Mengerti
            </button>
        </div>
    </div>
</div>