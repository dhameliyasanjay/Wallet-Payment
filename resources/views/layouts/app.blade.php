<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WalletPay — Wallet Management')</title>
    <meta name="description" content="WalletPay — Manage your wallets, payments and transactions seamlessly.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-primary: #0d0f1a;
            --bg-secondary: #13162a;
            --bg-card: #181c2f;
            --bg-card-hover: #1e2340;
            --border-color: rgba(255,255,255,0.07);
            --accent: #6366f1;
            --accent-hover: #4f52d6;
            --accent-light: rgba(99,102,241,0.15);
            --success: #10b981;
            --success-light: rgba(16,185,129,0.15);
            --danger: #ef4444;
            --danger-light: rgba(239,68,68,0.12);
            --warning: #f59e0b;
            --warning-light: rgba(245,158,11,0.12);
            --info: #3b82f6;
            --info-light: rgba(59,130,246,0.12);
            --text-primary: #f0f0ff;
            --text-secondary: #8b8fa8;
            --text-muted: #5c6182;
            --gradient-accent: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --shadow-card: 0 4px 24px rgba(0,0,0,0.3);
            --shadow-glow: 0 0 30px rgba(99,102,241,0.2);
            --radius: 14px;
            --radius-sm: 8px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── Navbar ── */
        .app-navbar {
            background: rgba(13,15,26,0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }
        .navbar-brand-logo .logo-icon {
            width: 36px;
            height: 36px;
            background: var(--gradient-accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 14px rgba(99,102,241,0.4);
        }
        .navbar-brand-logo span { color: var(--accent); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0 0 0 auto;
            padding: 0;
        }
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: var(--accent-light);
            color: var(--text-primary);
        }
        .nav-links a.active { color: #a5b4fc; }
        .btn-logout-nav {
            background: var(--danger-light);
            color: var(--danger) !important;
            border: none;
            cursor: pointer;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .btn-logout-nav:hover { background: rgba(239,68,68,0.2); }

        /* ── Page Wrapper ── */
        .page-wrapper {
            padding: 32px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── Cards ── */
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-glow); }
        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .stat-label { font-size: 12px; color: var(--text-secondary); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--text-primary); margin-top: 2px; }

        /* ── Buttons ── */
        .btn-primary-custom {
            background: var(--gradient-accent);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
            text-decoration: none;
        }
        .btn-primary-custom:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

        .btn-success-custom {
            background: var(--gradient-success);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
            text-decoration: none;
        }
        .btn-success-custom:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

        .btn-outline-custom {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-outline-custom:hover { background: var(--bg-card-hover); color: var(--text-primary); border-color: rgba(255,255,255,0.15); }

        /* ── Table ── */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .custom-table thead th {
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }
        .custom-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background 0.15s;
        }
        .custom-table tbody tr:last-child { border-bottom: none; }
        .custom-table tbody tr:hover { background: var(--bg-card-hover); }
        .custom-table td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: var(--text-primary);
            vertical-align: middle;
        }

        /* ── Badges ── */
        .badge-credit {
            background: var(--success-light);
            color: var(--success);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-debit {
            background: var(--danger-light);
            color: var(--danger);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ── Form Controls ── */
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }
        .form-field label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
        }
        .form-field input, .form-field select {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
        }
        .form-field input:focus, .form-field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }
        .form-field select option { background: var(--bg-card); color: var(--text-primary); }
        .form-field input::placeholder { color: var(--text-muted); }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .page-title { font-size: 22px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; }
        .page-subtitle { font-size: 13.5px; color: var(--text-secondary); }

        /* ── Search & Filter Bar ── */
        .filter-bar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .filter-bar input, .filter-bar select {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 9px 14px;
            color: var(--text-primary);
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        .filter-bar input:focus, .filter-bar select:focus {
            border-color: var(--accent);
        }
        .filter-bar select option { background: var(--bg-card); }
        .filter-bar input { flex: 1; min-width: 200px; }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 48px; margin-bottom: 16px; display: block; opacity: 0.4; }
        .empty-state h5 { font-size: 16px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
        .empty-state p { font-size: 13.5px; }

        /* ── Pagination ── */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }
        .pagination-info { font-size: 13px; color: var(--text-secondary); }
        .pagination-controls { display: flex; gap: 6px; }
        .page-btn {
            background: var(--bg-card-hover);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Inter', sans-serif;
        }
        .page-btn:hover { background: var(--accent-light); color: var(--text-primary); border-color: var(--accent); }
        .page-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); }
        .page-btn:disabled { opacity: 0.4; cursor: not-allowed; }

        /* ── Toast ── */
        .toast-container-custom {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast-custom {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            color: var(--text-primary);
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            animation: slideIn 0.3s ease;
            min-width: 280px;
            max-width: 380px;
        }
        .toast-custom.success { border-left: 3px solid var(--success); }
        .toast-custom.error { border-left: 3px solid var(--danger); }
        .toast-custom.warning { border-left: 3px solid var(--warning); }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }

        /* ── Loading Spinner ── */
        .loading-row td {
            padding: 48px;
            text-align: center;
            color: var(--text-muted);
        }
        .spinner {
            display: inline-block;
            width: 24px; height: 24px;
            border: 2px solid var(--border-color);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            margin-right: 10px;
            vertical-align: middle;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Auth Pages ── */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(ellipse at 30% 20%, rgba(99,102,241,0.12) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 80%, rgba(139,92,246,0.08) 0%, transparent 60%),
                        var(--bg-primary);
            padding: 40px 20px;
        }
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .auth-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
            justify-content: center;
        }
        .auth-logo .logo-icon {
            width: 48px; height: 48px;
            background: var(--gradient-accent);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            box-shadow: 0 6px 20px rgba(99,102,241,0.45);
        }
        .auth-logo .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }
        .auth-logo .logo-text span { color: var(--accent); }
        .auth-title {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .auth-subtitle {
            text-align: center;
            font-size: 13.5px;
            color: var(--text-secondary);
            margin-bottom: 32px;
        }
        .auth-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }
        .auth-link a { color: var(--accent); text-decoration: none; font-weight: 500; }
        .auth-link a:hover { text-decoration: underline; }

        /* ── Credit Wallet Modal ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: modalIn 0.25s ease;
        }
        @keyframes modalIn { from { transform: scale(0.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .modal-title-custom { font-size: 18px; font-weight: 700; }
        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 20px;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
        }
        .modal-close:hover { color: var(--text-primary); background: var(--bg-card-hover); }

        /* ── Wallet Card ── */
        .wallet-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 22px 24px;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .wallet-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
            border-color: rgba(99,102,241,0.3);
        }
        .wallet-card .wallet-icon {
            width: 44px; height: 44px;
            background: var(--accent-light);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            color: var(--accent);
            margin-bottom: 14px;
        }
        .wallet-card .wallet-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .wallet-card .wallet-balance {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 16px;
        }
        .wallet-card .wallet-balance span {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-right: 4px;
        }
        .wallet-card-actions {
            display: flex;
            gap: 8px;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .page-wrapper { padding: 20px 16px; }
            .app-navbar { padding: 0 16px; }
            .auth-card { padding: 32px 24px; }
            .nav-links { gap: 2px; }
            .nav-links a { padding: 7px 10px; font-size: 12.5px; }
        }
        @media (max-width: 576px) {
            .nav-links .nav-text { display: none; }
            .btn-logout-nav .nav-text { display: none; }
        }
    </style>
    @yield('styles')
