<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    //index
    public function index(Request $request)
    {
        $transactions = Transaction::with('wallet')->where('user_id', $request->user()->id)->get();



        return response()->json([
            'success' => true,
            'message' => 'Transactions retrieved successfully',
            'data' => $transactions->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'wallet_name' => $transaction->wallet->wallet_name,
                    'amount' => $transaction->amount,
                    'type' => $transaction->type,
                    'description' => $transaction->description,
                    'created_at' => $transaction->created_at,
                ];
            }),
        ]);
    }
}
