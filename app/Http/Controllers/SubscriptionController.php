<?php

namespace App\Http\Controllers;

use Midtrans\Transaction;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'package_type' => ['required', 'in:starter,pro,enterprise'],
        ]);

        $user = Auth::user();

        // Tentukan harga berdasarkan paket
        $prices = [
            'starter' => 0,
            'pro' => 99000,
            'enterprise' => 249000,
        ];

        $packageNames = [
            'starter' => 'Paket Starter (Uji Coba)',
            'pro' => 'Paket Pro (Best Seller)',
            'enterprise' => 'Paket Enterprise Ads',
        ];

        $amount = $prices[$request->package_type];
        $orderCode = 'SUB-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // Jika memilih paket Starter (Rp0 / Gratis)
        if ($amount === 0) {
            Subscription::create([
                'user_id' => $user->id,
                'order_code' => $orderCode,
                'package_type' => 'starter',
                'amount' => 0,
                'payment_status' => 'paid',
                'paid_at' => now(),
                'expires_at' => now()->addDays(30),
            ]);

            $user->update([
                'package_type' => 'starter',
                'package_expires_at' => now()->addDays(30),
            ]);

            return back()->with('success', 'Selamat! Paket Starter (Gratis 30 Hari) kamu berhasil diaktifkan.');
        }

        // Jika memilih paket berbayar (Pro / Enterprise)
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'order_code' => $orderCode,
            'package_type' => $request->package_type,
            'amount' => $amount,
            'payment_status' => 'unpaid',
        ]);

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'transaction_details' => [
                'order_id' => $subscription->order_code,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'PKG-' . strtoupper($request->package_type),
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => $packageNames[$request->package_type],
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $subscription->update(['snap_token' => $snapToken]);

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
                'subscription_id' => $subscription->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Midtrans Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function markAsPaid($id)
    {
        $subscription = Subscription::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $subscription->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'expires_at' => now()->addDays(30),
        ]);

        Auth::user()->update([
            'package_type' => $subscription->package_type,
            'package_expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Paket langganan berhasil diaktifkan!'
        ]);
    }

    public function syncLatestSubscription()
{
    $user = Auth::user();
    $latestSub = Subscription::where('user_id', $user->id)
        ->where('payment_status', 'unpaid')
        ->latest()
        ->first();

    if (!$latestSub) {
        return back()->with('error', 'Tidak ada transaksi langganan tertunda.');
    }

    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');

    try {
        $status = Transaction::status($latestSub->order_code);
        $txStatus = $status->transaction_status ?? '';

        if (in_array($txStatus, ['settlement', 'capture'])) {
            $latestSub->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'expires_at' => now()->addDays(30),
            ]);

            $user->update([
                'package_type' => $latestSub->package_type,
                'package_expires_at' => now()->addDays(30),
            ]);

            return back()->with('success', 'Pembayaran terkonfirmasi! Paket ' . strtoupper($latestSub->package_type) . ' sekarang aktif.');
        }

        return back()->with('error', 'Status pembayaran di Midtrans masih: ' . strtoupper($txStatus));
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal mengecek status ke Midtrans: ' . $e->getMessage());
    }
}
}