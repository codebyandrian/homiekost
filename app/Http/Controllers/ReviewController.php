<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $booking = Booking::with('room.kost')->findOrFail($bookingId);

        // Pastikan booking milik tenant yang login & statusnya approved/completed
        if ($booking->tenant_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (!in_array($booking->status, ['approved', 'active', 'completed'])) {
            return back()->with('error', 'Kamu hanya bisa memberi ulasan untuk sewa yang telah disetujui.');
        }

        // Cek apakah sudah pernah beri ulasan
        if ($booking->review) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk pesanan ini.');
        }

        Review::create([
            'booking_id' => $booking->id,
            'tenant_id' => Auth::id(),
            'kost_id' => $booking->room->kost->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan dan rating kamu berhasil disimpan.');
    }
}