<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransCallbackController extends Controller
{
    public function handleCallback(Request $request)
    {
        // Konfigurasi Kunci Server Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            // Ambil data notifikasi callback dari Midtrans
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id;
            $fraudStatus = $notif->fraud_status;

            // Cari data booking berdasarkan kode booking (order_id)
            $booking = Booking::where('booking_code', $orderId)->first();

            if (!$booking) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data transaksi booking tidak ditemukan.'
                ], 404);
            }

            $paidMonths = $booking->payment_scheme === 'monthly' ? 1 : $booking->duration_months;

            // Logika Pembaruan Status Pembayaran
            if ($transactionStatus == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        $booking->update(['payment_status' => 'unpaid']);
                    } else {
                        $booking->update([
                            'payment_status' => 'paid',
                            'paid_months' => $paidMonths,
                        ]);
                    }
                }
            } elseif ($transactionStatus == 'settlement') {
                // Pembayaran sukses (QRIS, Virtual Account, Transfer Bank, e-Wallet)
                $booking->update([
                    'payment_status' => 'paid',
                    'paid_months' => $paidMonths,
                ]);
            } elseif ($transactionStatus == 'pending') {
                $booking->update(['payment_status' => 'unpaid']);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                // Pembayaran gagal atau kadaluarsa
                $booking->update(['payment_status' => 'failed']);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Status pembayaran berhasil diperbarui secara otomatis.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}