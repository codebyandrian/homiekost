<div class="lg:col-span-4 sticky top-24 space-y-4">
    
    <!-- Widget Utama Pemesanan -->
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xl space-y-5"
         x-data="{
            basePrice: {{ (int) ($mainRoom ? $mainRoom->price_per_month : 0) }},
            platformFee: 5000,
            todayStr: '{{ date('Y-m-d') }}',
            startDate: '{{ old('start_date', date('Y-m-d')) }}',
            duration: {{ (int) old('duration_months', 1) }},
            paymentScheme: '{{ old('payment_scheme', 'full') }}',
            paymentMethod: '{{ old('payment_method', 'midtrans') }}',

            get daysUntilCheckIn() {
                if (!this.startDate) return 0;
                const today = new Date(this.todayStr + 'T00:00:00');
                const target = new Date(this.startDate + 'T00:00:00');
                return Math.round((target - today) / (1000 * 60 * 60 * 24));
            },

            get canUseDp() {
                return this.daysUntilCheckIn >= 3;
            },

            get dpAmount() {
                return Math.round(this.basePrice * 0.10);
            },

            get remainingAmount() {
                return this.basePrice - this.dpAmount;
            },

            get subtotal() {
                if (this.paymentScheme === 'dp' && this.canUseDp) {
                    return this.dpAmount;
                }
                if (this.duration > 1 && this.paymentScheme === 'monthly') {
                    return this.basePrice;
                }
                return this.basePrice * this.duration;
            },

            get activeFee() {
                return this.paymentMethod === 'midtrans' ? this.platformFee : 0;
            },

            get totalPrice() {
                return this.subtotal + this.activeFee;
            },

            syncScheme() {
                if (this.paymentScheme === 'dp' && !this.canUseDp) {
                    this.paymentScheme = 'full';
                }
                if (this.paymentScheme === 'monthly' && this.duration === 1) {
                    this.paymentScheme = 'full';
                }
            },

            formatRp(num) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
            }
         }"
         x-init="syncScheme()">
        
