<?php

use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Owner\WalletController as OwnerWalletController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\Owner\BookingController as OwnerBookingController;
use App\Http\Controllers\Owner\KostController as OwnerKostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Tenant\BookingController as TenantBookingController;
use App\Http\Controllers\TenantFeatureController;
use App\Models\Kost;
use Illuminate\Support\Facades\Route;

// Landing Page (Prioritas Enterprise Ads & Pro)
Route::get('/', function () {
    $baseQuery = Kost::with(['rooms', 'owner'])
        ->join('users', 'kosts.owner_id', '=', 'users.id')
        ->where('kosts.is_verified', true)
        ->select('kosts.*');

    // 1. Khusus Banner Rekomendasi Utama (Paket Enterprise Ads Aktif)
    $spotlightKosts = (clone $baseQuery)
        ->where('users.package_type', 'enterprise')
        ->where(function ($q) {
            $q->whereNull('users.package_expires_at')
              ->orWhere('users.package_expires_at', '>', now());
        })
        ->latest('kosts.created_at')
        ->take(3)
        ->get();

    // 2. Rekomendasi Kost Populer (Urutan Prioritas: Enterprise -> Pro -> Starter)
    $featuredKosts = (clone $baseQuery)
        ->orderByRaw("CASE 
            WHEN users.package_type = 'enterprise' AND (users.package_expires_at IS NULL OR users.package_expires_at > NOW()) THEN 3 
            WHEN users.package_type = 'pro' AND (users.package_expires_at IS NULL OR users.package_expires_at > NOW()) THEN 2 
            ELSE 1 
        END DESC")
        ->latest('kosts.created_at')
        ->take(6)
        ->get();

    return view('pages.landing.index', compact('spotlightKosts', 'featuredKosts'));
});

// Pencarian & Detail Kost Publik
Route::get('/search', [KostController::class, 'search']);
Route::get('/kost/{slug}', [KostController::class, 'show']);

// Halaman Paket Kemitraan
Route::get('/pricing', function () {
    return view('pages.pricing');
});

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected Profile & Subscription Routes (All Auth Users)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'edit']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    Route::post('/pricing/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::post('/pricing/subscriptions/{id}/mark-as-paid', [SubscriptionController::class, 'markAsPaid']);
    Route::post('/pricing/subscriptions/sync', [SubscriptionController::class, 'syncLatestSubscription']);
});

// Protected Dashboard Routes for Tenant
Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::get('/tenant/dashboard', [TenantFeatureController::class, 'index']);
    Route::post('/kost/{roomId}/book', [TenantBookingController::class, 'store']);
    Route::post('/tenant/bookings/{id}/mark-as-paid', [TenantBookingController::class, 'markAsPaid']);
    Route::post('/tenant/complaints', [TenantFeatureController::class, 'storeComplaint']);
    Route::post('/tenant/bookings/{id}/renew', [TenantFeatureController::class, 'renewBooking']);
    Route::get('/tenant/bookings/{id}/invoice', [TenantFeatureController::class, 'showInvoice']);
    Route::post('/tenant/wishlists/{kostId}/toggle', [TenantFeatureController::class, 'toggleWishlist']);
    Route::post('/bookings/{bookingId}/review', [ReviewController::class, 'store']);
    Route::post('/tenant/bookings/{id}/confirm-checkin', [TenantBookingController::class, 'confirmCheckIn']);

    Route::post('/kost/{id}/survey', [\App\Http\Controllers\TenantFeatureController::class, 'storeSurvey'])
    ->name('kost.survey.store');

    Route::post('/tenant/bookings/{id}/request-checkout', [App\Http\Controllers\Tenant\BookingController::class, 'requestCheckout'])
    ->name('tenant.bookings.request-checkout');

    Route::post('/tenant/bookings/{id}/refund-account', [TenantBookingController::class, 'submitRefundAccount'])
    ->name('tenant.bookings.refund-account');
});

// Protected Dashboard Routes for Owner
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', [OwnerBookingController::class, 'index']);
    Route::post('/owner/bookings/{id}/approve', [OwnerBookingController::class, 'approve']);
    Route::post('/owner/bookings/{id}/reject', [OwnerBookingController::class, 'reject']);
    Route::post('/owner/bookings/{id}/mark-installment-paid', [OwnerBookingController::class, 'markInstallmentPaid']);
    Route::post('/owner/bookings/{id}/confirm-checkout', [OwnerBookingController::class, 'confirmCheckout'])
        ->name('owner.bookings.confirm-checkout');

    // Penanganan Komplain, Survei, & Pengumuman Kost
    Route::post('/owner/complaints/{id}/respond', [OwnerBookingController::class, 'respondComplaint']);
    Route::post('/owner/surveys/{id}/status', [OwnerBookingController::class, 'updateSurveyStatus']);
    Route::post('/owner/announcements', [OwnerBookingController::class, 'storeAnnouncement']);
    Route::delete('/owner/announcements/{id}', [OwnerBookingController::class, 'destroyAnnouncement']);

    // Laporan Pengeluaran Operasional
    Route::post('/owner/expenses', [OwnerBookingController::class, 'storeExpense']);
    Route::delete('/owner/expenses/{id}', [OwnerBookingController::class, 'destroyExpense']);

    // CRUD Kost Properti
    Route::get('/owner/kosts', [OwnerKostController::class, 'index']);
    Route::get('/owner/kosts/create', [OwnerKostController::class, 'create']);
    Route::post('/owner/kosts', [OwnerKostController::class, 'store']);
    Route::get('/owner/kosts/{id}/edit', [OwnerKostController::class, 'edit']);
    Route::put('/owner/kosts/{id}', [OwnerKostController::class, 'update']);
    Route::delete('/owner/kosts/{id}', [OwnerKostController::class, 'destroy']);

    Route::get('/owner/kosts/{kost}/units', [\App\Http\Controllers\Owner\RoomUnitController::class, 'index'])->name('owner.kosts.units');
    Route::post('/owner/kosts/{kost}/units/generate', [\App\Http\Controllers\Owner\RoomUnitController::class, 'generate'])->name('owner.kosts.units.generate');
    Route::put('/owner/units/{unit}', [\App\Http\Controllers\Owner\RoomUnitController::class, 'update'])->name('owner.units.update');
    Route::delete('/owner/units/{unit}', [\App\Http\Controllers\Owner\RoomUnitController::class, 'destroy'])->name('owner.units.destroy');

    Route::post('/owner/bank-account', [OwnerWalletController::class, 'updateBank']);
    Route::post('/owner/withdrawals', [OwnerWalletController::class, 'requestWithdrawal']);
    
});

// Protected Dashboard Routes for Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
    Route::post('/admin/kosts/{id}/verify', [AdminDashboardController::class, 'verifyKost']);
    Route::delete('/admin/kosts/{id}/reject', [AdminDashboardController::class, 'rejectKost']);

    // Verifikasi Rekening Owner
    Route::post('/admin/owners/{id}/verify-bank', [AdminPayoutController::class, 'verifyBank']);
    Route::post('/admin/owners/{id}/reject-bank', [AdminPayoutController::class, 'rejectBank']);

    // Proses Pencairan Withdraw
    Route::post('/admin/withdrawals/{id}/complete', [AdminPayoutController::class, 'completeWithdrawal']);
    Route::post('/admin/withdrawals/{id}/reject', [AdminPayoutController::class, 'rejectWithdrawal']);

    Route::post('/admin/bookings/{id}/mark-refunded', [\App\Http\Controllers\Admin\PayoutController::class, 'markRefunded'])
    ->name('admin.bookings.mark-refunded');
});