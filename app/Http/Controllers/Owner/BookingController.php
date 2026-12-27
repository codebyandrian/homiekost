<?php

namespace App\Http\Controllers\Owner;

use App\Models\KostExpense;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Kost;
use App\Models\KostAnnouncement;
use App\Models\Room;
use App\Mail\BookingApprovedMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
public function index(Request $request)
{
    $ownerId = Auth::id();

    $kosts = Kost::with('rooms')->where('owner_id', $ownerId)->get();
    $kostIds = $kosts->pluck('id');

    // 1. Pengajuan & Riwayat Sewa
    $bookings = Booking::with(['tenant', 'room.kost'])
        ->whereHas('room.kost', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })
        ->latest()
        ->get();

    // 2. Statistik Utama
    $pendingCount = $bookings->where('status', 'pending')->count();
    $totalAvailableRooms = Room::whereIn('kost_id', $kostIds)->sum('available_rooms');
    $totalRevenueEstimate = $bookings->whereIn('status', ['approved', 'active'])->sum('total_price');
    $approvedBookings = $bookings->whereIn('status', ['approved', 'active']);

    // 3. Tiket Komplain Fasilitas dari Penghuni
    $complaints = Complaint::with(['tenant', 'kost', 'room'])
        ->whereIn('kost_id', $kostIds)
        ->latest()
        ->get();

    $openComplaintsCount = $complaints->whereIn('status', ['open', 'in_progress'])->count();

    // 4. Jadwal Survei Lokasi
    $surveys = class_exists(\App\Models\Survey::class)
        ? \App\Models\Survey::with(['tenant', 'kost'])->whereIn('kost_id', $kostIds)->latest()->get()
        : collect();

    // 5. Papan Pengumuman Kost
    $announcements = KostAnnouncement::with('kost')
        ->where('owner_id', $ownerId)
        ->latest()
        ->get();

    // 6. Laporan Keuangan Laba / Rugi per Properti (Executive P&L)
    $periodMode = $request->input('period_mode', 'all'); // 'all' atau 'monthly'
    $selectedMonth = (int) $request->input('month', now()->month);
    $selectedYear = (int) $request->input('year', now()->year);

    $expenses = KostExpense::with('kost')
        ->where('owner_id', $ownerId)
        ->latest('expense_date')
        ->get();

    $propertyFinancials = $kosts->map(function ($kost) use ($bookings, $expenses, $periodMode, $selectedMonth, $selectedYear) {
        $kostBookings = $bookings->filter(function ($b) use ($kost, $periodMode, $selectedMonth, $selectedYear) {
            if ($b->room->kost_id !== $kost->id || !in_array($b->status, ['approved', 'active'])) {
                return false;
            }

            if ($periodMode === 'monthly') {
                $start = \Carbon\Carbon::parse($b->start_date)->startOfMonth();
                $end = \Carbon\Carbon::parse($b->start_date)->addMonths(max(1, $b->duration_months) - 1)->endOfMonth();
                $target = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 15);
                return $target->between($start, $end);
            }

            return true;
        });

        // Pendapatan sewa terealisasi
        $income = $kostBookings->sum(function ($b) use ($periodMode) {
            if ($periodMode === 'monthly') {
                return $b->room->price_per_month ?? 0;
            }
            $paidMonths = $b->paid_months > 0 ? $b->paid_months : ($b->payment_scheme === 'monthly' ? 1 : $b->duration_months);
            return ($b->room->price_per_month ?? 0) * $paidMonths;
        });

        // Pengeluaran operasional properti
        $kostExpenses = $expenses->filter(function ($e) use ($kost, $periodMode, $selectedMonth, $selectedYear) {
            if ($e->kost_id !== $kost->id) {
                return false;
            }
            if ($periodMode === 'monthly') {
                $expDate = \Carbon\Carbon::parse($e->expense_date);
                return $expDate->month === $selectedMonth && $expDate->year === $selectedYear;
            }
            return true;
        });

        $expenseTotal = $kostExpenses->sum('amount');
        $netProfit = $income - $expenseTotal;
        $profitMargin = $income > 0 ? round(($netProfit / $income) * 100, 1) : ($expenseTotal > 0 ? -100 : 0);

        // Hitung okupansi kamar
        $totalRooms = $kost->rooms->sum('total_rooms');
        $availableRooms = $kost->rooms->sum('available_rooms');
        $occupiedRooms = max(0, $totalRooms - $availableRooms);
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        return [
            'kost_id' => $kost->id,
            'kost_name' => $kost->name,
            'city' => $kost->city,
            'total_rooms' => $totalRooms,
            'occupied_rooms' => $occupiedRooms,
            'occupancy_rate' => $occupancyRate,
            'active_tenants' => $kostBookings->count(),
            'income' => $income,
            'expense' => $expenseTotal,
            'net_profit' => $netProfit,
            'profit_margin' => $profitMargin,
            'status' => $netProfit > 0 ? 'profit' : ($netProfit === 0 ? 'bep' : 'loss'),
        ];
    });

    // Filter pengeluaran sesuai mode periode untuk Chart Kategori
    $filteredExpenses = $expenses->filter(function ($e) use ($periodMode, $selectedMonth, $selectedYear) {
        if ($periodMode === 'monthly') {
            $expDate = \Carbon\Carbon::parse($e->expense_date);
            return $expDate->month === $selectedMonth && $expDate->year === $selectedYear;
        }
        return true;
    });

    $expenseByCategory = $filteredExpenses
        ->groupBy('category')
        ->map(fn($items) => $items->sum('amount'));

    $totalPeriodIncome = $propertyFinancials->sum('income');
    $totalPeriodExpense = $propertyFinancials->sum('expense');
    $totalPeriodNet = $totalPeriodIncome - $totalPeriodExpense;
    $overallProfitMargin = $totalPeriodIncome > 0
        ? round(($totalPeriodNet / $totalPeriodIncome) * 100, 1)
        : ($totalPeriodExpense > 0 ? -100 : 0);

    return view('pages.dashboards.owner', compact(
        'kosts',
        'bookings',
        'pendingCount',
        'totalAvailableRooms',
        'totalRevenueEstimate',
        'approvedBookings',
        'complaints',
        'openComplaintsCount',
        'surveys',
        'announcements',
        'expenses',
        'propertyFinancials',
        'periodMode',
        'selectedMonth',
        'selectedYear',
        'expenseByCategory',
        'totalPeriodIncome',
        'totalPeriodExpense',
        'totalPeriodNet',
        'overallProfitMargin'
    ));
}

    public function approve($id)
    {
        $booking = Booking::with(['tenant', 'room.kost'])->findOrFail($id);

        if ($booking->room->kost->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pengajuan sewa ini sudah diproses sebelumnya.');
        }

        if ($booking->room->available_rooms < 1) {
            return back()->with('error', 'Gagal menyetujui, stok kamar sudah habis.');
        }

        $dueDate = Carbon::parse($booking->start_date)->addMonth();

        $booking->update([
            'status' => 'approved',
            'due_date' => $dueDate,
        ]);

        $booking->room->decrement('available_rooms');

        try {
            if ($booking->tenant && $booking->tenant->email) {
                Mail::to($booking->tenant->email)->send(new BookingApprovedMail($booking));
            }
        } catch (\Exception $e) {
            // Abaikan error SMTP lokal
        }

        return back()->with('success', "Pengajuan sewa kode {$booking->booking_code} berhasil disetujui!");
    }

    public function reject($id)
    {
        $booking = Booking::with('room.kost')->findOrFail($id);

        if ($booking->room->kost->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $booking->update(['status' => 'rejected']);

        return back()->with('success', "Pengajuan sewa kode {$booking->booking_code} telah ditolak.");
    }

    // Tanggapi & Update Status Komplain Penyewa
    public function respondComplaint(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
            'owner_response' => 'required|string|max:1000',
        ]);

        $complaint = Complaint::with('kost')->findOrFail($id);

        if ($complaint->kost->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $complaint->update([
            'status' => $request->status,
            'owner_response' => $request->owner_response,
        ]);

        return back()->with('success', "Tanggapan untuk tiket {$complaint->ticket_code} berhasil diperbarui.");
    }

    // Konfirmasi / Tolak Jadwal Survei Lokasi
    public function updateSurveyStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        if (!class_exists(\App\Models\Survey::class)) {
            return back()->with('error', 'Model Survey tidak ditemukan.');
        }

        $survey = \App\Models\Survey::with('kost')->findOrFail($id);

        if ($survey->kost->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $survey->update(['status' => $request->status]);

        $label = $request->status === 'approved' ? 'disetujui' : 'ditolak';
        return back()->with('success', "Jadwal survei lokasi berhasil {$label}.");
    }

    // Terbitkan Pengumuman Kost Baru
    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'type' => 'required|in:info,maintenance,urgent',
            'title' => 'required|string|max:150',
            'content' => 'required|string|max:1000',
        ]);

        $kost = Kost::findOrFail($request->kost_id);
        if ($kost->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        KostAnnouncement::create([
            'kost_id' => $kost->id,
            'owner_id' => Auth::id(),
            'type' => $request->type,
            'title' => $request->title,
            'content' => $request->input('content'),
        ]);

        return back()->with('success', 'Pengumuman berhasil diterbitkan ke papan informasi penghuni!');
    }

    public function destroyAnnouncement($id)
    {
        $ann = KostAnnouncement::findOrFail($id);
        if ($ann->owner_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $ann->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function storeExpense(Request $request)
{
    $request->validate([
        'kost_id' => 'required|exists:kosts,id',
        'category' => 'required|string|max:100',
        'title' => 'required|string|max:150',
        'amount' => 'required|numeric|min:1000',
        'expense_date' => 'required|date',
        'notes' => 'nullable|string|max:500',
    ]);

    $kost = Kost::findOrFail($request->kost_id);
    if ($kost->owner_id !== Auth::id()) {
        abort(403, 'Akses ditolak.');
    }

    KostExpense::create([
        'kost_id' => $kost->id,
        'owner_id' => Auth::id(),
        'category' => $request->input('category'),
        'title' => $request->input('title'),
        'amount' => $request->input('amount'),
        'expense_date' => $request->input('expense_date'),
        'notes' => $request->input('notes'),
    ]);

    return back()->with('success', 'Catatan pengeluaran operasional berhasil ditambahkan ke laporan keuangan.');
}

public function destroyExpense($id)
{
    $expense = KostExpense::findOrFail($id);
    if ($expense->owner_id !== Auth::id()) {
        abort(403, 'Akses ditolak.');
    }

    $expense->delete();
    return back()->with('success', 'Catatan pengeluaran berhasil dihapus.');
}

public function markInstallmentPaid($id)
{
    $booking = Booking::with('room.kost')->findOrFail($id);

    if ($booking->room->kost->owner_id !== Auth::id()) {
        abort(403, 'Akses ditolak.');
    }

    $currentPaid = $booking->paid_months > 0 ? $booking->paid_months : 1;

    if ($currentPaid >= $booking->duration_months) {
        return back()->with('error', 'Seluruh periode sewa untuk penghuni ini sudah lunas.');
    }

    $nextPaid = $currentPaid + 1;
    $nextDueDate = $nextPaid < $booking->duration_months
        ? Carbon::parse($booking->due_date ?? $booking->start_date)->addMonth()
        : null;

    $booking->update([
        'paid_months' => $nextPaid,
        'due_date' => $nextDueDate,
    ]);

    return back()->with('success', "Pembayaran bulan ke-{$nextPaid} untuk {$booking->tenant->name} berhasil dicatat lunas!");
}
}