<!-- Price Header -->
        <div class="pb-4 border-b border-gray-100 flex items-start justify-between gap-2">
            <div>
                <span class="text-xs text-gray-400 block">Harga Sewa</span>
                <span class="text-2xl font-extrabold text-primary-500">
                    Rp{{ number_format($mainRoom ? $mainRoom->price_per_month : 0, 0, ',', '.') }}
                </span>
                <span class="text-xs text-gray-500">/ bulan</span>

                @php $electricity = $kost->rules['electricity'] ?? 'token'; @endphp
                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-medium
                    {{ $electricity === 'included' ? 'text-emerald-600' : 'text-gray-500' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                    <span>{{ $electricity === 'included' ? 'Sudah termasuk listrik' : 'Tidak termasuk listrik (Token)' }}</span>
                </div>
            </div> 

            <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-orange-100 text-primary-600 shrink-0">
                {{ $mainRoom ? "Sisa {$mainRoom->available_rooms} Kamar" : 'Penuh' }}
            </span>
        </div>

        @if(session('error'))
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-600 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-700 font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Pengajuan Sewa -->
        @if($mainRoom)
            <form id="pilih-kamar" action="/kost/{{ $mainRoom->id }}/book" method="POST" class="space-y-4 scroll-mt-24">
                @csrf

                <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100 text-xs">
                    <span class="text-gray-400 block font-medium">Tipe Kamar Selected</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $mainRoom->room_name }}</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Mulai Sewa</label>
                    <input type="date" name="start_date" required min="{{ date('Y-m-d') }}"
                        x-model="startDate" @change="syncScheme()"
                        class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Durasi Sewa</label>
                    <select name="duration_months" x-model.number="duration" @change="syncScheme()"
                        class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none transition cursor-pointer">
                        <option value="1">1 Bulan</option>
                        <option value="3">3 Bulan</option>
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan (1 Tahun)</option>
                    </select>
                </div>

                <!-- Pilihan Skema Pembayaran (Full / Monthly jika >1 bln / DP 10% jika H-3) -->
                <div class="pt-1 space-y-2">
                    <label class="block text-xs font-semibold text-gray-700">Skema Pembayaran</label>
                    <div class="grid gap-2" :class="(duration > 1 && canUseDp) ? 'grid-cols-3' : ((duration > 1 || canUseDp) ? 'grid-cols-2' : 'grid-cols-1')">
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_scheme" value="full" x-model="paymentScheme" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-200 bg-gray-50 peer-checked:bg-orange-50 peer-checked:border-primary-500 transition text-center h-full flex flex-col justify-center">
                                <span class="block text-xs font-extrabold text-gray-900">Bayar Penuh</span>
                                <span class="block text-[10px] text-gray-500 mt-0.5" x-text="duration > 1 ? 'Lunas rapel' : 'Lunas 1 bulan'"></span>
                            </div>
                        </label>

                        <label x-show="duration > 1" x-cloak class="cursor-pointer">
                            <input type="radio" name="payment_scheme" value="monthly" x-model="paymentScheme" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-200 bg-gray-50 peer-checked:bg-orange-50 peer-checked:border-primary-500 transition text-center h-full flex flex-col justify-center">
                                <span class="block text-xs font-extrabold text-gray-900">Per Bulan</span>
                                <span class="block text-[10px] text-gray-500 mt-0.5">Bulan ke-1 dulu</span>
                            </div>
                        </label>

                        <label x-show="canUseDp" x-cloak class="cursor-pointer">
                            <input type="radio" name="payment_scheme" value="dp" x-model="paymentScheme" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-gray-200 bg-gray-50 peer-checked:bg-orange-50 peer-checked:border-primary-500 transition text-center h-full flex flex-col justify-center">
                                <span class="block text-xs font-extrabold text-primary-600">DP 10%</span>
                                <span class="block text-[10px] text-gray-500 mt-0.5">Kunci kamar</span>
                            </div>
                        </label>

                    </div>

                    <!-- Catatan otomatis jika jarak check-in < 3 hari -->
                    <p x-show="!canUseDp" x-cloak class="text-[11px] text-gray-500 bg-gray-50 border border-gray-200/80 rounded-xl px-3 py-2 leading-relaxed">
                        Opsi <strong>DP 10%</strong> tersedia untuk tanggal mulai sewa minimal <strong>3 hari dari sekarang</strong>.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" x-model="paymentMethod"
                        class="w-full px-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800 focus:outline-none transition cursor-pointer">
                        <option value="midtrans">Midtrans Online (QRIS, VA, Transfer Bank)</option>
                        <option value="cash">Bayar Tunai (COD) Saat Masuk Kost</option>
                    </select>
                </div>

                <!-- Rincian Total Biaya -->
                <div class="p-4 bg-orange-50/60 rounded-2xl border border-orange-100 space-y-1.5">
                    <template x-if="paymentScheme === 'dp' && canUseDp">
                        <div class="space-y-1 pb-2 mb-1.5 border-b border-orange-200/70">
                            <div class="flex items-center justify-between text-[11px] text-gray-600">
                                <span>DP 10% (Kunci Kamar)</span>
                                <span class="font-bold text-gray-900" x-text="formatRp(dpAmount)"></span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-gray-500">
                                <span>Sisa 90% (Bayar saat check-in)</span>
                                <span class="font-semibold" x-text="formatRp(remainingAmount)"></span>
                            </div>
                        </div>
                    </template>

                    <div x-show="paymentMethod === 'midtrans'" class="flex items-center justify-between text-[11px] text-gray-500">
                        <span>Biaya Penanganan Platform</span>
                        <span class="font-semibold">Rp5.000</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-700" x-text="(paymentScheme === 'dp' && canUseDp) ? 'Total Bayar Sekarang' : 'Total Biaya Sewa'"></span>
                        <span class="text-base font-extrabold text-primary-600" x-text="formatRp(totalPrice)"></span>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->role === 'tenant')
                        <button type="submit" class="w-full py-3.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-orange-500/20 transition cursor-pointer flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Ajukan Sewa Sekarang</span>
                        </button>
                    @else
                        <div class="p-3 bg-gray-100 rounded-xl text-center text-xs text-gray-500 font-medium">
                            Masuk sebagai akun <strong>Pencari Kost</strong> untuk mengajukan sewa.
                        </div>
                    @endif
                @else
                    <a href="/login" class="w-full py-3.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-orange-500/20 transition cursor-pointer text-center block">
                        Masuk untuk Ajukan Sewa
                    </a>
                @endauth
            </form>
        @endif

    </div>

    <!-- Widget Chat WhatsApp Direct & Form Jadwal Survei Gratis -->
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-md space-y-4">
        @php
            $waNumber = preg_replace('/^0/', '62', $kost->owner->phone ?? '6285123456789');
            $waMessage = rawurlencode("Halo Kak {$kost->owner->name}, saya tertarik dengan '{$kost->name}'. Apakah kamar masih tersedia?");
        @endphp
        
        <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" 
           class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>Chat Pemilik via WhatsApp</span>
        </a>

        <div id="jadwal-survei" class="border-t border-gray-100 pt-4 scroll-mt-24">
            <h4 class="font-bold text-gray-900 text-xs mb-1">Jadwalkan Survei Gratis (Rp0)</h4>
            <p class="text-[11px] text-gray-400 mb-3">Lihat kondisi kamar secara langsung tanpa dipungut biaya sepeser pun.</p>
            
            <form action="{{ route('kost.survey.store', $kost->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-gray-600 mb-1">Rencana Tanggal Survei</label>
                    <input type="date" name="survey_date" min="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-gray-600 mb-1">Rencana Jam Datang</label>
                    <input type="time" name="survey_time" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800">
                </div>
                <button type="submit" class="w-full py-2.5 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer">
                    Kirim Pengajuan Survei
                </button>
            </form>
        </div>
    </div>

