<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} | Construction Software</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --page: #f5f7fb;
            --surface: rgba(255, 255, 255, 1);
            --surface-strong: #ffffff;
            --topbar: #07090d;
            --line: #dbe3ee;
            --accent: #ff7a1a;
            --accent-soft: #ffb174;
            --ink: #101418;
            --muted: #677282;
            --topbar-text: rgba(255, 255, 255, 0.78);
            --topbar-active: rgba(255, 122, 26, 0.14);
            font-family: 'Roboto', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--page);
            color: var(--ink);
            font-size: 14px;
        }

        .dashboard-shell {
            min-height: 100vh;
            display: block;
        }

        .main-panel {
            display: grid;
            grid-template-rows: auto 1fr auto;
            min-width: 0;
        }

        .topbar-shell {
            position: sticky;
            top: 0;
            z-index: 80;
            padding: 0;
        }

        .topbar-frame {
            background: var(--topbar);
            color: #ffffff;
            border-radius: 0;
            border: 0;
            box-shadow: 0 2px 18px rgba(15, 23, 42, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 18px 46px;
        }

        .brand {
            display: flex;
            align-items: center;
            flex: 0 0 180px;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.1rem;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .topbar-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1 1 auto;
            min-width: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .topbar-nav::-webkit-scrollbar {
            display: none;
        }

        .topbar-shell .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
            flex: 0 0 180px;
        }

        .topbar-shell .topbar-link,
        .user-chip {
            padding: 10px 13px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.06);
            font-size: 0.9rem;
        }

        .topbar-shell .topbar-link {
            color: #fff7eb;
            text-decoration: none;
            font-weight: 700;
        }

        .user-chip {
            color: #fff7eb;
            font-weight: 700;
        }

        .logout-form button {
            border: 0;
            border-radius: 12px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .nav-list,
        .sub-nav {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-list {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .nav-link,
        .dropdown-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0 10px;
            border-radius: 0;
            color: var(--topbar-text);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            border-bottom: 3px solid transparent;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .nav-link:hover,
        .dropdown-label:hover,
        .nav-link.active {
            color: #ffffff;
            border-color: var(--accent);
        }

        details {
            position: relative;
        }

        details[open] {
            z-index: 20;
        }

        summary {
            list-style: none;
            cursor: pointer;
        }

        summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-arrow {
            color: rgba(255, 240, 214, 0.78);
            font-size: 0.82rem;
            font-weight: 800;
        }

        .profile-menu {
            position: relative;
        }

        .profile-summary {
            list-style: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .profile-summary::-webkit-details-marker {
            display: none;
        }

        .profile-menu-card {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            min-width: 220px;
            padding: 14px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: #10151d;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.34);
        }

        .profile-name {
            margin: 0;
            color: #ffffff;
            font-size: 0.96rem;
            font-weight: 700;
        }

        .profile-role {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, 0.68);
            font-size: 0.84rem;
        }

        .profile-menu-divider {
            height: 1px;
            margin: 12px 0;
            background: rgba(255, 255, 255, 0.08);
        }

        .sub-nav {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 220px;
            display: grid;
            gap: 8px;
            padding: 10px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: #10151d;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.34);
        }

        .sub-nav .nav-link {
            display: flex;
            border-radius: 12px;
            padding: 9px 11px;
            font-size: 0.86rem;
            border-bottom: 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0px;
            padding: 15px 0px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 1.28rem;
            font-weight: 500;
        }

        .topbar p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #ffffff;
            color: var(--ink);
            font-weight: 700;
            font-size: 0.88rem;
        }

        .content {
            padding: 12px 46px 96px;
        }

        .content-card h1,
        .content-card h2,
        .content-card h3 {
            font-size: 1.28rem !important;
        }

        .content-card h4 {
            font-size: 1rem !important;
        }

        .content-card p,
        .content-card label,
        .content-card span,
        .content-card a,
        .content-card button,
        .content-card input,
        .content-card select,
        .content-card textarea,
        .content-card th,
        .content-card td {
            font-size: 0.92rem;
        }

        .footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 70;
            padding: 0 46px 18px;
            pointer-events: none;
        }

        .footer-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: #ffffff;
            color: var(--muted);
            font-size: 0.84rem;
            box-shadow: 0 -8px 24px rgba(15, 23, 42, 0.06);
            pointer-events: auto;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .stat {
            padding: 18px;
            border-radius: 20px;
            background: var(--surface-strong);
            border: 1px solid var(--line);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        }

        .header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f2f5f9, #d9e0e8);
            color: #111827;
            font-size: 0.9rem;
            font-weight: 800;
            text-decoration: none;
            overflow: hidden;
            border: 0;
        }

        .profile-logout-button {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.9rem;
            text-align: left;
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .stat strong {
            font-size: 1.6rem;
            line-height: 1;
        }

        @media (max-width: 980px) {
            .topbar-shell,
            .topbar,
            .content,
            .footer {
                padding-left: 18px;
                padding-right: 18px;
            }

            .topbar-shell {
                padding-top: 0;
            }

            .topbar-frame,
            .topbar,
            .footer-card {
                flex-direction: column;
                align-items: stretch;
            }

            .brand,
            .topbar-shell .topbar-actions {
                flex-basis: auto;
            }

            .topbar-nav {
                justify-content: flex-start;
            }

            .nav-list {
                justify-content: flex-start;
                gap: 20px;
            }

            .topbar-shell .topbar-actions {
                justify-content: flex-start;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .topbar-actions {
                width: 100%;
                align-items: stretch;
            }

            .topbar-frame {
                padding: 12px 14px;
            }

            .topbar-nav {
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }

            .topbar-shell .topbar-link,
            .user-chip,
            .logout-form button,
            .status-chip {
                text-align: center;
            }

            .sub-nav {
                position: static;
                margin-top: 8px;
                width: 100%;
            }

            .nav-list {
                gap: 18px;
            }

            .profile-menu-card {
                position: static;
                margin-top: 10px;
                width: 100%;
            }

            .content-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-shell">
        <div class="main-panel">
            <header class="topbar-shell">
                <div class="topbar-frame">
                    @php
                        $user = auth()->user();
                        $designation = $user->designation ?: $user->roleLabel();
                    @endphp

                    <div class="brand">
                        <h1>ConstructPro</h1>
                    </div>

                    <nav class="topbar-nav" aria-label="Dashboard Navigation">
                        <ul class="nav-list">
                            <li>
                                <a href="{{ route('dashboard.index') }}" class="nav-link {{ ($activeNav ?? '') === 'dashboard' ? 'active' : '' }}">
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            @if ($user->isSuperAdmin())
                                <li>
                                    <details {{ in_array($activeNav ?? '', ['users', 'roles', 'permissions'], true) ? 'open' : '' }}>
                                        <summary class="dropdown-label">
                                            <span>Authentication</span>
                                            <span class="dropdown-arrow">+</span>
                                        </summary>
                                        <ul class="sub-nav">
                                            <li>
                                                <a href="{{ route('dashboard.authentication', 'users') }}" class="nav-link {{ ($activeNav ?? '') === 'users' ? 'active' : '' }}">
                                                    <span>Users</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('dashboard.authentication', 'roles') }}" class="nav-link {{ ($activeNav ?? '') === 'roles' ? 'active' : '' }}">
                                                    <span>Roles</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('dashboard.authentication', 'permissions') }}" class="nav-link {{ ($activeNav ?? '') === 'permissions' ? 'active' : '' }}">
                                                    <span>Permission</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </details>
                                </li>
                                <li>
                                    <a href="{{ route('dashboard.engineers') }}" class="nav-link {{ ($activeNav ?? '') === 'engineers' ? 'active' : '' }}">
                                        <span>Engineers</span>
                                    </a>
                                </li>
                            @endif
                            @if ($user->canAccessSection('clients'))
                                <li>
                                    <a href="{{ route('dashboard.clients') }}" class="nav-link {{ ($activeNav ?? '') === 'clients' ? 'active' : '' }}">
                                        <span>Clients</span>
                                    </a>
                                </li>
                            @endif
                            @if ($user->canAccessSection('vendors'))
                                <li>
                                    <a href="{{ route('dashboard.vendors') }}" class="nav-link {{ ($activeNav ?? '') === 'vendors' ? 'active' : '' }}">
                                        <span>Vendors</span>
                                    </a>
                                </li>
                            @endif
                            @if ($user->canAccessSection('projects'))
                                <li>
                                    <a href="{{ route('dashboard.section', 'projects') }}" class="nav-link {{ ($activeNav ?? '') === 'projects' ? 'active' : '' }}">
                                        <span>Projects</span>
                                    </a>
                                </li>
                            @endif
                            @if ($user->canAccessSection('leads'))
                                <li>
                                    <a href="{{ route('dashboard.leads') }}" class="nav-link {{ ($activeNav ?? '') === 'leads' ? 'active' : '' }}">
                                        <span>Leads</span>
                                    </a>
                                </li>
                            @endif
                            @if ($user->canAccessSection('materials'))
                                <li>
                                    <a href="{{ route('dashboard.section', 'materials') }}" class="nav-link {{ ($activeNav ?? '') === 'materials' ? 'active' : '' }}">
                                        <span>Materials</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <div class="topbar-actions">
                        <details class="profile-menu">
                            <summary class="profile-summary" aria-label="Open user menu">
                                <span class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </summary>
                            <div class="profile-menu-card">
                                <p class="profile-name">{{ $user->name }}</p>
                                <p class="profile-role">{{ $designation }}</p>
                                <div class="profile-menu-divider"></div>
                                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="profile-logout-button">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            </header>

            <main class="content">
                <div class="content-card">
                    @yield('content')
                </div>
            </main>

            {{--  <footer class="footer">
                <div class="footer-card">
                    <span>Construction Software Dashboard</span>
                    <span>Built with a shared layout, topbar navigation, and footer.</span>
                </div>
            </footer>  --}}
        </div>
    </div>
</body>
</html>
