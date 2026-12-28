<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Properti
        $allKosts = Kost::with(['owner', 'rooms'])->latest()->get();
        $totalKosts = $allKosts->count();
        $pendingKosts = $allKosts->where('is_verified', false)->values();
        $verifiedKosts = $allKosts->where('is_verified', true)->values();
        $pendingCount = $pendingKosts->count();

        // Statistik Pengguna
        $allUsers = User::withCount('kosts')->latest()->get();
        $totalUsers = $allUsers->count();
        $totalOwners = $allUsers->where('role', 'owner')->count();
        $totalTenants = $allUsers->where('role', 'tenant')->count();
        $recentUsers = $allUsers->take(5);

        // Statistik Booking & Pendapatan Fee Platform (Rp5.000 per transaksi Midtrans lunas)
        $allBookings = Booking::with(['tenant', 'room.kost'])->latest()->get();
        $totalBookings = $allBookings->count();
        $dpBookingsCount = $allBookings->where('payment_scheme', 'dp')->count();
        $platformRevenue = $allBookings->where('payment_status', 'paid')->sum('platform_fee');

        $refundBookings = $allBookings
            ->where('status', 'rejected')
            ->where('payment_status', 'refund_pending')
            ->values();

        // Statistik Langganan Paket Mitra (Pro / Enterprise Ads)
        $subscriptions = collect();
        $subscriptionRevenue = 0;
        if (class_exists(\App\Models\Subscription::class)) {
            $subscriptions = \App\Models\Subscription::with('user')->latest()->get();
            $subscriptionRevenue = $subscriptions
                ->whereIn('status', ['paid', 'active', 'success'])
                ->sum('amount');
        }

        // Estimasi jika harga langganan disimpan di kolom berbeda (fallback aman)
        $totalPlatformIncome = $platformRevenue + $subscriptionRevenue;

        return view('pages.dashboards.admin', compact(
            'allKosts',
            'totalKosts',
            'pendingKosts',
            'verifiedKosts',
            'pendingCount',
            'allUsers',
            'totalUsers',
            'totalOwners',
            'totalTenants',
            'recentUsers',
            'allBookings',
            'totalBookings',
            'dpBookingsCount',
            'platformRevenue',
            'subscriptions',
            'subscriptionRevenue',
            'totalPlatformIncome',
            'refundBookings'
        ));
    }

    public function verifyKost($id)
    {
        $kost = Kost::findOrFail($id);
        $kost->update(['is_verified' => true]);

        return back()->with('success', "Properti '{$kost->name}' berhasil diverifikasi dan resmi tayang di publik!");
    }

    public function rejectKost($id)
    {
        $kost = Kost::findOrFail($id);
        $kostName = $kost->name;
        $kost->delete();

        return back()->with('success', "Properti '{$kostName}' telah ditolak dan dihapus dari sistem.");
    }
}