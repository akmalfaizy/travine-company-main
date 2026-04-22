<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Travine.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            background: var(--bg-alt);
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-main);
            border-right: 1px solid var(--glass-border);
            padding: 32px 20px;
            display: flex;
            flex-direction: column;
            gap: 40px;
            position: fixed;
            height: 100vh;
        }
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
        }
        .admin-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 32px;
            backdrop-filter: blur(10px);
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-weight: 500;
            transition: var(--transition);
        }
        .admin-nav-link:hover, .admin-nav-link.active {
            background: rgba(20, 184, 166, 0.1);
            color: var(--teal);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }
        .admin-table th {
            text-align: left;
            padding: 16px;
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid var(--glass-border);
            vertical-align: middle;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            background: var(--input-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-primary);
            transition: var(--transition);
        }
        .form-control:focus {
            border-color: var(--teal);
            outline: none;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
        }
        .admin-btn {
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .admin-btn--primary {
            background: var(--teal);
            color: #fff;
        }
        .admin-btn--danger {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        .admin-btn--danger:hover {
            background: #ef4444;
            color: #fff;
        }
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar span { display: none; }
            .admin-main { margin-left: 80px; padding: 20px; }
            .navbar__logo-text { display: none; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="navbar__logo">
            <svg class="navbar__logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18" stroke="url(#logoGrad)" stroke-width="2.5" fill="none"/>
                <path d="M12 26 L20 12 L28 26 Z" fill="url(#logoGrad)" opacity="0.9"/>
                <defs>
                    <linearGradient id="logoGrad" x1="0" y1="0" x2="40" y2="40">
                        <stop offset="0%" stop-color="#14B8A6"/>
                        <stop offset="100%" stop-color="#0F2A52"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="navbar__logo-text">Travine<span class="navbar__logo-dot">.admin</span></span>
        </div>
        <nav style="display: flex; flex-direction: column; gap: 8px;">
            <a href="{{ route('admin.portfolios.index') }}" class="admin-nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Portfolios</span>
            </a>
            <a href="/" class="admin-nav-link" target="_blank">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>View Site</span>
            </a>
        </nav>
    </aside>

    <main class="admin-main">
        @if(session('success'))
            <div class="admin-card" style="background: rgba(20, 184, 166, 0.1); border-color: var(--teal); margin-bottom: 24px; padding: 16px;">
                <p style="color: var(--teal); font-weight: 600;">{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
