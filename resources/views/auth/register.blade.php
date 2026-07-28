@extends('layouts.app')
@section('title', 'Register — WalletPay')
@section('no-navbar', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">💳</div>
            <div class="logo-text">Wallet<span>Pay</span></div>
        </div>
        <h1 class="auth-title">Create your account</h1>
        <p class="auth-subtitle">Get started with WalletPay in seconds</p>

        <form id="register-form" onsubmit="registerUser(event)">
            @csrf
            <div class="form-field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required autocomplete="name" autofocus>
            </div>
            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Min 8 characters" required autocomplete="new-password">
            </div>

            <div id="register-error" style="display:none; background:var(--danger-light); color:var(--danger); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px;"></div>

            <button type="submit" class="btn-primary-custom" id="register-btn" style="width:100%; justify-content:center;">
                <span id="register-btn-text"><i class="bi bi-person-plus"></i> Create Account</span>
                <span id="register-btn-loading" style="display:none;"><span class="spinner"></span> Creating...</span>
            </button>
        </form>

        <div class="auth-link">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    if (localStorage.getItem('access_token')) {
        window.location.href = '{{ route("dashboard") }}';
    }

    async function registerUser(event) {
        event.preventDefault();
        const btn = document.getElementById('register-btn');
        const errorDiv = document.getElementById('register-error');
        errorDiv.style.display = 'none';
        document.getElementById('register-btn-text').style.display = 'none';
        document.getElementById('register-btn-loading').style.display = 'inline-flex';
        btn.disabled = true;

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const response = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ name, email, password }),
            });

            const result = await response.json();

            if (result.success && result.access_token) {
                localStorage.setItem('access_token', result.access_token);
                showToast('Account created successfully! Welcome 🎉', 'success');
                setTimeout(() => { window.location.href = '{{ route("dashboard") }}'; }, 500);
            } else {
                let msg = result.message || 'Registration failed.';
                if (result.errors) {
                    msg = Object.values(result.errors).flat().join(' ');
                }
                errorDiv.textContent = msg;
                errorDiv.style.display = 'block';
            }
        } catch (error) {
            errorDiv.textContent = 'Network error. Please try again.';
            errorDiv.style.display = 'block';
        } finally {
            document.getElementById('register-btn-text').style.display = 'inline-flex';
            document.getElementById('register-btn-loading').style.display = 'none';
            btn.disabled = false;
        }
    }
</script>
@endsection
