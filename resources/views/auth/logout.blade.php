@extends('layouts.app')
@section('title', 'Logged Out — WalletPay')
@section('no-navbar', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">
        <div class="auth-logo" style="justify-content:center;">
            <div class="logo-icon">💳</div>
            <div class="logo-text">Wallet<span>Pay</span></div>
        </div>
        <div style="font-size:48px; margin-bottom:16px;">👋</div>
        <h1 class="auth-title">You've been logged out</h1>
        <p class="auth-subtitle">Thank you for using WalletPay. See you again soon!</p>
        <a href="{{ route('login') }}" class="btn-primary-custom" style="margin:0 auto; justify-content:center;">
            <i class="bi bi-box-arrow-in-right"></i> Sign In Again
        </a>
    </div>
</div>
@endsection