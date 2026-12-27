<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $booking->booking_code }} - Homiekost</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 py-10 px-4 text-gray-900 print:bg-white print:py-0 print:px-0">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 sm:p-10 border border-gray-200 shadow-sm print:shadow-none print:border-0 print:rounded-none print:max-w-full">
        
        <!-- Header Invoice -->
        <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b border-gray-200">
            <div>
                <span class="text-2xl font-extrabold tracking-tight text-primary-500">Homiekost</span>
                <p class="text-xs text-gray-500 mt-1">Platform Manajemen & Pemesanan Kost Terverifikasi</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-extrabold uppercase">
                    LUNAS / PAID
                </span>
                <p class="text-xs font-mono font-bold text-gray-700 mt-2">{{ $booking->booking_code }}</p>
                <p class="text-[11px] text-gray-400">Tanggal Cetak: {{ now()->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <!-- Info Penyewa & Pemilik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-gray-200 text-xs">
            <div>
                <p class="text-gray-400 font-semibold uppercase mb-1">Diterbitkan Untuk (Penyewa)</p>
                <p class="font-bold text-gray-900 text-sm">{{ $booking->tenant->name }}</p>
                <p class="text-gray-600">{{ $booking->tenant->email }}</p>
                <p class="text-gray-600">{{ $booking->tenant->phone ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-gray-400 font-semibold uppercase mb-1">Properti & Mitra Pemilik</p>
                <p class="font-bold text-gray-900 text-sm">{{ $booking->room->kost->name }}</p>
                <p class="text-gray-600">{{ $booking->room->kost->address }}, {{ $booking->room->kost->city }}</p>
                <p class="text-gray-600">Mitra: {{ $booking->room->kost->owner->name }}</p>
            </div>
        </div>

        <!-- Rincian Biaya -->
        <div class="py-6">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-400 uppercase">
                        <th class="text-left py-2">Deskripsi Layanan</th>
                        <th class="text-center py-2">Durasi</th>
                        <th class="text-right py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="py-3.5">
                            <p class="font-bold text-gray-900">{{ $booking->room->room_name }}</p>
                            <p class="text-gray-500">Mulai Sewa: {{ date('d M Y', strtotime($booking->start_date)) }}</p>
                        </td>
                        <td class="py-3.5 text-center font-semibold">{{ $booking->duration_months }} Bulan</td>
                        <td class="py-3.5 text-right font-bold">
                            Rp{{ number_format($booking->total_price - ($booking->platform_fee ?? 0), 0, ',', '.') }}
                        </td>
                    </tr>
                    @if(($booking->platform_fee ?? 0) > 0)
                        <tr>
                            <td class="py-3.5 text-gray-600">Biaya Penanganan Transaksi Platform</td>
                            <td class="py-3.5 text-center">1x</td>
                            <td class="py-3.5 text-right font-semibold">Rp{{ number_format($booking->platform_fee, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <div class="mt-4 pt-4 border-t-2 border-gray-900 flex items-center justify-between">
                <span class="text-sm font-extrabold text-gray-900">Total Pembayaran</span>
                <span class="text-xl font-extrabold text-primary-500">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer & Tombol Cetak -->
        <div class="pt-6 border-t border-gray-100 flex items-center justify-between gap-4 print:hidden">
            <a href="{{ url('/tenant/dashboard') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                Kembali ke Dashboard
            </a>
            <button type="button" onclick="window.print()" class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

    </div>
</body>
</html>