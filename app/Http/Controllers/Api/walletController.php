<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\walletRequest;
use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Http\Requests\CreditWalletRequest;
use App\Models\Transaction;


class walletController extends Controller
{
    // index
    public function index(Request $request)
    {
        // $wallet = $request->user()->wallets()->get();
        $wallet = Wallet::where('user_id', $request->user()->id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Wallets retrieved successfully',
            'data' => $wallet,
        ]);
    }

    // store
    public function store(Request $request)
    {
        $wallet = Wallet::create([
            'user_id' => $request->user()->id,
            'wallet_name' => $request->wallet_name,
            'balance' => $request->balance,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wallet created successfully',
            'data' => $wallet,
        ]);
    }

    //creditWallet
    public function creditWallet(CreditWalletRequest $request, $id)
    {
        $wallet = Wallet::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        $wallet->increment('balance', $request->amount);

        // create transaction
        Transaction::create([
            'user_id' => $request->user()->id,
            'wallet_id' => $wallet->id,
            'amount' => $request->amount,
            'type' => 'credit',
            'description' => 'Wallet credited',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wallet credited successfully',
            'data' => $wallet->fresh(),
        ]);
    }
}
