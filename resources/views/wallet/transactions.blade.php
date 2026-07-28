@extends('layouts.app')
@section('title', 'Transactions — WalletPay')

@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title">Transaction History</h1>
            <p class="page-subtitle">View all your wallet transactions with search, filter and pagination</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-outline-custom">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--accent-light); color:var(--accent);">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="stat-label">Total</div>
                    <div class="stat-value" id="stat-total">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--success-light); color:var(--success);">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Credits</div>
                    <div class="stat-value" id="stat-credits">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--danger-light); color:var(--danger);">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Debits</div>
                    <div class="stat-value" id="stat-debits">—</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--warning-light); color:var(--warning);">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="stat-label">Net Flow</div>
                    <div class="stat-value" id="stat-net">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="glass-card">
        <div style="padding:16px 20px; border-bottom:1px solid var(--border-color);">
            <div class="filter-bar">
                <input type="text" id="search-input" placeholder="🔍  Search by wallet, description..." oninput="applyFilters()">
                <select id="type-filter" onchange="applyFilters()" style="min-width:160px;">
                    <option value="">All Types</option>
                    <option value="credit">Credit Only</option>
                    <option value="debit">Debit Only</option>
                </select>
                <button class="btn-outline-custom" onclick="clearFilters()" style="white-space:nowrap;">
                    <i class="bi bi-x-circle"></i> Clear
                </button>
            </div>
            <div id="filter-info" style="font-size:12.5px; color:var(--text-muted); margin-top:4px;"></div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Wallet Name</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody id="txn-tbody">
                    <tr class="loading-row"><td colspan="6"><span class="spinner"></span> Loading transactions...</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-bar" id="pagination-bar" style="display:none;">
            <div class="pagination-info" id="pagination-info"></div>
            <div class="pagination-controls" id="pagination-controls"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const PER_PAGE = 10;
    let allTransactions = [];
    let filteredTransactions = [];
    let currentPage = 1;

    document.addEventListener('DOMContentLoaded', loadTransactions);

    async function loadTransactions() {
        try {
            const res = await fetch('/api/transaction', { headers: authHeaders() });
            if (res.status === 401) {
                localStorage.removeItem('access_token');
                window.location.href = '{{ route("login") }}';
                return;
            }
            const data = await res.json();
            allTransactions = data.data || [];
            filteredTransactions = [...allTransactions];
            computeStats(allTransactions);
            applyFilters();
        } catch(e) {
            document.getElementById('txn-tbody').innerHTML =
                '<tr><td colspan="6" style="text-align:center; color:var(--danger); padding:40px;"><i class="bi bi-exclamation-triangle"></i> Failed to load transactions</td></tr>';
        }
    }

    function computeStats(txns) {
        let credits = 0, debits = 0;
        txns.forEach(t => {
            if (t.type === 'credit') credits += parseFloat(t.amount) || 0;
            else debits += parseFloat(t.amount) || 0;
        });
        document.getElementById('stat-total').textContent = txns.length;
        document.getElementById('stat-credits').textContent = '₹' + credits.toFixed(2);
        document.getElementById('stat-debits').textContent = '₹' + debits.toFixed(2);
        const net = credits - debits;
        const netEl = document.getElementById('stat-net');
        netEl.textContent = (net >= 0 ? '+' : '') + '₹' + net.toFixed(2);
        netEl.style.color = net >= 0 ? 'var(--success)' : 'var(--danger)';
    }

    function applyFilters() {
        const search = document.getElementById('search-input').value.toLowerCase().trim();
        const typeFilter = document.getElementById('type-filter').value;

        filteredTransactions = allTransactions.filter(t => {
            const matchSearch = !search
                || (t.wallet_name && t.wallet_name.toLowerCase().includes(search))
                || (t.description && t.description.toLowerCase().includes(search));
            const matchType = !typeFilter || t.type === typeFilter;
            return matchSearch && matchType;
        });

        currentPage = 1;
        renderPage();

        const info = document.getElementById('filter-info');
        if (search || typeFilter) {
            info.textContent = `Showing ${filteredTransactions.length} of ${allTransactions.length} transactions`;
        } else {
            info.textContent = '';
        }
    }

    function clearFilters() {
        document.getElementById('search-input').value = '';
        document.getElementById('type-filter').value = '';
        applyFilters();
    }

    function renderPage() {
        const tbody = document.getElementById('txn-tbody');
        const totalPages = Math.max(1, Math.ceil(filteredTransactions.length / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * PER_PAGE;
        const end = start + PER_PAGE;
        const pageTxns = filteredTransactions.slice(start, end);

        if (pageTxns.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-receipt"></i>
                            <h5>No transactions found</h5>
                            <p>Try adjusting your search or filter.</p>
                        </div>
                    </td>
                </tr>`;
            document.getElementById('pagination-bar').style.display = 'none';
            return;
        }

        tbody.innerHTML = pageTxns.map((t, i) => `
            <tr>
                <td style="color:var(--text-muted); font-size:12px;">${start + i + 1}</td>
                <td>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <div style="width:30px; height:30px; background:var(--accent-light); border-radius:6px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-wallet2" style="color:var(--accent); font-size:13px;"></i>
                        </div>
                        <span style="font-weight:600;">${escHtml(t.wallet_name || '—')}</span>
                    </div>
                </td>
                <td style="color:var(--text-secondary); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${escHtml(t.description || '')}">${escHtml(t.description || '—')}</td>
                <td>
                    ${t.type === 'credit'
                        ? '<span class="badge-credit"><i class="bi bi-arrow-down"></i> Credit</span>'
                        : '<span class="badge-debit"><i class="bi bi-arrow-up"></i> Debit</span>'}
                </td>
                <td style="font-weight:700; color:${t.type === 'credit' ? 'var(--success)' : 'var(--danger)'};">
                    ${t.type === 'credit' ? '+' : '-'}₹${parseFloat(t.amount).toFixed(2)}
                </td>
                <td style="color:var(--text-secondary); font-size:12.5px; white-space:nowrap;">${formatDate(t.created_at)}</td>
            </tr>
        `).join('');

        // Pagination bar
        const bar = document.getElementById('pagination-bar');
        const infoEl = document.getElementById('pagination-info');
        const controlsEl = document.getElementById('pagination-controls');

        if (filteredTransactions.length > PER_PAGE) {
            bar.style.display = 'flex';
            infoEl.textContent = `Showing ${start + 1}–${Math.min(end, filteredTransactions.length)} of ${filteredTransactions.length}`;

            let pages = '';
            // Prev
            pages += `<button class="page-btn" onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;

            // Page numbers (show up to 7 around current)
            let from = Math.max(1, currentPage - 3);
            let to = Math.min(totalPages, currentPage + 3);
            if (from > 1) pages += `<button class="page-btn" onclick="goToPage(1)">1</button>${from > 2 ? '<span style="color:var(--text-muted);padding:0 4px;">…</span>' : ''}`;
            for (let p = from; p <= to; p++) {
                pages += `<button class="page-btn${p === currentPage ? ' active' : ''}" onclick="goToPage(${p})">${p}</button>`;
            }
            if (to < totalPages) pages += `${to < totalPages - 1 ? '<span style="color:var(--text-muted);padding:0 4px;">…</span>' : ''}<button class="page-btn" onclick="goToPage(${totalPages})">${totalPages}</button>`;
            // Next
            pages += `<button class="page-btn" onclick="goToPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>›</button>`;

            controlsEl.innerHTML = pages;
        } else {
            bar.style.display = filteredTransactions.length > 0 ? 'flex' : 'none';
            if (filteredTransactions.length > 0) {
                infoEl.textContent = `${filteredTransactions.length} transaction${filteredTransactions.length > 1 ? 's' : ''}`;
                controlsEl.innerHTML = '';
            }
        }
    }

    function goToPage(page) {
        const totalPages = Math.max(1, Math.ceil(filteredTransactions.length / PER_PAGE));
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderPage();
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
</script>
@endsection
