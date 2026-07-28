<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    // login
    public function login()
    {
        return view('auth.login');
    }

    // register
    public function register()
    {
        return view('auth.register');
    }

    // dashboard
    public function dashboard()
    {
        return view('wallet.dashboard');
    }

    // create wallet
    public function wallets()
    {
        return view('wallet.create');   
    }

    // payment
    public function payment()
    {
        return view('wallet.payment');
    }

    // transactions
    public function transactions()
    {
        return view('wallet.transactions');
    }
    
    // logout
    public function logout(Request $request)
    {
        return view('auth.logout');
    }

}
