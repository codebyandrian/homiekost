<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\KostAnnouncement;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class TenantFeatureController extends Controller
{
public function index()
{
    $bookings = Booking::with(['room.kost.owner', 'review'])
        ->where('tenant_id', Auth::id())
        ->latest()
        ->get();

    $surveys = class_exists(\App\Models\Survey::class)
        ? \App\Models\Survey::with('kost')->where('tenant_id', Auth::id())->latest()->get()
        : collect();

    $complaints = Complaint::with(['kost', 'room'])
        ->where('tenant_id', Auth::id())
        ->latest()
        ->get();

    $wishlists = Wishlist::with(['kost.rooms'])
        ->where('tenant_id', Auth::id())
        ->latest()
        ->get();

    $activeKostIds = $bookings->whereIn('status', ['approved', 'active'])
        ->pluck('room.kost_id')
        ->unique()
        ->values();

    $announcements = KostAnnouncement::with('kost')
        ->whereIn('kost_id', $activeKostIds)
        ->latest()
        ->take(5)
        ->get();

    return view('pages.dashboards.tenant', compact(
        'bookings',
        'surveys',
        'complaints',
        'wishlists',
        'announcements'
    ));
}

public function toggleWishlist($kostId)
{
    $existing = Wishlist::where('tenant_id', Auth::id())
        ->where('kost_id', $kostId)
        ->first();

    if ($existing) {
        $existing->delete();
        return back()->with('success', 'Kost dihapus dari daftar tersimpan.');
    }

    Wishlist::create([
        'tenant_id' => Auth::id(),
        'kost_id' => $kostId,
    ]);

    return back()->with('success', 'Kost berhasil disimpan ke daftar Wishlist kamu.');
}

    // 1. Kirim Tiket Komplain & Perbaikan Fasilitas
    public function storeComplaint(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,medium,high',
            'title' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $room = Room::with('kost')->findOrFail($request->room_id);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        Complaint::create([
            'ticket_code' => 'CMP-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
            'tenant_id' => Auth::id(),
            'kost_id' => $room->kost_id,
            'room_id' => $room->id,
            'category' => $request->category,
            'priority' => $request->priority,
            'title' => $request->title,
            'description' => $request->description,
            'photo_path' => $photoPath,
            'status' => 'open',
        ]);

        return back()->with('success', 'Laporan keluhan berhasil dikirim ke pemilik kost. Pantau progresnya di tab Layanan & Komplain.');
    }

    // 2. Perpanjang Sewa Cepat (One-Click Renewal via Midtrans)
    public function renewBooking(Request $request, $bookingId)
    {
        $request->validate([
            'duration_months' => 'required|integer|in:1,3,6,12',
        ]);

        $oldBooking = Booking::with('room.kost')
            ->where('id', $bookingId)
            ->where('tenant_id', Auth::id())
            ->firstOrFail();

        $room = $oldBooking->room;
        $duration = (int) $request->duration_months;
        $platformFee = 5000;
        $totalPrice = ($room->price_per_month * $duration) + $platformFee;

        // Tanggal mulai otomatis menyambung dari akhir masa sewa sebelumnya
        $previousEnd = \Carbon\Carbon::parse($oldBooking->start_date)->addMonths($oldBooking->duration_months);
        $newStartDate = $previousEnd->isFuture() ? $previousEnd->format('Y-m-d') : now()->format('Y-m-d');

        $bookingCode = 'HMK-RNW-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $newBooking = Booking::create([
            'booking_code' => $bookingCode,
            'tenant_id' => Auth::id(),
            'room_id' => $room->id,
            'start_date' => $newStartDate,
            'duration_months' => $duration,
            'platform_fee' => $platformFee,
            'total_price' => $totalPrice,
            'payment_method' => 'midtrans',
            'payment_status' => 'unpaid',
            'status' => 'approved', // Langsung disetujui karena perpanjangan penghuni aktif
        ]);

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'transaction_details' => [
                'order_id' => $newBooking->booking_code,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'RNW-' . $room->id,
                    'price' => $room->price_per_month,
                    'quantity' => $duration,
                    'name' => 'Perpanjang ' . $room->kost->name . ' (' . $duration . ' Bln)',
                ],
                [
                    'id' => 'FEE-PLATFORM',
                    'price' => $platformFee,
                    'quantity' => 1,
                    'name' => 'Biaya Penanganan Platform',
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $newBooking->update(['snap_token' => $snapToken]);

            return back()->with('success', 'Tagihan perpanjangan sewa (' . $duration . ' Bulan) berhasil dibuat! Silakan klik tombol Bayar Sekarang.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses Midtrans: ' . $e->getMessage());
        }
    }

    // 3. Halaman Kuitansi / Invoice Digital Siap Cetak
    public function showInvoice($bookingId)
    {
        $booking = Booking::with(['tenant', 'room.kost.owner'])
            ->where('id', $bookingId)
            ->where('tenant_id', Auth::id())
            ->firstOrFail();

        return view('pages.dashboards.invoice', compact('booking'));
    }

    // 4. Simpan Pengajuan Jadwal Survei Gratis
    public function storeSurvey(Request $request, $kostId)
    {
        $request->validate([
            'survey_date' => ['required', 'date', 'after_or_equal:today'],
            'survey_time' => ['required', 'string', 'max:20'],
        ]);

        \App\Models\Survey::create([
            'tenant_id'   => Auth::id(),
            'kost_id'     => $kostId,
            'survey_date' => $request->survey_date,
            'survey_time' => $request->survey_time,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Pengajuan jadwal survei berhasil dikirim! Pantau statusnya di dashboard kamu.');
    }
}