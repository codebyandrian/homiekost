<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function updateBank(Request $request)
    {
        $request->validate([
            'bank_name' => ['required', 'string', 'max:50'],
            'account_number' => ['required', 'string', 'max:40'],
            'account_holder_name' => ['required', 'string', 'max:100'],
        ]);

        $user = Auth::user();
        $user->update([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder_name' => $request->account_holder_name,
            // Setiap kali data rekening diubah, wajib diverifikasi ulang oleh Admin
            'is_bank_verified' => false,
        ]);

        return back()->with('success', 'Data rekening berhasil disimpan dan menunggu verifikasi Admin.');
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
        ]);

        $amount = (int) $request->amount;

        try {
            DB::transaction(function () use ($amount) {
                $owner = Auth::user()->newQuery()->lockForUpdate()->findOrFail(Auth::id());

                if (!$owner->is_bank_verified) {
                    throw new \RuntimeException('Rekening pencairan kamu belum diverifikasi oleh Admin.');
                }

                if ($owner->available_balance < $amount) {
                    throw new \RuntimeException('Saldo siap tarik tidak mencukupi.');
                }

                $owner->decrement('available_balance', $amount);

                Withdrawal::create([
                    'user_id' => $owner->id,
                    'amount' => $amount,
                    'bank_name' => $owner->bank_name,
                    'account_number' => $owner->account_number,
                    'account_holder_name' => $owner->account_holder_name,
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan tarik saldo berhasil dikirim! Admin akan memproses transfer ke rekeningmu.');
    }
}