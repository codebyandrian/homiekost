@php
    $owner = auth()->user();
    $heldBalance = \App\Models\Booking::whereHas('room.kost', fn ($q) => $q->where('owner_id', $owner->id))
        ->where('payment_method', 'midtrans')
        ->where('payment_status', 'paid')
        ->where('payout_status', 'held')
        ->get()
        ->sum(fn ($b) => max(0, (int) $b->total_price - (int) $b->platform_fee));

    $withdrawals = \App\Models\Withdrawal::where('user_id', $owner->id)->latest()->get();
    $hasBankAccount = !empty($owner->bank_name) && !empty($owner->account_number) && !empty($owner->account_holder_name);
    $availableBalance = (int) $owner->available_balance;
    $formattedAccNumber = trim(chunk_split(preg_replace('/\s+/', '', $owner->account_number ?? ''), 4, ' '));
@endphp

<div class="space-y-6"
     x-data="{
         editBank: {{ $hasBankAccount ? 'false' : 'true' }},
         withdrawAmount: '',
         maxBalance: {{ $availableBalance }},
         setQuickAmount(val) {
             if (this.maxBalance < 10000) return;
             this.withdrawAmount = Math.min(val, this.maxBalance);
         }
     }">

    <!-- Kartu Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Saldo Tertahan (Escrow)</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-500 mt-1.5">Rp{{ number_format($heldBalance, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-400 mt-1 block">Cair otomatis setelah penyewa konfirmasi check-in.</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Saldo Siap Tarik</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1.5">Rp{{ number_format($availableBalance, 0, ',', '.') }}</p>
                <span class="text-[11px] text-gray-400 mt-1 block">Bisa langsung ditarik ke rekening terverifikasi.</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Grid: Virtual Bank Card & Ajukan Withdraw -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Kiri: Rekening Pencairan (Virtual Bank Card + Toggle Edit) -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex flex-col justify-between space-y-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Rekening Pencairan</h3>
                    <p class="text-xs text-gray-500">Tujuan transfer saat penarikan saldo.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase shrink-0
                    {{ $owner->is_bank_verified ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $owner->is_bank_verified ? 'Terverifikasi' : 'Belum Verifikasi' }}
                </span>
            </div>

            @if($hasBankAccount)
                <!-- Virtual Bank Card Homiekost -->
                <div x-show="!editBank" class="space-y-4">
                    <div class="relative overflow-hidden rounded-2xl p-6 bg-gray-900 text-white shadow-lg">
                        <!-- Aksen dekoratif halus -->
                        <div class="absolute -top-10 -right-10 w-36 h-36 rounded-full bg-primary-500/20 blur-2xl pointer-events-none"></div>
                        <div class="absolute -bottom-12 -left-10 w-32 h-32 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

                        <div class="relative flex flex-col justify-between gap-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-6 rounded-md bg-amber-300/90 border border-amber-200/60"></div>
                                    <span class="text-[10px] font-bold tracking-widest uppercase text-gray-400">Homiekost Payout</span>
                                </div>
                                <span class="text-base font-extrabold tracking-wider text-primary-400 uppercase">{{ $owner->bank_name }}</span>
                            </div>

                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Nomor Rekening</p>
                                <p class="text-lg sm:text-xl font-mono font-bold tracking-[0.18em] text-white mt-0.5">
                                    {{ $formattedAccNumber }}
                                </p>
                            </div>

                            <div class="flex items-end justify-between gap-2 pt-1">
                                <div class="min-w-0">
                                    <p class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Pemilik Rekening</p>
                                    <p class="text-sm font-bold text-white uppercase truncate mt-0.5">{{ $owner->account_holder_name }}</p>
                                </div>
                                <button type="button" @click="editBank = true"
                                    class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold transition cursor-pointer shrink-0">
                                    Ubah Rekening
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form Edit / Input Rekening -->
            <form x-show="editBank" x-cloak action="/owner/bank-account" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $owner->bank_name) }}" placeholder="Contoh: BCA / BRI / Mandiri"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-primary-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="account_number" value="{{ old('account_number', $owner->account_number) }}" placeholder="1234567890"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-xs font-mono font-bold focus:bg-white focus:ring-2 focus:ring-primary-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pemilik Rekening</label>
                    <input type="text" name="account_holder_name" value="{{ old('account_holder_name', $owner->account_holder_name) }}" placeholder="Sesuai buku tabungan"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-primary-500 outline-none transition" required>
                </div>
                <div class="flex items-center gap-2 pt-1">
                    @if($hasBankAccount)
                        <button type="button" @click="editBank = false"
                            class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                    @endif
                    <button type="submit" class="flex-1 py-2.5 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Simpan Data Rekening
                    </button>
                </div>
            </form>
        </div>

        <!-- Kanan: Form Ajukan Tarik Saldo -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Ajukan Tarik Saldo (Withdraw)</h3>
                    <p class="text-xs text-gray-500">Minimal penarikan Rp10.000. Bebas biaya admin.</p>
                </div>

                <form action="/owner/withdrawals" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-bold text-gray-700">Nominal Penarikan (Rp)</label>
                            <span class="text-[11px] font-semibold text-gray-400">
                                Tersedia: <strong class="text-emerald-600">Rp{{ number_format($availableBalance, 0, ',', '.') }}</strong>
                            </span>
                        </div>
                        <input type="number" name="amount" x-model="withdrawAmount" min="10000" max="{{ $availableBalance }}"
                               placeholder="Masukkan nominal penarikan"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm font-extrabold text-gray-900 focus:bg-white focus:ring-2 focus:ring-primary-500 outline-none transition"
                               {{ (!$owner->is_bank_verified || $availableBalance < 10000) ? 'disabled' : '' }} required>

                        <!-- Quick Nominal Chips -->
                        <div class="flex flex-wrap gap-1.5 mt-2.5">
                            <button type="button" @click="setQuickAmount(100000)" {{ (!$owner->is_bank_verified || $availableBalance < 100000) ? 'disabled' : '' }}
                                class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 disabled:opacity-40 text-gray-700 text-[11px] font-bold transition cursor-pointer">
                                Rp100rb
                            </button>
                            <button type="button" @click="setQuickAmount(500000)" {{ (!$owner->is_bank_verified || $availableBalance < 500000) ? 'disabled' : '' }}
                                class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 disabled:opacity-40 text-gray-700 text-[11px] font-bold transition cursor-pointer">
                                Rp500rb
                            </button>
                            <button type="button" @click="setQuickAmount(1000000)" {{ (!$owner->is_bank_verified || $availableBalance < 1000000) ? 'disabled' : '' }}
                                class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 disabled:opacity-40 text-gray-700 text-[11px] font-bold transition cursor-pointer">
                                Rp1jt
                            </button>
                            <button type="button" @click="setQuickAmount(maxBalance)" {{ (!$owner->is_bank_verified || $availableBalance < 10000) ? 'disabled' : '' }}
                                class="px-2.5 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 disabled:opacity-40 text-primary-600 text-[11px] font-bold transition cursor-pointer">
                                Tarik Semua
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            {{ (!$owner->is_bank_verified || $availableBalance < 10000) ? 'disabled' : '' }}
                            class="w-full py-2.5 bg-primary-500 hover:bg-primary-600 disabled:bg-gray-200 disabled:text-gray-400 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        Ajukan Tarik Saldo
                    </button>
                </form>
            </div>

            <!-- Info Estimasi Pencairan -->
            @if(!$owner->is_bank_verified)
                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200/80 text-[11px] text-amber-700 font-semibold">
                    Simpan dan tunggu verifikasi rekening oleh Admin sebelum mengajukan penarikan saldo.
                </div>
            @else
                <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100 flex items-start gap-2.5 text-[11px] text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400 shrink-0 mt-0.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                    <span>Estimasi pencairan <strong>1×24 jam kerja</strong> oleh Admin Homiekost ke rekening <strong>{{ $owner->bank_name }}</strong> terdaftar.</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Withdraw dengan Pagination Alpine.js -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden"
         x-data="{
             page: 1,
             perPage: 5,
             total: {{ $withdrawals->count() }},
             get totalPages() {
                 return Math.max(1, Math.ceil(this.total / this.perPage));
             },
             get startIndex() {
                 return (this.page - 1) * this.perPage;
             },
             get endIndex() {
                 return Math.min(this.page * this.perPage, this.total);
             }
         }">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-extrabold text-gray-900 text-base">Riwayat Penarikan Saldo</h3>
            <span class="text-xs font-bold text-gray-400">{{ $withdrawals->count() }} Transaksi</span>
        </div>

        @if($withdrawals->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-6">Rekening Tujuan</th>
                            <th class="py-3.5 px-6 text-right">Nominal</th>
                            <th class="py-3.5 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($withdrawals as $index => $w)
                            @php
                                $statusLabel = $w->status === 'completed' ? 'Selesai' : ($w->status === 'rejected' ? 'Ditolak' : 'Diproses');
                            @endphp
                            <tr x-show="{{ $index }} >= startIndex && {{ $index }} < endIndex"
                                class="hover:bg-gray-50/60 transition">
                                <td class="py-3.5 px-6 text-gray-500">{{ $w->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="font-bold text-gray-900 block">{{ $w->bank_name }} - {{ $w->account_number }}</span>
                                    <span class="text-[11px] text-gray-400">a.n. {{ $w->account_holder_name }}</span>
                                </td>
                                <td class="py-3.5 px-6 font-extrabold text-gray-900 text-right">Rp{{ number_format($w->amount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-6 text-right">
                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase inline-block
                                        {{ $w->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($w->status === 'rejected' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bar Pagination -->
            <div x-show="totalPages > 1" x-cloak
                 class="px-6 py-4 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <span class="text-gray-500 font-medium">
                    Menampilkan <strong class="text-gray-800" x-text="(startIndex + 1) + '-' + endIndex"></strong>
                    dari <strong class="text-gray-800" x-text="total"></strong> transaksi
                </span>

                <div class="flex items-center gap-1.5">
                    <button type="button"
                            @click="if (page > 1) page--"
                            :disabled="page === 1"
                            class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition cursor-pointer">
                        Sebelumnya
                    </button>

                    <span class="px-3 py-1.5 font-bold text-gray-600">
                        <span x-text="page"></span> / <span x-text="totalPages"></span>
                    </span>

                    <button type="button"
                            @click="if (page < totalPages) page++"
                            :disabled="page === totalPages"
                            class="px-3 py-1.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition cursor-pointer">
                        Berikutnya
                    </button>
                </div>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Belum ada riwayat penarikan saldo.</div>
        @endif
    </div>
</div>