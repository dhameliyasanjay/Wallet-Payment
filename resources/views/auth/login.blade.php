@extends('layouts.app')
@section('title', 'Login — WalletPay')
@section('no-navbar', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">💳</div>
            <div class="logo-text">Wallet<span>Pay</span></div>
        </div>
        <h1 class="auth-title">Welcome back</h1>
        <p class="auth-subtitle">Sign in to manage your wallets & payments</p>

        <form id="login-form" onsubmit="loginUser(event)">
            @csrf
            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email" autofocus>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required autocomplete="current-password">
            </div>

            <div id="login-error" style="display:none; background:var(--danger-light); color:var(--danger); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px;"></div>

            <button type="submit" class="btn-primary-custom w-100" id="login-btn" style="width:100%; justify-content:center;">
                <span id="login-btn-text"><i class="bi bi-box-arrow-in-right"></i> Sign In</span>
                <span id="login-btn-loading" style="display:none;"><span class="spinner"></span> Signing in...</span>
            </button>
        </form>

        <div class="auth-link">
            Don't have an account? <a href="{{ route('register') }}">Create one</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // If already logged in, go to dashboard
    if (localStorage.getItem('access_token')) {
        window.location.href = '{{ route("dashboard") }}';
    }

    async function loginUser(event) {
        event.preventDefault();
        const btn = document.getElementById('login-btn');
        const errorDiv = document.getElementById('login-error');
        errorDiv.style.display = 'none';
        document.getElementById('login-btn-text').style.display = 'none';
        document.getElementById('login-btn-loading').style.display = 'inline-flex';
        btn.disabled = true;

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ email, password }),
            });

            const result = await response.json();

            if (result.success && result.access_token) {
                localStorage.setItem('access_token', result.access_token);
                window.location.href = '{{ route("dashboard") }}';
            } else {
                errorDiv.textContent = result.message || 'Invalid email or password.';
                errorDiv.style.display = 'block';
            }
        } catch (error) {
            errorDiv.textContent = 'Network error. Please try again.';
            errorDiv.style.display = 'block';
        } finally {
            document.getElementById('login-btn-text').style.display = 'inline-flex';
            document.getElementById('login-btn-loading').style.display = 'none';
            btn.disabled = false;
        }
    }
</script>
@endsection
