<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * POST /api/payments
     * Deducts the requested amount from user's wallets sequentially.
     * If one wallet is insufficient, continues deducting from the next.
     */
    public function makePayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $amount = (float) $request->amount;
        $userId = $request->user()->id;

        // Get all wallets ordered by id (first created first)
        $wallets = Wallet::where('user_id', $userId)
            ->where('balance', '>', 0)
            ->orderBy('id')
            ->get();

        // Calculate total balance
        $totalBalance = $wallets->sum('balance');

        if ($totalBalance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient wallet balance. Total available: ₹' . number_format($totalBalance, 2) . ', Required: ₹' . number_format($amount, 2),
            ], 422);
        }

        $remaining = $amount;
        $deductions = [];

        DB::transaction(function () use ($wallets, &$remaining, &$deductions, $userId) {
            foreach ($wallets as $wallet) {
                if ($remaining <= 0) break;

                $deduct = min($wallet->balance, $remaining);
                $wallet->decrement('balance', $deduct);
                $remaining -= $deduct;

                // Record transaction
                Transaction::create([
                    'user_id'     => $userId,
                    'wallet_id'   => $wallet->id,
                    'amount'      => $deduct,
                    'type'        => 'debit',
                    'description' => 'Payment deducted',
                ]);

                $deductions[] = [
                    'wallet_name' => $wallet->wallet_name,
                    'deducted'    => $deduct,
                    'remaining'   => $wallet->fresh()->balance,
                ];
            }
        });

        return response()->json([
            'success'    => true,
            'message'    => 'Payment of ₹' . number_format($amount, 2) . ' processed successfully.',
            'deductions' => $deductions,
        ]);
    }
}
