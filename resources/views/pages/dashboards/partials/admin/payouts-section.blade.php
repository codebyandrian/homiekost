@php
    $pendingBanks = \App\Models\User::where('role', 'owner')
        ->whereNotNull('account_number')
        ->where('is_bank_verified', false)
        ->latest()
        ->get();

    $withdrawals = \App\Models\Withdrawal::with('user')->latest()->get();
    $pendingWithdrawalsCount = $withdrawals->where('status', 'pending')->count();
@endphp

<div class="space-y-6">
    <!-- 1. Antrean Verifikasi Rekening Owner -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">Antrean Verifikasi Rekening Mitra</h3>
                <p class="text-xs text-gray-500">Pastikan nama pemilik rekening sesuai sebelum menyetujui.</p>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-xl text-xs font-bold">{{ $pendingBanks->count() }} Menunggu</span>
        </div>

        @if($pendingBanks->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6">Mitra (Owner)</th>
                            <th class="py-4 px-6">Bank & No. Rekening</th>
                            <th class="py-4 px-6">Atas Nama</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pendingBanks as $owner)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-900 block">{{ $owner->name }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $owner->email }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-900 uppercase">{{ $owner->bank_name }}</span>
                                    <span class="font-mono text-gray-600 block">{{ $owner->account_number }}</span>
                                </td>
                                <td class="py-4 px-6 font-semibold text-gray-800">{{ $owner->account_holder_name }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <form action="/admin/owners/{{ $owner->id }}/verify-bank" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                Verifikasi
                                            </button>
                                        </form>
                                        <form action="/admin/owners/{{ $owner->id }}/reject-bank" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-2 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Tidak ada rekening mitra yang menunggu verifikasi.</div>
        @endif
    </div>

    <!-- 2. Antrean & Riwayat Pencairan Saldo (Withdraw) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">Pengajuan Pencairan Saldo (Withdraw)</h3>
                <p class="text-xs text-gray-500">Transfer manual ke rekening terverifikasi lalu tandai selesai.</p>
            </div>
            <span class="px-3 py-1 bg-orange-100 text-primary-700 rounded-xl text-xs font-bold">{{ $pendingWithdrawalsCount }} Pending</span>
        </div>

        @if($withdrawals->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6">Mitra & Tanggal</th>
                            <th class="py-4 px-6">Rekening Tujuan</th>
                            <th class="py-4 px-6">Nominal</th>
                            <th class="py-4 px-6">Status & Bukti</th>
                            <th class="py-4 px-6 text-center">Proses Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($withdrawals as $w)
                            <tr class="hover:bg-gray-50/60 transition align-top">
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-900 block">{{ $w->user->name ?? '-' }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $w->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-900 block">{{ $w->bank_name }} - {{ $w->account_number }}</span>
                                    <span class="text-[11px] text-gray-400">a.n. {{ $w->account_holder_name }}</span>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-gray-900">Rp{{ number_format($w->amount, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                        {{ $w->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($w->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $w->status }}
                                    </span>
                                    @if($w->proof_image)
                                        <a href="{{ asset('storage/' . $w->proof_image) }}" target="_blank" class="block mt-1 text-[11px] font-bold text-primary-600 hover:underline">
                                            Lihat Bukti →
                                        </a>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($w->status === 'pending')
                                        <div class="space-y-2 min-w-[200px]">
                                            <form action="/admin/withdrawals/{{ $w->id }}/complete" method="POST" enctype="multipart/form-data" class="space-y-1.5">
                                                @csrf
                                                <input type="file" name="proof_image" accept="image/*" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-gray-100 file:text-gray-700 file:font-bold">
                                                <button type="submit" class="w-full py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                    Selesaikan Transfer
                                                </button>
                                            </form>
                                            <form action="/admin/withdrawals/{{ $w->id }}/reject" method="POST" onsubmit="return confirm('Tolak pengajuan ini dan kembalikan saldo ke Owner?')">
                                                @csrf
                                                <button type="submit" class="w-full py-1.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                    Tolak & Refund Saldo
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-gray-400">
                                            Diproses {{ $w->processed_at ? $w->processed_at->format('d M Y') : '-' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Belum ada pengajuan penarikan saldo dari Mitra.</div>
        @endif
    </div>
</div>