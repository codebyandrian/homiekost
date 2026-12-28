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
            <span
                class="px-3 py-1 bg-amber-100 text-amber-700 rounded-xl text-xs font-bold">{{ $pendingBanks->count() }}
                Menunggu</span>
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
                                            <button type="submit"
                                                class="px-3.5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                Verifikasi
                                            </button>
                                        </form>
                                        <form action="/admin/owners/{{ $owner->id }}/reject-bank" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3.5 py-2 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl cursor-pointer">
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
            <span
                class="px-3 py-1 bg-orange-100 text-primary-700 rounded-xl text-xs font-bold">{{ $pendingWithdrawalsCount }}
                Pending</span>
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
                                    <span class="font-bold text-gray-900 block">{{ $w->bank_name }} -
                                        {{ $w->account_number }}</span>
                                    <span class="text-[11px] text-gray-400">a.n. {{ $w->account_holder_name }}</span>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-gray-900">
                                    Rp{{ number_format($w->amount, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                                {{ $w->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($w->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $w->status }}
                                    </span>
                                    @if($w->proof_image)
                                        <a href="{{ asset('storage/' . $w->proof_image) }}" target="_blank"
                                            class="block mt-1 text-[11px] font-bold text-primary-600 hover:underline">
                                            Lihat Bukti →
                                        </a>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($w->status === 'pending')
                                        <div class="space-y-2 min-w-[200px]">
                                            <form action="/admin/withdrawals/{{ $w->id }}/complete" method="POST"
                                                enctype="multipart/form-data" class="space-y-1.5">
                                                @csrf
                                                <input type="file" name="proof_image" accept="image/*"
                                                    class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-gray-100 file:text-gray-700 file:font-bold">
                                                <button type="submit"
                                                    class="w-full py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl cursor-pointer">
                                                    Selesaikan Transfer
                                                </button>
                                            </form>
                                            <form action="/admin/withdrawals/{{ $w->id }}/reject" method="POST"
                                                onsubmit="return confirm('Tolak pengajuan ini dan kembalikan saldo ke Owner?')">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full py-1.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl cursor-pointer">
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

    <!-- 3. Antrean Refund Penyewa -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">Antrean Refund Penyewa</h3>
                <p class="text-xs text-gray-500">Daftar booking yang ditolak pemilik setelah pembayaran lunas.</p>
            </div>
            <span class="px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200/70 rounded-xl text-xs font-bold">
                {{ $refundBookings->count() }} Menunggu Refund
            </span>
        </div>

        @if($refundBookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead
                        class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6">Kode & Penyewa</th>
                            <th class="py-4 px-6">Properti</th>
                            <th class="py-4 px-6">Nominal Refund</th>
                            <th class="py-4 px-6">Rekening Tujuan</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($refundBookings as $booking)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-4 px-6">
                                    <span class="font-mono font-bold text-primary-600 block">{{ $booking->booking_code }}</span>
                                    <span
                                        class="font-bold text-gray-900 block">{{ trim(str_replace('(Penyewa)', '', $booking->tenant->name ?? '-')) }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $booking->tenant->phone ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-gray-800 block">{{ $booking->room->kost->name ?? '-' }}</span>
                                    <span class="text-gray-500">{{ $booking->room->room_name ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-gray-900 whitespace-nowrap">
                                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6">
                                    @if($booking->refund_account_number)
                                        <div x-data="{ copied: false }" class="flex items-center gap-2">
                                            <div>
                                                <span class="font-bold text-gray-900 block">{{ $booking->refund_bank_name }} -
                                                    {{ $booking->refund_account_number }}</span>
                                                <span class="text-[11px] text-gray-500">a.n.
                                                    {{ $booking->refund_account_name }}</span>
                                            </div>
                                            <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $booking->refund_account_number }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-[10px] font-bold text-gray-700 transition cursor-pointer shrink-0">
                                                <span x-text="copied ? 'Tersalin' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-amber-600 italic font-semibold">Penyewa belum mengisi
                                            rekening</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div x-data="{ confirmRefundModal: false }" class="flex justify-center">
                                        <button type="button" @click="confirmRefundModal = true"
                                            class="px-3.5 py-2 bg-gray-900 hover:bg-black text-white font-bold text-[11px] rounded-xl transition cursor-pointer whitespace-nowrap">
                                            Tandai Sudah Refund
                                        </button>

                                        <!-- Modal Konfirmasi Refund -->
                                        <div x-show="confirmRefundModal" x-cloak
                                            class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs">
                                            <div @click.outside="confirmRefundModal = false"
                                                class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-center whitespace-normal">
                                                <h3 class="text-base font-extrabold text-gray-900">Konfirmasi Refund Selesai?
                                                </h3>
                                                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                                    Pastikan kamu sudah mentransfer <strong
                                                        class="text-gray-900">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                                                    untuk booking <span
                                                        class="font-mono font-bold text-gray-700">{{ $booking->booking_code }}</span>.
                                                </p>

                                                <form action="/admin/bookings/{{ $booking->id }}/mark-refunded" method="POST"
                                                    enctype="multipart/form-data" class="mt-4 space-y-3 text-left">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                            Bukti Transfer Refund <span
                                                                class="text-gray-400 font-normal">(Disarankan)</span>
                                                        </label>
                                                        <input type="file" name="refund_proof_image" accept="image/*"
                                                            class="block w-full text-[11px] text-gray-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:bg-gray-100 file:text-gray-700 file:font-bold hover:file:bg-gray-200 cursor-pointer">
                                                    </div>

                                                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                                                        <button type="button" @click="confirmRefundModal = false"
                                                            class="w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition cursor-pointer">
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                            class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition cursor-pointer">
                                                            Ya, Sudah Transfer
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-xs">Tidak ada antrean refund saat ini.</div>
        @endif
    </div>
</div>