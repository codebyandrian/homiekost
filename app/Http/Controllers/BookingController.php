<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request, $roomId)
    {
        $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'],
            'payment_scheme' => ['nullable', 'in:full,monthly,dp'],
        ]);

        $today = Carbon::today();
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $daysUntilCheckIn = $today->diffInDays($startDate, false);

        $requestedScheme = $request->payment_scheme ?? 'full';

        // Validasi ulang aturan H-3 di backend untuk skema DP 10%
        if ($requestedScheme === 'dp' && $daysUntilCheckIn < 3) {
            return back()
                ->withInput()
                ->with('error', 'Opsi DP 10% hanya tersedia untuk tanggal mulai sewa minimal 3 hari dari sekarang.');
        }

        try {
            $bookingCode = DB::transaction(function () use ($request, $roomId, $requestedScheme) {
                $room = Room::with('kost')->lockForUpdate()->findOrFail($roomId);

                if ($room->available_rooms < 1) {
                    throw new \RuntimeException('Maaf, kamar ini sudah penuh.');
                }

                $duration = (int) $request->duration_months;
                $platformFee = 5000;

                if ($requestedScheme === 'dp') {
                    $scheme = 'dp';
                    $dpAmount = (int) round($room->price_per_month * 0.10);
                    $remainingAmount = (int) ($room->price_per_month - $dpAmount);
                    $totalPrice = $dpAmount + $platformFee;
                } elseif ($duration > 1 && $requestedScheme === 'monthly') {
                    $scheme = 'monthly';
                    $dpAmount = 0;
                    $remainingAmount = 0;
                    $totalPrice = $room->price_per_month + $platformFee;
                } else {
                    $scheme = 'full';
                    $dpAmount = 0;
                    $remainingAmount = 0;
                    $totalPrice = ($room->price_per_month * $duration) + $platformFee;
                }

                $code = 'HMK-' . date('Ymd') . '-' . strtoupper(Str::random(4));

                Booking::create([
                    'booking_code' => $code,
                    'tenant_id' => Auth::id(),
                    'room_id' => $room->id,
                    'start_date' => $request->start_date,
                    'duration_months' => $duration,
                    'payment_scheme' => $scheme,
                    'paid_months' => 0,
                    'total_price' => $totalPrice,
                    'dp_amount' => $dpAmount,
                    'remaining_amount' => $remainingAmount,
                    'platform_fee' => $platformFee,
                    'is_dp_paid' => false,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);

                return $code;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect('/tenant/dashboard')->with('success', "Pengajuan sewa berhasil dikirim! Kode Booking: {$bookingCode}");
    }
}