<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\walletController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\PaymentController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('wallets',[walletController::class,'store']);
    Route::get('wallets',[walletController::class,'index']);

    // wallet credit
    Route::post('wallets/{id}/credit', [walletController::class, 'creditWallet']);

    // payment
    Route::post('payments', [PaymentController::class, 'makePayment']);

    Route::get('transaction',[TransactionController::class,'index']);
});
