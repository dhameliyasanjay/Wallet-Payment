@extends('layouts.app')
@section('title', 'Dashboard — WalletPay')

@section('content')
<div class="page-wrapper">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Your Wallets</h1>
            <p class="page-subtitle">Manage your wallets, track balances, and perform quick actions.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('wallets.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> New Wallet
            </a>
            <a href="{{ route('payment.make') }}" class="btn-success-custom">
                <i class="bi bi-send"></i> Make Payment
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--accent-light); color:var(--accent);">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="stat-label">Total Wallets</div>
                    <div class="stat-value" id="totalWallets">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--success-light); color:var(--success);">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <div>
                    <div class="stat-label">Total Balance</div>
                    <div class="stat-value" id="totalBalance">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--info-light); color:var(--info);">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Total Credits</div>
                    <div class="stat-value" id="totalCredits">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--danger-light); color:var(--danger);">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Total Debits</div>
                    <div class="stat-value" id="totalDebits">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallets Grid -->
    <div id="wallets-loading" style="text-align:center; padding:60px 0; color:var(--text-muted);">
        <span class="spinner"></span> Loading wallets...
    </div>
    <div id="wallets-empty" style="display:none;">
        <div class="empty-state">
            <i class="bi bi-wallet2"></i>
            <h5>No wallets yet</h5>
            <p>Create your first wallet to get started!</p>
            <a href="{{ route('wallets.create') }}" class="btn-primary-custom" style="margin-top:16px; display:inline-flex;">
                <i class="bi bi-plus-lg"></i> Create Wallet
            </a>
        </div>
    </div>
    <div class="row g-3" id="wallets-grid"></div>

    <!-- Recent Transactions -->
    <div class="glass-card mt-4">
        <div style="padding:20px 24px; border-bottom:1px solid var(--border-color); display:flex; align-items:center; justify-content:space-between;">
            <div>
                <div style="font-size:16px; font-weight:700;">Recent Transactions</div>
                <div style="font-size:13px; color:var(--text-secondary); margin-top:2px;">Last 5 transactions across all wallets</div>
            </div>
            <a href="{{ route('transaction.view') }}" class="btn-outline-custom" style="font-size:13px;">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Wallet</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="recent-transactions-body">
                    <tr class="loading-row"><td colspan="5"><span class="spinner"></span> Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Credit Wallet Modal -->