</div>

</div> <!-- ← penutup <div class="lg:col-span-4 sticky top-24 space-y-4"> -->

 <!-- //////////////////////////////////////////////////////////////////////-->
<!-- Docked Bottom Action Bar Khusus Mobile (Detail Kost) -->
<div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-gray-200 px-4 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[0_-4px_16px_rgba(0,0,0,0.06)]">
    <div class="flex items-center justify-between gap-3">

        <!-- Kiri: Harga Bersih (Tanpa Kepotong) -->
        <div class="shrink-0">
            <span class="block text-[10px] font-medium text-gray-500 leading-none mb-1">Mulai dari</span>
            <p class="text-[15px] font-extrabold text-gray-900 leading-none whitespace-nowrap">
                Rp{{ number_format($mainRoom ? $mainRoom->price_per_month : 0, 0, ',', '.') }}<span class="text-[11px] font-medium text-gray-400">/bln</span>
            </p>
        </div>

        <!-- Kanan: 2 Tombol Ringkas & Proporsional -->
        <div class="flex items-center gap-2">
            <a href="#jadwal-survei"
               class="h-10 px-3.5 bg-white hover:bg-gray-50 active:scale-95 text-gray-800 border border-gray-300 font-bold text-xs rounded-xl transition inline-flex items-center justify-center whitespace-nowrap">
                Survei
            </a>

            <a href="#pilih-kamar"
               class="h-10 px-5 bg-primary-500 hover:bg-primary-600 active:scale-95 text-white font-bold text-xs rounded-xl transition inline-flex items-center justify-center whitespace-nowrap">
                Ajukan Sewa
            </a>
        </div>

    </div>
</div>