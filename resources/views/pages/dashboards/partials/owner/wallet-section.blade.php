@php
    $owner = auth()->user();
    $heldBalance = \App\Models\Booking::whereHas('room.kost', fn ($q) => $q->where('owner_id', $owner->id))
        ->where('payment_method', 'midtrans')
        ->where('payment_status', 'paid')
        ->where('payout_status', 'held')
        ->get()
        ->sum(fn ($b) => max(0, (int) $b->total_price - (int) $b->platform_fee));

    $withdrawals = \App\Models\Withdrawal::where('user_id', $owner->id)->latest()->get();
@endphp

<div class="space-y-6">
    <!-- Kartu Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
            <span class="text-xs font-semibold text-gray-400 uppercase">Saldo Tertahan (Escrow)</span>
            <p class="text-2xl font-extrabold text-amber-500 mt-2">Rp{{ number_format($heldBalance, 0, ',', '.') }}</p>
            <span class="text-[11px] text-gray-400 mt-1 block">Cair setelah penyewa konfirmasi check-in.</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
            <span class="text-xs font-semibold text-gray-400 uppercase">Saldo Siap Tarik</span>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">Rp{{ number_format($owner->available_balance, 0, ',', '.') }}</p>
            <span class="text-[11px] text-gray-400 mt-1 block">Bisa diajukan tarik ke rekening terverifikasi.</span>
        </div>
    </div>

    <!-- Grid: Form Rekening & Ajukan Withdraw -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Form Rekening Pencairan -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Rekening Pencairan</h3>
                    <p class="text-xs text-gray-500">Tujuan transfer saat penarikan saldo.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase
                    {{ $owner->is_bank_verified ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $owner->is_bank_verified ? 'Terverifikasi' : 'Belum Verifikasi' }}
                </span>
            </div>

            <form action="/owner/bank-account" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $owner->bank_name) }}" placeholder="Contoh: BCA / BRI / Mandiri"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="account_number" value="{{ old('account_number', $owner->account_number) }}" placeholder="1234567890"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pemilik Rekening</label>
                    <input type="text" name="account_holder_name" value="{{ old('account_holder_name', $owner->account_holder_name) }}" placeholder="Sesuai buku tabungan"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500 outline-none" required>
                </div>
                <button type="submit" class="w-full py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                    Simpan Data Rekening
                </button>
            </form>
        </div>

        <!-- Form Ajukan Tarik Saldo -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs space-y-4">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">Ajukan Tarik Saldo (Withdraw)</h3>
                <p class="text-xs text-gray-500">Minimal penarikan Rp10.000. Diproses manual oleh Admin Homiekost.</p>
            </div>

            <form action="/owner/withdrawals" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nominal Penarikan (Rp)</label>
                    <input type="number" name="amount" min="10000" max="{{ $owner->available_balance }}"
                           placeholder="Masukkan nominal"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-primary-500 outline-none"
                           {{ (!$owner->is_bank_verified || $owner->available_balance < 10000) ? 'disabled' : '' }} required>
                </div>
                <button type="submit"
                        {{ (!$owner->is_bank_verified || $owner->available_balance < 10000) ? 'disabled' : '' }}
                        class="w-full py-2.5 bg-primary-500 hover:bg-primary-600 disabled:bg-gray-200 disabled:text-gray-400 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                    Ajukan Tarik Saldo
                </button>
                @if(!$owner->is_bank_verified)
                    <p class="text-[11px] text-amber-600 font-semibold">Simpan dan tunggu verifikasi rekening oleh Admin sebelum menarik saldo.</p>
                @endif
            </form>
        </div>
    </div>

    <!-- Riwayat Withdraw -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-extrabold text-gray-900 text-base">Riwayat Penarikan Saldo</h3>
        </div>
        @if($withdrawals->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-6">Rekening Tujuan</th>
                            <th class="py-3.5 px-6">Nominal</th>
                            <th class="py-3.5 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($withdrawals as $w)
                            <tr>
                                <td class="py-3.5 px-6 text-gray-500">{{ $w->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="font-bold text-gray-900 block">{{ $w->bank_name }} - {{ $w->account_number }}</span>
                                    <span class="text-[11px] text-gray-400">a.n. {{ $w->account_holder_name }}</span>
                                </td>
                                <td class="py-3.5 px-6 font-bold text-gray-900">Rp{{ number_format($w->amount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                        {{ $w->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($w->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $w->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Belum ada riwayat penarikan saldo.</div>
        @endif
    </div>
</div>