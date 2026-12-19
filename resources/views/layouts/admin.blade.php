<!DOCTYPE html>
<html lang="fr" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Smart Parking | Control Center')</title>

    {{-- Chargement immédiat du thème choisi (Clair / Sombre) --}}
    <script>
        (function () {
            var theme = localStorage.getItem('smart_parking_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root,
        [data-theme="light"] {
            --bg-app: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-surface-2: #f8fafc;
            --bg-topbar: rgba(255, 255, 255, 0.85);

            --sidebar-bg: #0f172a;
            --sidebar-border: rgba(255, 255, 255, 0.08);
            --sidebar-text: #94a3b8;
            --sidebar-text-hover: #f8fafc;
            --sidebar-hover-bg: rgba(255, 255, 255, 0.06);

            --border-color: rgba(15, 23, 42, 0.08);
            --border-input: #cbd5e1;

            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;

            --brand: #4f46e5;
            --brand-hover: #4338ca;
            --brand-light: #eef2ff;

            --card-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.08);
            --card-shadow-hover: 0 4px 12px rgba(15, 23, 42, 0.06), 0 16px 32px -12px rgba(15, 23, 42, 0.12);

            --icon-blue-bg: #eff6ff;   --icon-blue-fg: #2563eb;
            --icon-cyan-bg: #ecfeff;   --icon-cyan-fg: #0891b2;
            --icon-purple-bg: #eef2ff; --icon-purple-fg: #4f46e5;
            --icon-green-bg: #ecfdf5;  --icon-green-fg: #059669;

            --badge-bg: #ecfdf5;
            --badge-fg: #047857;
            --badge-border: #a7f3d0;

            --sidebar-w: 262px;
            --topbar-h: 68px;
        }

        [data-theme="dark"] {
            --bg-app: #090d16;
            --bg-surface: #111827;
            --bg-surface-2: #0d1320;
            --bg-topbar: rgba(17, 24, 39, 0.82);

            --sidebar-bg: #0b1120;
            --sidebar-border: rgba(255, 255, 255, 0.07);
            --sidebar-text: #94a3b8;
            --sidebar-text-hover: #ffffff;
            --sidebar-hover-bg: rgba(255, 255, 255, 0.06);

            --border-color: rgba(255, 255, 255, 0.08);
            --border-input: #334155;

            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;

            --brand: #6366f1;
            --brand-hover: #4f46e5;
            --brand-light: rgba(99, 102, 241, 0.16);

            --card-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04), 0 8px 24px -10px rgba(0, 0, 0, 0.5);
            --card-shadow-hover: inset 0 1px 0 rgba(255, 255, 255, 0.07), 0 16px 32px -10px rgba(0, 0, 0, 0.65);

            --icon-blue-bg: rgba(59, 130, 246, 0.15);  --icon-blue-fg: #60a5fa;
            --icon-cyan-bg: rgba(6, 182, 212, 0.15);   --icon-cyan-fg: #22d3ee;
            --icon-purple-bg: rgba(99, 102, 241, 0.16); --icon-purple-fg: #818cf8;
            --icon-green-bg: rgba(16, 185, 129, 0.15);  --icon-green-fg: #34d399;

            --badge-bg: rgba(16, 185, 129, 0.15);
            --badge-fg: #34d399;
            --badge-border: rgba(16, 185, 129, 0.3);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-app);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            font-size: 14px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 10px 22px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--sidebar-border);
            text-decoration: none;
            color: #ffffff;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #000000 0%, #2563eb 100%);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.35);
            font-size: 18px;
            color: #ffffff;
        }
          .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .brand small {
            display: block;
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            margin-top: 2px;
        }

        .section-label {
            color: #64748b;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 0 12px;
            margin: 6px 0 10px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar a.nav-link-pro {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 13px;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .sidebar a.nav-link-pro i {
            font-size: 17px;
            opacity: 0.85;
            transition: transform 0.18s ease, opacity 0.18s ease;
        }

        .sidebar a.nav-link-pro:hover {
            color: var(--sidebar-text-hover);
            background: var(--sidebar-hover-bg);
        }

        .sidebar a.nav-link-pro.active {
            color: #ffffff;
            font-weight: 600;
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            box-shadow: 0 4px 14px -2px rgba(79, 70, 229, 0.45);
        }

        .sidebar a.nav-link-pro.active i {
            opacity: 1;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--sidebar-border);
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 13.5px;
            font-weight: 500;
            color: #cbd5e1;
            text-align: left;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.14);
            border-color: rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        /* ================= MAIN & TOPBAR ================= */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            height: var(--topbar-h);
            padding: 0 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-topbar);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background: var(--bg-surface);
            color: var(--text-primary);
            font-size: 18px;
        }

        .topbar h5 {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 0;
            color: var(--text-primary);
        }

        .topbar small {
            display: block;
            color: var(--text-muted);
            font-size: 12px;
        }

        /* THEME SWITCHER */
        .theme-switcher {
            display: inline-flex;
            align-items: center;
            padding: 4px;
            border-radius: 10px;
            background: var(--bg-surface-2);
            border: 1px solid var(--border-color);
            gap: 3px;
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 11px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .theme-btn:hover {
            color: var(--text-primary);
        }

        .theme-btn.active {
            background: var(--bg-surface);
            color: var(--brand);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 6px 5px 14px;
            border-radius: 11px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .admin-role {
            font-size: 11px;
            color: var(--text-muted);
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--brand-light);
            color: var(--brand);
            font-size: 16px;
            font-weight: 700;
        }

        .content {
            padding: 28px 32px 44px;
            width: 100%;
            max-width: 1460px;
            margin: 0 auto;
        }

        /* ================= HERO / WELCOME ================= */
        .welcome {
            padding: 28px 32px;
            border-radius: 16px;
            background:
                radial-gradient(circle at 90% 15%, rgba(99, 102, 241, 0.28), transparent 40%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 30px -12px rgba(15, 23, 42, 0.35);
            margin-bottom: 26px;
            position: relative;
            overflow: hidden;
            color: #ffffff;
        }

        .welcome h2 {
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -0.025em;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .welcome p {
            color: #cbd5e1;
            font-size: 13.5px;
            margin: 0;
            max-width: 640px;
        }

        .welcome-icon {
            position: absolute;
            right: 32px;
            top: 50%;
            transform: translateY(-50%);
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 28px;
            color: #93c5fd;
        }

        /* ================= STAT CARDS ================= */
        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 20px;
        }

        .blue   { background: var(--icon-blue-bg);   color: var(--icon-blue-fg); }
        .cyan   { background: var(--icon-cyan-bg);   color: var(--icon-cyan-fg); }
        .purple { background: var(--icon-purple-bg); color: var(--icon-purple-fg); }
        .green  { background: var(--icon-green-bg);  color: var(--icon-green-fg); }

        .stat-card h3 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
            color: var(--text-primary);
            margin: 18px 0 4px;
        }

        .stat-card p {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin: 0;
        }

        /* ================= PANELS & CARDS ================= */
        .panel,
        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            box-shadow: var(--card-shadow);
            color: var(--text-primary);
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .panel-title {
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: var(--text-primary);
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ================= TABLES ================= */
        .table-responsive {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow-x: auto;
        }

        .table {
            --bs-table-bg: var(--bg-surface);
            --bs-table-hover-bg: var(--bg-surface-2);
            --bs-table-color: var(--text-primary);
            --bs-table-border-color: var(--border-color);
            font-size: 13.5px;
            margin-bottom: 0;
            font-variant-numeric: tabular-nums;
        }

        .table thead th {
            background: var(--bg-surface-2);
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 13px 16px;
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* ================= FORMS & BUTTONS ================= */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-input);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 13.5px;
            padding: 10px 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16);
        }

        .btn {
            font-size: 13.5px;
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 16px;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
        }

        .btn-primary:hover {
            background: var(--brand-hover);
            border-color: var(--brand-hover);
            transform: translateY(-1px);
        }

        /* ================= BADGES ================= */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--badge-bg);
            color: var(--badge-fg);
            border: 1px solid var(--badge-border);
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ================= RESPONSIVE ================= */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            z-index: 1030;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: grid;
            }

            .topbar {
                padding: 0 16px;
            }

            .content {
                padding: 20px 16px 32px;
            }

            .admin-info,
            .theme-label {
                display: none;
            }

            .admin {
                padding: 4px;
            }

            .welcome-icon {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
             <div class="brand-logo">
                    <img src="{{ asset('img/parkingzone.jpg') }}" alt="ParkZone">
                </div>
            <div>
                <div class="brand-title">ParkZone</div>
                <small>Control Center</small>
            </div>
        </a>

        <div class="section-label">Workspace</div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link-pro {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.parkings.index') }}"
               class="nav-link-pro {{ request()->routeIs('admin.parkings.*') ? 'active' : '' }}">
                <i class="bi bi-p-square"></i>
                <span>Parkings</span>
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="nav-link-pro {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                <span>Réservations</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="nav-link-pro {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Utilisateurs</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN -->
    <div class="main">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="sidebarToggle" aria-label="Ouvrir le menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h5>@yield('page-title', 'Control Center')</h5>
                    <small>ParkZone / Administration</small>
                </div>
            </div>

            <div class="topbar-right">
                <div class="theme-switcher" role="group" aria-label="Couleur de l'application">
                    <button type="button" class="theme-btn" data-theme-value="light" title="Thème blanc / clair">
                        <i class="bi bi-sun-fill"></i>
                        <span class="theme-label">Clair</span>
                    </button>
                    <button type="button" class="theme-btn" data-theme-value="dark" title="Thème sombre">
                        <i class="bi bi-moon-stars-fill"></i>
                        <span class="theme-label">Sombre</span>
                    </button>
                </div>

                <div class="admin">
                    <div class="admin-info text-end">
                        <div class="admin-name">{{ auth()->user()->name }}</div>
                        <div class="admin-role">Administrator</div>
                    </div>
                    <div class="avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>
            </div>

        </header>

        <main class="content">
            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            // Drawer mobile
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = document.getElementById('sidebarToggle');

            function closeSidebar() {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    backdrop.classList.toggle('show');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            // Sélecteur Clair / Sombre
            const STORAGE_KEY = 'smart_parking_theme';
            const buttons = document.querySelectorAll('.theme-btn[data-theme-value]');

            function setTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem(STORAGE_KEY, theme);

                buttons.forEach(function (btn) {
                    btn.classList.toggle('active', btn.getAttribute('data-theme-value') === theme);
                });
            }

            setTheme(localStorage.getItem(STORAGE_KEY) || 'light');

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    setTheme(this.getAttribute('data-theme-value'));
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>