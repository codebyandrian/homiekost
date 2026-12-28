@php
    $activeTenantsList = ($approvedBookings ?? collect())->map(function($b) {
        $rawPhone = preg_replace('/[^0-9]/', '', $b->tenant->phone ?? '');
        $waPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : $rawPhone;
        $cleanName = trim(str_replace('(Penyewa)', '', $b->tenant->name));
        return [
            'id' => $b->id,
            'name' => $cleanName,
            'phone' => $b->tenant->phone ?? '-',
            'wa' => $waPhone,
            'kost_id' => $b->room->kost->id ?? null,
            'kost_name' => $b->room->kost->name ?? '-',
            'room_name' => $b->room->room_name ?? '-',
        ];
    })->values();

    $promoCampaigns = ($announcements ?? collect())->where('type', 'promo');
@endphp

<div id="broadcast-promo" class="space-y-6"
     x-data="{
         selectedKostId: '{{ ($kosts ?? collect())->first()->id ?? '' }}',
         promoTitle: 'Promo Perpanjangan Sewa Hemat 10%!',
         promoCode: 'HEMAT10',
         promoValidUntil: '{{ now()->addDays(14)->format('Y-m-d') }}',
         promoContent: 'Khusus penghuni aktif yang memperpanjang masa sewa minimal 3 bulan sebelum jatuh tempo, nikmati potongan langsung 10% + gratis cuci setrika 5 kg.',
         copied: false,
         tenants: {{ \Illuminate\Support\Js::from($activeTenantsList) }},
         get targetTenants() {
             if (!this.selectedKostId) return this.tenants;
             return this.tenants.filter(t => String(t.kost_id) === String(this.selectedKostId));
         },
         get formattedValidDate() {
             if (!this.promoValidUntil) return '';
             const d = new Date(this.promoValidUntil + 'T00:00:00');
             return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
         },
         applyPreset(title, code, content) {
             this.promoTitle = title;
             this.promoCode = code;
             this.promoContent = content;
         },
         buildPromoText(recipientLine = 'Halo Kak,') {
             const codeLine = this.promoCode ? '\nKode Referensi: *' + this.promoCode.toUpperCase() + '*' : '';
             const dateLine = this.formattedValidDate ? '\nBerlaku s/d: *' + this.formattedValidDate + '*' : '';
             const claimLine = this.promoCode
                 ? 'Cara klaim: Tunjukkan pesan/kode *' + this.promoCode.toUpperCase() + '* ini saat konfirmasi via WhatsApp ya Kak!'
                 : 'Balas pesan ini untuk klaim penawaran spesialnya ya Kak!';
             return recipientLine + '\n\n'
                 + '*' + this.promoTitle + '*' + codeLine + dateLine + '\n\n'
                 + this.promoContent + '\n\n'
                 + claimLine;
         },
         buildWaLink(tenant) {
             const msg = this.buildPromoText('Halo Kak ' + tenant.name + ' (' + tenant.room_name + ' - ' + tenant.kost_name + '),');
             return 'https://wa.me/' + tenant.wa + '?text=' + encodeURIComponent(msg);
         },
         copyPromoText() {
             const text = this.buildPromoText('Halo Kak,');
             navigator.clipboard.writeText(text).then(() => {
                 this.copied = true;
                 setTimeout(() => this.copied = false, 2000);
             });
         }
     }">

    <!-- BAGIAN 1: STUDIO BROADCAST PROMO -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Kiri (7 Kolom): Form Pembuat Promo -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
            <div class="pb-4 border-b border-gray-100">
                <span class="px-2.5 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[10px] font-extrabold uppercase">Eksklusif Enterprise Ads</span>
                <h3 class="text-base sm:text-lg font-extrabold text-gray-900 mt-1">Buat Kampanye Broadcast Promo</h3>
                <p class="text-xs text-gray-500">Rancang penawaran diskon perpanjangan, referral, atau promo kamar kosong dan sebarkan via WhatsApp.</p>
            </div>

            <!-- Preset Promo Siap Pakai -->
            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Preset Penawaran Cepat</span>
                <div class="flex flex-wrap gap-2">
                    <button type="button"
                        @click="applyPreset('Promo Perpanjangan Sewa Hemat 10%!', 'HEMAT10', 'Khusus penghuni aktif yang memperpanjang masa sewa minimal 3 bulan sebelum jatuh tempo, nikmati potongan langsung 10% + gratis cuci setrika 5 kg.')"
                        class="px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-primary-500 text-primary-600 hover:text-white text-[11px] font-bold transition cursor-pointer">
                        Diskon Perpanjangan 10%
                    </button>
                    <button type="button"
                        @click="applyPreset('Program Referral: Ajak Teman Cashback Rp150.000!', 'AJAKTEMAN', 'Ajak teman kuliah atau rekan kerja kamu menghuni di properti kami dan dapatkan potongan tagihan sewa bulan depan sebesar Rp150.000!')"
                        class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-[11px] font-bold transition cursor-pointer">
                        Referral Cashback Rp150rb
                    </button>
                    <button type="button"
                        @click="applyPreset('Flash Sale Kamar Kosong: Potongan Rp200rb Bulan Pertama!', 'FLASH200', 'Tersedia 2 unit kamar siap huni bulan ini dengan potongan harga Rp200.000 untuk transaksi sewa langsung. Slot terbatas!')"
                        class="px-3 py-1.5 rounded-xl bg-purple-50 hover:bg-purple-600 text-purple-700 hover:text-white text-[11px] font-bold transition cursor-pointer">
                        Flash Sale Unit Baru
                    </button>
                </div>
            </div>

            @if(isset($kosts) && $kosts->count() > 0)
                <form action="/owner/announcements" method="POST" class="space-y-4 pt-1">
                    @csrf
                    <input type="hidden" name="type" value="promo">

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Target Properti Kost</label>
                        <select name="kost_id" x-model="selectedKostId" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                            @foreach($kosts as $k)
                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Referensi Promo (Opsional)</label>
                            <input type="text" x-model="promoCode" placeholder="Contoh: HEMAT10"
                                class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-mono font-bold text-primary-600 uppercase">
                            <span class="text-[10px] text-gray-400 mt-1 block">Penghuni menunjukkan kode ini saat konfirmasi di WA.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Berlaku Hingga</label>
                            <input type="date" x-model="promoValidUntil" min="{{ date('Y-m-d') }}"
                                class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-800">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Headline Promo</label>
                        <input type="text" name="title" x-model="promoTitle" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-bold text-gray-900">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Syarat & Detail Penawaran</label>
                        <textarea name="content" x-model="promoContent" rows="3" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-xs font-medium text-gray-800 leading-relaxed"></textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <span class="text-[11px] text-gray-500">
                            Target audiens: <strong class="text-gray-900" x-text="targetTenants.length + ' Penghuni Aktif'"></strong>
                        </span>
                        <button type="submit"
                            class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                            Publikasikan Promo
                        </button>
                    </div>
                </form>
            @else
                <div class="p-4 rounded-2xl bg-gray-50 text-xs text-gray-500">
                    Tambahkan properti kost terlebih dahulu untuk membuat kampanye promo.
                </div>
            @endif
        </div>

        <!-- Kanan (5 Kolom): Live Preview Kartu Promo & Blast WA -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Preview Kartu Promo</span>
                    <span class="px-2.5 py-0.5 rounded-lg bg-orange-100 text-primary-600 text-[10px] font-extrabold uppercase">
                        Promo Spesial
                    </span>
                </div>

                <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-200/80 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-extrabold text-gray-900 text-sm" x-text="promoTitle || 'Headline Promo'"></h4>
                        <span x-show="promoCode" class="px-2 py-0.5 rounded-md bg-white border border-orange-200 font-mono text-[10px] font-extrabold text-primary-600 shrink-0 uppercase" x-text="promoCode"></span>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed whitespace-pre-line" x-text="promoContent || 'Detail penawaran akan tampil di sini...'"></p>
                    <div class="pt-2 border-t border-orange-200/60 flex items-center justify-between gap-2 text-[10px]">
                        <span class="text-gray-500 font-medium" x-show="formattedValidDate">
                            Berlaku s/d <strong class="text-gray-800" x-text="formattedValidDate"></strong>
                        </span>
                        <span class="text-primary-600 font-bold ml-auto">Klaim via WhatsApp</span>
                    </div>
                </div>
            </div>

            <!-- Blast WhatsApp Penghuni -->
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 gap-2">
                    <div>
                        <h4 class="text-sm font-extrabold text-gray-900">Sebar Promo via WhatsApp</h4>
                        <p class="text-[11px] text-gray-500">Kirim japri atau salin teks untuk grup WA/Status.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 text-[11px] font-bold shrink-0" x-text="targetTenants.length + ' Kontak'"></span>
                </div>

                <button type="button" @click="copyPromoText()"
                    class="w-full py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-[11px] font-bold transition cursor-pointer flex items-center justify-center gap-1.5">
                    <span x-text="copied ? 'Teks Promo Berhasil Disalin!' : 'Salin Teks Promo (Untuk Grup WA / Story)'"></span>
                </button>

                <template x-if="targetTenants.length > 0">
                    <div class="space-y-2.5 max-h-52 overflow-y-auto pr-1">
                        <template x-for="t in targetTenants" :key="t.id">
                            <div class="p-3 rounded-2xl bg-gray-50 border border-gray-100 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-gray-900 truncate" x-text="t.name"></p>
                                    <p class="text-[11px] text-gray-500 truncate" x-text="t.room_name + ' • ' + t.phone"></p>
                                </div>
                                <template x-if="t.wa">
                                    <a :href="buildWaLink(t)" target="_blank"
                                       class="px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-[11px] font-bold shrink-0 transition">
                                        Blast WA
                                    </a>
                                </template>
                                <template x-if="!t.wa">
                                    <span class="text-[10px] text-gray-400 italic shrink-0">No HP kosong</span>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="targetTenants.length === 0">
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada penghuni aktif pada properti yang dipilih.</p>
                </template>
            </div>
        </div>
    </div>

    <!-- BAGIAN 2: KAMPANYE PROMO AKTIF -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-gray-900">Kampanye Promo Sedang Tayang</h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar promo aktif yang tampil di halaman informasi penyewa.</p>
            </div>
            <span class="px-3 py-1 rounded-xl bg-orange-50 text-primary-600 text-xs font-bold">
                {{ $promoCampaigns->count() }} Promo Aktif
            </span>
        </div>

        @if($promoCampaigns->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($promoCampaigns as $promo)
                    <div class="p-4 rounded-2xl border border-orange-200/80 bg-orange-50/40 flex flex-col justify-between space-y-3">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-lg bg-primary-500 text-white">
                                    Promo Aktif
                                </span>
                                <span class="text-[11px] text-gray-400">{{ $promo->created_at->diffForHumans() }}</span>
                            </div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $promo->title }}</h4>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $promo->content }}</p>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-orange-200/60">
                            <span class="text-[11px] font-semibold text-gray-600">{{ $promo->kost->name }}</span>
                            <form action="/owner/announcements/{{ $promo->id }}" method="POST" onsubmit="return confirm('Hentikan dan hapus promo ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-red-500 hover:text-red-700 cursor-pointer">Hentikan</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-8 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada kampanye promo yang diterbitkan</p>
                <p class="text-xs text-gray-400 mt-1">Gunakan studio promo di atas untuk meluncurkan penawaran pertama.</p>
            </div>
        @endif
    </div>
</div>