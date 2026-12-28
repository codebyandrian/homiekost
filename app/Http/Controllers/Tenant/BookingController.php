<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function store(Request $request, $roomId)
    {
        $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'],
            'payment_scheme' => ['nullable', 'in:full,monthly,dp'],
            'payment_method' => ['required', 'in:midtrans,cash'],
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

        $user = Auth::user();
        $duration = (int) $request->duration_months;
        $platformFee = ($request->payment_method === 'midtrans') ? 5000 : 0;

        try {
            $result = DB::transaction(function () use ($request, $roomId, $user, $duration, $requestedScheme, $platformFee) {
                $room = Room::with('kost')->lockForUpdate()->findOrFail($roomId);

                if ($room->available_rooms < 1) {
                    throw new \RuntimeException('Maaf, stok kamar untuk properti ini sudah penuh.');
                }

                $dpAmount = 0;
                $remainingAmount = 0;
                $monthsToPayNow = $duration;

                if ($requestedScheme === 'dp') {
                    $scheme = 'dp';
                    $dpAmount = (int) round($room->price_per_month * 0.10);
                    $remainingAmount = (int) ($room->price_per_month - $dpAmount);
                    $monthsToPayNow = 1;
                    $roomPriceTotal = $dpAmount;
                } elseif ($duration > 1 && $requestedScheme === 'monthly') {
                    $scheme = 'monthly';
                    $monthsToPayNow = 1;
                    $roomPriceTotal = $room->price_per_month;
                } else {
                    $scheme = 'full';
                    $monthsToPayNow = $duration;
                    $roomPriceTotal = $room->price_per_month * $duration;
                }

                $grandTotal = $roomPriceTotal + $platformFee;
                $bookingCode = 'HMK-' . date('Ymd') . '-' . strtoupper(Str::random(4));

                $booking = Booking::create([
                    'booking_code' => $bookingCode,
                    'tenant_id' => $user->id,
                    'room_id' => $room->id,
                    'start_date' => $request->start_date,
                    'duration_months' => $duration,
                    'payment_scheme' => $scheme,
                    'paid_months' => 0,
                    'total_price' => $grandTotal,
                    'dp_amount' => $dpAmount,
                    'remaining_amount' => $remainingAmount,
                    'platform_fee' => $platformFee,
                    'is_dp_paid' => false,
                    'payment_method' => $request->payment_method,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);

                return [
                    'booking' => $booking,
                    'room' => $room,
                    'scheme' => $scheme,
                    'dpAmount' => $dpAmount,
                    'monthsToPayNow' => $monthsToPayNow,
                    'grandTotal' => $grandTotal,
                ];
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $booking = $result['booking'];
        $room = $result['room'];
        $scheme = $result['scheme'];
        $dpAmount = $result['dpAmount'];
        $monthsToPayNow = $result['monthsToPayNow'];
        $grandTotal = $result['grandTotal'];

        // Generate Midtrans Snap Token jika memilih Midtrans
        if ($request->payment_method === 'midtrans') {
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            if ($scheme === 'dp') {
                $items = [
                    [
                        'id' => 'DP-' . $room->id,
                        'price' => (int) $dpAmount,
                        'quantity' => 1,
                        'name' => substr('DP 10% ' . $room->kost->name . ' (' . $room->room_name . ')', 0, 50),
                    ]
                ];
            } else {
                $items = [
                    [
                        'id' => (string) $room->id,
                        'price' => (int) $room->price_per_month,
                        'quantity' => (int) $monthsToPayNow,
                        'name' => substr('Sewa ' . $room->kost->name . ' (' . $room->room_name . ')', 0, 50),
                    ]
                ];
            }

            // Tambahkan rincian Platform Fee ke Midtrans
            if ($platformFee > 0) {
                $items[] = [
                    'id' => 'FEE-PLT',
                    'price' => 5000,
                    'quantity' => 1,
                    'name' => 'Biaya Penanganan Platform',
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $booking->booking_code,
                    'gross_amount' => (int) $grandTotal,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '08123456789',
                ],
                'item_details' => $items,
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                $booking->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                return redirect('/tenant/dashboard')->with('error', 'Midtrans Error: ' . $e->getMessage());
            }
        }

        return redirect('/tenant/dashboard')->with('success', 'Pengajuan sewa berhasil dibuat! Silakan lanjutkan pembayaran di bawah.');
    }

    public function markAsPaid($id)
    {
        $booking = Booking::where('id', $id)->where('tenant_id', Auth::id())->firstOrFail();

        if ($booking->payment_scheme === 'dp') {
            $booking->update([
                'payment_status' => 'paid',
                'is_dp_paid' => true,
                'paid_months' => 0, // Sisa 90% bulan ke-1 masih perlu dilunasi saat check-in
            ]);
        } else {
            $booking->update([
                'payment_status' => 'paid',
                'paid_months' => $booking->payment_scheme === 'monthly' ? 1 : $booking->duration_months,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Status pembayaran berhasil diperbarui.'
        ]);
    }

    public function confirmCheckIn($id)
{
    try {
        DB::transaction(function () use ($id) {
            $booking = Booking::with('room.kost.owner')
                ->where('id', $id)
                ->where('tenant_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->payment_status !== 'paid') {
                throw new \RuntimeException('Booking ini belum dibayar.');
            }

            if ($booking->payout_status === 'released') {
                throw new \RuntimeException('Dana untuk booking ini sudah dilepaskan ke pemilik kost.');
            }

            // Nominal bersih milik owner = total bayar penyewa dikurangi biaya platform Rp5.000
            $ownerNetAmount = max(0, (int) $booking->total_price - (int) $booking->platform_fee);

            $owner = $booking->room->kost->owner()->lockForUpdate()->firstOrFail();
            $owner->increment('available_balance', $ownerNetAmount);

            $booking->update([
                'payout_status' => 'released',
                'checked_in_at' => now(),
            ]);
        });
    } catch (\RuntimeException $e) {
        return back()->with('error', $e->getMessage());
    }

    return back()->with('success', 'Check-in dikonfirmasi! Dana sewa telah dilepaskan ke saldo pemilik kost.');
}

public function requestCheckout(Request $request, $id)
{
    $request->validate([
        'checkout_date' => 'required|date|after_or_equal:today',
        'checkout_reason' => 'nullable|string|max:500',
    ]);

    $booking = Booking::where('id', $id)
        ->where('tenant_id', auth()->id())
        ->where('status', 'approved')
        ->firstOrFail();

    $booking->update([
        'status' => 'checkout_requested',
        'checkout_date' => $request->checkout_date,
        'checkout_reason' => $request->checkout_reason,
    ]);

    return back()->with('success', 'Pengajuan check-out berhasil dikirim ke pemilik kost. Silakan koordinasi serah terima kunci.');
}

public function submitRefundAccount(Request $request, $id)
{
    $request->validate([
        'refund_bank_name'      => 'required|string|max:50',
        'refund_account_number' => 'required|string|max:50',
        'refund_account_name'   => 'required|string|max:100',
    ], [
        'refund_bank_name.required'      => 'Pilih atau isi nama bank / e-wallet.',
        'refund_account_number.required' => 'Nomor rekening / e-wallet wajib diisi.',
        'refund_account_name.required'   => 'Nama pemilik rekening wajib diisi.',
    ]);

    $booking = Booking::where('id', $id)
        ->where('tenant_id', auth()->id())
        ->where('status', 'rejected')
        ->where('payment_status', 'refund_pending')
        ->first();

    if (!$booking) {
        return back()->with('error', 'Data booking refund tidak ditemukan atau sudah diproses.');
    }

    $booking->update([
        'refund_bank_name'      => trim($request->refund_bank_name),
        'refund_account_number' => trim($request->refund_account_number),
        'refund_account_name'   => trim($request->refund_account_name),
    ]);

    return back()->with('success', 'Data rekening refund berhasil disimpan! Tim Admin Homiekost akan segera memproses pengembalian dana kamu.');
}
}