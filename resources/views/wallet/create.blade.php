@extends('layouts.app')
@section('title', 'Create Wallet — WalletPay')

@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title">Create New Wallet</h1>
            <p class="page-subtitle">Add a new wallet to manage your funds</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-outline-custom">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="glass-card" style="padding:32px;">
                <form id="create-wallet-form" onsubmit="createWallet(event)">
                    @csrf
                    <div class="form-field">
                        <label for="wallet_name">Wallet Name</label>
                        <input type="text" id="wallet_name" name="wallet_name" placeholder="e.g. Main Wallet, Savings, Travel" required>
                    </div>
                    <div class="form-field">
                        <label for="balance">Initial Balance (₹)</label>
                        <input type="number" id="balance" name="balance" placeholder="0.00" min="0" step="0.01" value="0">
                    </div>

                    <div id="create-error" style="display:none; background:var(--danger-light); color:var(--danger); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px;"></div>
                    <div id="create-success" style="display:none; background:var(--success-light); color:var(--success); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px;"></div>

                    <div style="display:flex; gap:12px;">
                        <button type="submit" class="btn-primary-custom" id="create-btn">
                            <span id="create-btn-text"><i class="bi bi-plus-circle"></i> Create Wallet</span>
                            <span id="create-btn-loading" style="display:none;"><span class="spinner"></span> Creating...</span>
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn-outline-custom">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="glass-card" style="padding:28px;">
                <div style="font-size:14px; font-weight:700; margin-bottom:16px; color:var(--text-primary);">
                    <i class="bi bi-lightbulb" style="color:var(--warning); margin-right:8px;"></i> Tips
                </div>
                <ul style="list-style:none; display:flex; flex-direction:column; gap:12px; padding:0;">
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-check-circle-fill" style="color:var(--success); margin-top:2px; flex-shrink:0;"></i>
                        <span style="font-size:13.5px; color:var(--text-secondary);">Give your wallet a meaningful name like <em style="color:var(--text-primary);">Main Wallet</em> or <em style="color:var(--text-primary);">Bonus Wallet</em>.</span>
                    </li>
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-check-circle-fill" style="color:var(--success); margin-top:2px; flex-shrink:0;"></i>
                        <span style="font-size:13.5px; color:var(--text-secondary);">Set an initial balance or leave it at ₹0 — you can credit it later from the dashboard.</span>
                    </li>
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-check-circle-fill" style="color:var(--success); margin-top:2px; flex-shrink:0;"></i>
                        <span style="font-size:13.5px; color:var(--text-secondary);">You can create multiple wallets and payments will deduct from them automatically.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function createWallet(event) {
        event.preventDefault();
        const btn = document.getElementById('create-btn');
        const errorDiv = document.getElementById('create-error');
        const successDiv = document.getElementById('create-success');
        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        document.getElementById('create-btn-text').style.display = 'none';
        document.getElementById('create-btn-loading').style.display = 'inline-flex';
        btn.disabled = true;

        const wallet_name = document.getElementById('wallet_name').value.trim();
        const balance = parseFloat(document.getElementById('balance').value) || 0;

        if (!wallet_name) {
            errorDiv.textContent = 'Wallet name is required.';
            errorDiv.style.display = 'block';
            document.getElementById('create-btn-text').style.display = 'inline-flex';
            document.getElementById('create-btn-loading').style.display = 'none';
            btn.disabled = false;
            return;
        }

        try {
            const res = await fetch('/api/wallets', {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ wallet_name, balance })
            });

            if (res.status === 401) {
                localStorage.removeItem('access_token');
                window.location.href = '{{ route("login") }}';
                return;
            }

            const data = await res.json();

            if (data.success) {
                successDiv.textContent = 'Wallet "' + wallet_name + '" created successfully!';
                successDiv.style.display = 'block';
                showToast('Wallet created successfully! 🎉', 'success');
                document.getElementById('create-wallet-form').reset();
                document.getElementById('balance').value = '0';
                setTimeout(() => { window.location.href = '{{ route("dashboard") }}'; }, 1200);
            } else {
                let msg = data.message || 'Failed to create wallet.';
                if (data.errors) msg = Object.values(data.errors).flat().join(' ');
                errorDiv.textContent = msg;
                errorDiv.style.display = 'block';
            }
        } catch (e) {
            errorDiv.textContent = 'Network error. Please try again.';
            errorDiv.style.display = 'block';
        } finally {
            document.getElementById('create-btn-text').style.display = 'inline-flex';
            document.getElementById('create-btn-loading').style.display = 'none';
            btn.disabled = false;
        }
    }
</script>
@endsection