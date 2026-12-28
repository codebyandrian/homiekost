<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    public function verifyBank($id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);

        if (!$owner->bank_name || !$owner->account_number || !$owner->account_holder_name) {
            return back()->with('error', 'Data rekening owner belum lengkap.');
        }

        $owner->update(['is_bank_verified' => true]);

        return back()->with('success', "Rekening {$owner->bank_name} milik {$owner->name} berhasil diverifikasi!");
    }

    public function rejectBank($id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);
        $owner->update(['is_bank_verified' => false]);

        return back()->with('success', "Status verifikasi rekening {$owner->name} telah dicabut/ditolak.");
    }

    public function completeWithdrawal(Request $request, $id)
    {
        $request->validate([
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $withdrawal = Withdrawal::lockForUpdate()->findOrFail($id);

                if ($withdrawal->status !== 'pending') {
                    throw new \RuntimeException('Pengajuan penarikan ini sudah diproses sebelumnya.');
                }

                $proofPath = null;
                if ($request->hasFile('proof_image')) {
                    $proofPath = $request->file('proof_image')->store('withdrawals/proofs', 'public');
                }

                $withdrawal->update([
                    'status' => 'completed',
                    'proof_image' => $proofPath,
                    'admin_notes' => $request->admin_notes,
                    'processed_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pencairan dana berhasil diselesaikan!');
    }

    public function rejectWithdrawal(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $withdrawal = Withdrawal::lockForUpdate()->findOrFail($id);

                if ($withdrawal->status !== 'pending') {
                    throw new \RuntimeException('Pengajuan penarikan ini sudah diproses sebelumnya.');
                }

                // Kembalikan saldo ke available_balance milik Owner
                $owner = User::lockForUpdate()->findOrFail($withdrawal->user_id);
                $owner->increment('available_balance', (int) $withdrawal->amount);

                $withdrawal->update([
                    'status' => 'rejected',
                    'admin_notes' => $request->admin_notes ?? 'Ditolak oleh Admin. Saldo telah dikembalikan.',
                    'processed_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan ditolak dan saldo berhasil dikembalikan ke Owner.');
    }

public function markRefunded(Request $request, $id)
    {
        $request->validate([
            'refund_proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $booking = \App\Models\Booking::where('id', $id)
            ->where('status', 'rejected')
            ->where('payment_status', 'refund_pending')
            ->first();

        if (!$booking) {
            return back()->with('error', 'Data antrean refund tidak ditemukan atau sudah diproses.');
        }

        $proofPath = null;
        if ($request->hasFile('refund_proof_image')) {
            $proofPath = $request->file('refund_proof_image')->store('refunds/proofs', 'public');
        }

        $booking->update([
            'payment_status'     => 'refunded',
            'payout_status'      => 'refunded',
            'refunded_at'        => now(),
            'refund_proof_image' => $proofPath,
        ]);

        return back()->with('success', "Refund untuk kode {$booking->booking_code} berhasil ditandai selesai!");
    }
}