</head>
<body>

@hasSection('no-navbar')
@else
<nav class="app-navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand-logo">
        <div class="logo-icon">💳</div>
        Wallet<span>Pay</span>
    </a>
    <ul class="nav-links">
        <li>
            <a href="{{ route('dashboard') }}" id="nav-dashboard" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('wallets.create') }}" id="nav-create" class="{{ request()->routeIs('wallets.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                <span class="nav-text">New Wallet</span>
            </a>
        </li>
        <li>
            <a href="{{ route('payment.make') }}" id="nav-payment" class="{{ request()->routeIs('payment.make') ? 'active' : '' }}">
                <i class="bi bi-send"></i>
                <span class="nav-text">Payment</span>
            </a>
        </li>
        <li>
            <a href="{{ route('transaction.view') }}" id="nav-transactions" class="{{ request()->routeIs('transaction.view') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span class="nav-text">Transactions</span>
            </a>
        </li>
        <li>
            <button class="btn-logout-nav" onclick="logoutUser()">
                <i class="bi bi-box-arrow-right"></i>
                <span class="nav-text">Logout</span>
            </button>
        </li>
    </ul>
</nav>
@endif

<div id="toast-container" class="toast-container-custom"></div>

<div id="app">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ── Global Utilities ──────────────────────────────────────────────
    function getToken() {
        return localStorage.getItem('access_token');
    }

    function authHeaders() {
        return {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + getToken(),
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        };
    }

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const icons = { success: '✅', error: '❌', warning: '⚠️' };
        toast.className = 'toast-custom ' + type;
        toast.innerHTML = `<span>${icons[type] || '💬'}</span><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    function logoutUser() {
        if (!confirm('Are you sure you want to logout?')) return;
        fetch('{{ route("logout") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).finally(() => {
            localStorage.removeItem('access_token');
            window.location.href = '{{ route("login") }}';
        });
    }

    // Redirect to login if no token on protected pages
    @unless(request()->routeIs('login') || request()->routeIs('register'))
    document.addEventListener('DOMContentLoaded', function() {
        if (!getToken()) {
            window.location.href = '{{ route("login") }}';
        }
    });
    @endunless
</script>

@yield('scripts')
</body>
</html>
