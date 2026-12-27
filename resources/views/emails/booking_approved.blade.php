<x-mail::message>
# Selamat! Pengajuan Sewa Disetujui 🎉

Halo {{ $booking->tenant->name }},

Pengajuan sewa kamar **{{ $booking->room->room_name }}** di **{{ $booking->room->kost->name }}** telah **DISETUJUI** oleh Pemilik Kost.

- **Kode Booking**: {{ $booking->booking_code }}
- **Tanggal Mulai**: {{ date('d M Y', strtotime($booking->start_date)) }}
- **Total Biaya**: Rp{{ number_format($booking->total_price, 0, ',', '.') }}
- **Metode Pembayaran**: {{ strtoupper($booking->payment_method) }}

Silakan hubungi pemilik kost atau datang ke lokasi sesuai jadwal yang disepakati.

<x-mail::button :url="config('app.url') . '/tenant/dashboard'">
Lihat Detail Sewa Saya
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }} Team
</x-mail::message>