<div class="modal-overlay" id="creditModal">
    <div class="modal-box">
        <div class="modal-header-custom">
            <div class="modal-title-custom">💰 Credit Wallet</div>
            <button class="modal-close" onclick="closeCreditModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <p style="font-size:13.5px; color:var(--text-secondary); margin-bottom:20px;">
            Adding funds to: <strong id="credit-wallet-name" style="color:var(--text-primary);"></strong>
        </p>
        <div class="form-field">
            <label>Amount (₹)</label>
            <input type="number" id="credit-amount" placeholder="Enter amount to credit" min="1" step="0.01">
        </div>
        <div id="credit-error" style="display:none; background:var(--danger-light); color:var(--danger); border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px;"></div>
        <div style="display:flex; gap:10px; justify-content:flex-end;">
            <button class="btn-outline-custom" onclick="closeCreditModal()">Cancel</button>
            <button class="btn-success-custom" onclick="submitCredit()" id="credit-submit-btn">
                <i class="bi bi-plus-circle"></i> Credit
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentCreditWalletId = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadWallets();
        loadRecentTransactions();
        loadStats();
    });

    async function loadWallets() {
        try {
            const res = await fetch('/api/wallets', { headers: authHeaders() });
            if (res.status === 401) { handleUnauth(); return; }
            const data = await res.json();
            renderWallets(data.data || []);
        } catch (e) {
            document.getElementById('wallets-loading').innerHTML = '<span style="color:var(--danger)"><i class="bi bi-exclamation-circle"></i> Failed to load wallets</span>';
        }
    }

    function renderWallets(wallets) {
        const loading = document.getElementById('wallets-loading');
        const empty = document.getElementById('wallets-empty');
        const grid = document.getElementById('wallets-grid');

        loading.style.display = 'none';

        if (wallets.length === 0) {
            empty.style.display = 'block';
            return;
        }

        let total = 0;
        wallets.forEach(w => { total += parseFloat(w.balance) || 0; });

        document.getElementById('totalWallets').textContent = wallets.length;
        document.getElementById('totalBalance').textContent = '₹' + total.toFixed(2);

        grid.innerHTML = wallets.map(w => `
            <div class="col-md-6 col-lg-4">
                <div class="wallet-card">
                    <div class="wallet-icon"><i class="bi bi-wallet2"></i></div>
                    <div class="wallet-name">${escHtml(w.wallet_name)}</div>
                    <div class="wallet-balance"><span>₹</span>${parseFloat(w.balance).toFixed(2)}</div>
                    <div class="wallet-card-actions">
                        <button class="btn-success-custom" style="flex:1; justify-content:center; padding:8px 12px; font-size:12.5px;" onclick="openCreditModal(${w.id}, '${escHtml(w.wallet_name)}')">
                            <i class="bi bi-plus-circle"></i> Credit
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    async function loadStats() {
        try {
            const res = await fetch('/api/transaction', { headers: authHeaders() });
            if (!res.ok) return;
            const data = await res.json();
            const txns = data.data || [];
            let credits = 0, debits = 0;
            txns.forEach(t => {
                if (t.type === 'credit') credits += parseFloat(t.amount) || 0;
                else debits += parseFloat(t.amount) || 0;
            });
            document.getElementById('totalCredits').textContent = '₹' + credits.toFixed(2);
            document.getElementById('totalDebits').textContent = '₹' + debits.toFixed(2);
        } catch(e) {}
    }

    async function loadRecentTransactions() {
        const tbody = document.getElementById('recent-transactions-body');
        try {
            const res = await fetch('/api/transaction', { headers: authHeaders() });
            if (res.status === 401) { handleUnauth(); return; }
            const data = await res.json();
            const txns = (data.data || []).slice(0, 5);
            if (txns.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:32px;">No transactions yet</td></tr>';
                return;
            }
            tbody.innerHTML = txns.map(t => `
                <tr>
                    <td><span style="font-weight:600;">${escHtml(t.wallet_name || '—')}</span></td>
                    <td style="color:var(--text-secondary);">${escHtml(t.description || '—')}</td>
                    <td>${t.type === 'credit'
                        ? '<span class="badge-credit"><i class="bi bi-arrow-down"></i> Credit</span>'
                        : '<span class="badge-debit"><i class="bi bi-arrow-up"></i> Debit</span>'}</td>
                    <td style="font-weight:700; color:${t.type === 'credit' ? 'var(--success)' : 'var(--danger)'};">
                        ${t.type === 'credit' ? '+' : '-'}₹${parseFloat(t.amount).toFixed(2)}
                    </td>
                    <td style="color:var(--text-secondary);">${formatDate(t.created_at)}</td>
                </tr>
            `).join('');
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:var(--danger); padding:32px;"><i class="bi bi-exclamation-circle"></i> Error loading transactions</td></tr>';
        }
    }

    function openCreditModal(walletId, walletName) {
        currentCreditWalletId = walletId;
        document.getElementById('credit-wallet-name').textContent = walletName;
        document.getElementById('credit-amount').value = '';
        document.getElementById('credit-error').style.display = 'none';
        document.getElementById('creditModal').classList.add('show');
    }

    function closeCreditModal() {
        document.getElementById('creditModal').classList.remove('show');
        currentCreditWalletId = null;
    }

    async function submitCredit() {
        const amount = parseFloat(document.getElementById('credit-amount').value);
        const errorDiv = document.getElementById('credit-error');
        errorDiv.style.display = 'none';

        if (!amount || amount <= 0) {
            errorDiv.textContent = 'Please enter a valid amount greater than 0.';
            errorDiv.style.display = 'block';
            return;
        }

        const btn = document.getElementById('credit-submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Processing...';

        try {
            const res = await fetch(`/api/wallets/${currentCreditWalletId}/credit`, {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ amount })
            });
            const data = await res.json();
            if (data.success) {
                closeCreditModal();
                showToast('Wallet credited successfully! 💰', 'success');
                setTimeout(() => { loadWallets(); loadStats(); loadRecentTransactions(); }, 300);
            } else {
                errorDiv.textContent = data.message || 'Failed to credit wallet.';
                errorDiv.style.display = 'block';
            }
        } catch (e) {
            errorDiv.textContent = 'Network error. Please try again.';
            errorDiv.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-plus-circle"></i> Credit';
        }
    }

    function handleUnauth() {
        localStorage.removeItem('access_token');
        window.location.href = '{{ route("login") }}';
    }

    function formatDate(dateStr) {
        if (!dateStr) return '—';
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' })
             + ' ' + d.toLocaleTimeString('en-IN', { hour:'2-digit', minute:'2-digit' });
    }

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // Close modal on backdrop click
    document.getElementById('creditModal').addEventListener('click', function(e) {
        if (e.target === this) closeCreditModal();
    });
</script>
@endsection
