@extends('layouts.app')
@section('title', 'Make Payment — WalletPay')

@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title">Make Payment</h1>
            <p class="page-subtitle">Payments are auto-deducted from your wallets in order of priority</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-outline-custom">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <!-- Payment Form -->
        <div class="col-lg-6">
            <div class="glass-card" style="padding:32px;">
                <h2 style="font-size:16px; font-weight:700; margin-bottom:24px; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-send" style="color:var(--accent);"></i> Payment Details
                </h2>
                <form id="payment-form" onsubmit="makePayment(event)">
                    @csrf
                    <div class="form-field">
                        <label for="pay-amount">Payment Amount (₹)</label>
                        <input type="number" id="pay-amount" name="amount" placeholder="Enter amount to pay" min="1" step="0.01" required>
                    </div>

                    <div id="payment-error" style="display:none; background:var(--danger-light); color:var(--danger); border-radius:8px; padding:12px 16px; font-size:13px; margin-bottom:16px;"></div>
                    <div id="payment-success" style="display:none; background:var(--success-light); color:var(--success); border-radius:8px; padding:12px 16px; font-size:13px; margin-bottom:16px;"></div>

                    <button type="submit" class="btn-success-custom" id="pay-btn" style="width:100%; justify-content:center;">
                        <span id="pay-btn-text"><i class="bi bi-send-fill"></i> Process Payment</span>
                        <span id="pay-btn-loading" style="display:none;"><span class="spinner"></span> Processing...</span>
                    </button>
                </form>
            </div>

            <!-- Business Logic Info -->
            <div class="glass-card mt-3" style="padding:24px;">
                <div style="font-size:13px; font-weight:700; color:var(--text-primary); margin-bottom:12px;">
                    <i class="bi bi-info-circle" style="color:var(--info); margin-right:6px;"></i> How Payment Works
                </div>
                <ul style="list-style:none; padding:0; display:flex; flex-direction:column; gap:10px;">
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-1-circle-fill" style="color:var(--accent); flex-shrink:0;"></i>
                        <span style="font-size:13px; color:var(--text-secondary);">Payment is automatically deducted from your wallets one by one.</span>
                    </li>
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-2-circle-fill" style="color:var(--accent); flex-shrink:0;"></i>
                        <span style="font-size:13px; color:var(--text-secondary);">If one wallet runs out, the remaining amount is deducted from the next wallet.</span>
                    </li>
                    <li style="display:flex; gap:10px; align-items:flex-start;">
                        <i class="bi bi-3-circle-fill" style="color:var(--accent); flex-shrink:0;"></i>
                        <span style="font-size:13px; color:var(--text-secondary);">If total balance is insufficient, the payment will be rejected.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Wallet Balances -->
        <div class="col-lg-6">
            <div class="glass-card" style="padding:24px;">
                <div style="font-size:15px; font-weight:700; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-wallet2" style="color:var(--accent);"></i> Your Wallet Balances
                </div>
                <div id="wallets-loading-pay" style="text-align:center; padding:30px; color:var(--text-muted);">
                    <span class="spinner"></span> Loading...
                </div>
                <div id="wallets-list-pay"></div>
                <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border-color); display:flex; justify-content:space-between;">
                    <span style="font-size:13.5px; font-weight:600; color:var(--text-secondary);">Total Available</span>
                    <span style="font-size:16px; font-weight:800; color:var(--success);" id="total-available">—</span>
                </div>
            </div>

            <!-- Deduction Breakdown (shown after payment) -->
            <div class="glass-card mt-3" id="deduction-breakdown" style="display:none; padding:24px;">
                <div style="font-size:14px; font-weight:700; margin-bottom:16px; color:var(--success);">
                    <i class="bi bi-check-circle-fill"></i> Payment Breakdown
                </div>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Wallet</th>
                            <th>Deducted</th>
                            <th>Remaining</th>
                        </tr>
                    </thead>
                    <tbody id="breakdown-body"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let walletsData = [];

    document.addEventListener('DOMContentLoaded', loadWalletsForPayment);

    async function loadWalletsForPayment() {
        try {
            const res = await fetch('/api/wallets', { headers: authHeaders() });
            if (res.status === 401) { localStorage.removeItem('access_token'); window.location.href = '{{ route("login") }}'; return; }
            const data = await res.json();
            walletsData = data.data || [];
            renderWalletsForPayment(walletsData);
        } catch(e) {
            document.getElementById('wallets-loading-pay').innerHTML = '<span style="color:var(--danger);">Failed to load wallets</span>';
        }
    }

    function renderWalletsForPayment(wallets) {
        const container = document.getElementById('wallets-list-pay');
        document.getElementById('wallets-loading-pay').style.display = 'none';

        if (wallets.length === 0) {
            container.innerHTML = '<div style="text-align:center; color:var(--text-muted); padding:20px;">No wallets found. <a href="{{ route("wallets.create") }}" style="color:var(--accent);">Create one</a></div>';
            document.getElementById('total-available').textContent = '₹0.00';
            return;
        }

        let total = 0;
        wallets.forEach(w => { total += parseFloat(w.balance) || 0; });
        document.getElementById('total-available').textContent = '₹' + total.toFixed(2);

        container.innerHTML = wallets.map((w, i) => `
            <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 0; border-bottom:1px solid var(--border-color); ${i === wallets.length - 1 ? 'border-bottom:none;' : ''}">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:var(--accent-light); border-radius:8px; display:flex; align-items:center; justify-content:center; color:var(--accent);">
                        <i class="bi bi-wallet2" style="font-size:16px;"></i>
                    </div>
                    <span style="font-size:13.5px; font-weight:600;" id="wallet-name-${w.id}">${escHtml(w.wallet_name)}</span>
                </div>
                <span style="font-size:15px; font-weight:700; color:var(--success);" id="wallet-bal-${w.id}">₹${parseFloat(w.balance).toFixed(2)}</span>
            </div>
        `).join('');
    }

    async function makePayment(event) {
        event.preventDefault();
        const amount = parseFloat(document.getElementById('pay-amount').value);
        const errorDiv = document.getElementById('payment-error');
        const successDiv = document.getElementById('payment-success');
        const breakdown = document.getElementById('deduction-breakdown');
        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';
        breakdown.style.display = 'none';

        if (!amount || amount <= 0) {
            errorDiv.textContent = 'Please enter a valid amount greater than 0.';
            errorDiv.style.display = 'block';
            return;
        }

        const btn = document.getElementById('pay-btn');
        btn.disabled = true;
        document.getElementById('pay-btn-text').style.display = 'none';
        document.getElementById('pay-btn-loading').style.display = 'inline-flex';

        try {
            const res = await fetch('/api/payments', {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ amount })
            });

            if (res.status === 401) {
                localStorage.removeItem('access_token');
                window.location.href = '{{ route("login") }}';
                return;
            }

            const data = await res.json();

            if (data.success) {
                successDiv.textContent = data.message || 'Payment processed successfully!';
                successDiv.style.display = 'block';
                showToast('Payment of ₹' + amount.toFixed(2) + ' processed! 🎉', 'success');

                // Show breakdown if available
                if (data.deductions && data.deductions.length > 0) {
                    document.getElementById('breakdown-body').innerHTML = data.deductions.map(d => `
                        <tr>
                            <td style="font-weight:600;">${escHtml(d.wallet_name)}</td>
                            <td style="color:var(--danger); font-weight:600;">-₹${parseFloat(d.deducted).toFixed(2)}</td>
                            <td style="color:var(--success);">₹${parseFloat(d.remaining).toFixed(2)}</td>
                        </tr>
                    `).join('');
                    breakdown.style.display = 'block';
                }

                // Reload wallets after payment
                setTimeout(() => loadWalletsForPayment(), 400);
                document.getElementById('pay-amount').value = '';
            } else {
                errorDiv.textContent = data.message || 'Payment failed. Please check your wallet balances.';
                errorDiv.style.display = 'block';
                showToast(data.message || 'Payment failed.', 'error');
            }
        } catch(e) {
            errorDiv.textContent = 'Network error. Please try again.';
            errorDiv.style.display = 'block';
        } finally {
            btn.disabled = false;
            document.getElementById('pay-btn-text').style.display = 'inline-flex';
            document.getElementById('pay-btn-loading').style.display = 'none';
        }
    }

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
</script>
@endsection
