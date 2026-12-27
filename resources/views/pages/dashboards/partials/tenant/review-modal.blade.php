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
                <select name="rating" required class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800 focus:outline-none transition cursor-pointer">
                    <option value="5">5/5 - Sangat Puas</option>
                    <option value="4">4/5 - Bagus & Nyaman</option>
                    <option value="3">3/5 - Cukup Baik</option>
                    <option value="2">2/5 - Kurang Memuaskan</option>
                    <option value="1">1/5 - Buruk</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Komentar & Ulasan Teks</label>
                <textarea name="comment" rows="4" required placeholder="Tulis ulasan jujur kamu mengenai kebersihan, fasilitas, dan kenyamanan kamar..."
                    class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none transition"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="reviewModal = false" class="py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="py-3 px-4 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow-lg shadow-orange-500/20 transition cursor-pointer">
                    Kirim Ulasan
                </button>
            </div>
        </form>
    </div>
</div>