<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\FrontendController;
use Illuminate\Auth\Events\Login;


// login route
Route::get('/', [FrontendController::class, 'login'])->name('login');
// register route
Route::get('/register', [FrontendController::class, 'register'])->name('register');

// dashboard route
Route::get('/dashboard', [FrontendController::class, 'dashboard'])->name('dashboard');
// wallet route
Route::get('/wallets/create', [FrontendController::class, 'wallets'])->name('wallets.create');

//payment route
Route::get('/payment', [FrontendController::class, 'payment'])->name('payment.make');

// transaction route
Route::get('/transactions', [FrontendController::class, 'transactions'])->name('transaction.view');

// logout route
Route::post('/logout', [FrontendController::class, 'logout'])->name('logout');
