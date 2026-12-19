<!DOCTYPE html>
<html lang="fr" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | Smart Parking</title>

    {{-- Synchronisation immédiate avec le thème de l'application --}}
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
            --border-color: rgba(15, 23, 42, 0.08);
            --border-input: #cbd5e1;

            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;

            --brand: #4f46e5;
            --brand-hover: #4338ca;
            --brand-light: #eef2ff;

            --badge-bg: #ecfdf5;
            --badge-fg: #047857;
            --badge-border: #a7f3d0;

            --card-shadow: 0 20px 50px -15px rgba(15, 23, 42, 0.14);
        }

        [data-theme="dark"] {
            --bg-app: #090d16;
            --bg-surface: #111827;
            --bg-surface-2: #0d1320;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-input: #334155;

            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;

            --brand: #6366f1;
            --brand-hover: #4f46e5;
            --brand-light: rgba(99, 102, 241, 0.16);

            --badge-bg: rgba(16, 185, 129, 0.15);
            --badge-fg: #34d399;
            --badge-border: rgba(16, 185, 129, 0.3);

            --card-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.65);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-app);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .auth-shell {
            width: 100%;
            max-width: 960px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.08fr;
        }

        /* PANNEAU GAUCHE (MARQUE) */
        .auth-brand-panel {
            background:
                radial-gradient(circle at 85% 15%, rgba(99, 102, 241, 0.28), transparent 45%),
                linear-gradient(155deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 40px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(135deg, #000000 0%, #2563eb 100%);
            box-shadow: 0 4px 14px rgba(255, 255, 255, 0.4);
            font-size: 19px;
            color: #ffffff;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .brand small {
            display: block;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
        }

        .brand-hero {
            margin: 36px 0;
        }

        .brand-hero h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .brand-hero p {
            font-size: 13.5px;
            color: #cbd5e1;
            line-height: 1.6;
            margin: 0;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-feature-item {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            color: #e2e8f0;
        }

        .brand-feature-item i {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #93c5fd;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* PANNEAU DROIT (FORMULAIRE) */
        .auth-form-panel {
            padding: 36px 40px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 24px;
        }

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
            gap: 5px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .theme-btn.active {
            background: var(--bg-surface);
            color: var(--brand);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .auth-header {
            margin-bottom: 24px;
        }

        .auth-header h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin: 0 0 6px;
            color: var(--text-primary);
        }

        .auth-header p {
            margin: 0;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .alert-status {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            background: var(--badge-bg);
            color: var(--badge-fg);
            border: 1px solid var(--badge-border);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .input-group-text {
            background-color: var(--bg-surface-2);
            border-color: var(--border-input);
            color: var(--text-muted);
        }

        .form-control {
            background-color: var(--bg-surface);
            border-color: var(--border-input);
            color: var(--text-primary);
            font-size: 13.5px;
            padding: 10px 14px;
        }

        .form-control:focus {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16);
        }

        .toggle-password-btn {
            border-color: var(--border-input);
            background-color: var(--bg-surface-2);
            color: var(--text-muted);
        }

        .toggle-password-btn:hover {
            color: var(--text-primary);
            background-color: var(--bg-surface-2);
            border-color: var(--border-input);
        }

        .form-check-input:checked {
            background-color: var(--brand);
            border-color: var(--brand);
        }

        .form-check-label {
            font-size: 13px;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--brand);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: var(--brand-hover);
        }

        .btn-login {
            width: 100%;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            background: var(--brand);
            border-color: var(--brand);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
            transition: all 0.15s ease;
        }

        .btn-login:hover {
            background: var(--brand-hover);
            border-color: var(--brand-hover);
            transform: translateY(-1px);
        }

        .invalid-msg {
            font-size: 12.5px;
            color: #ef4444;
            margin-top: 6px;
        }

        @media (max-width: 850px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .auth-brand-panel {
                padding: 26px 28px;
            }

            .brand-hero,
            .brand-features {
                display: none;
            }

            .auth-form-panel {
                padding: 28px;
            }
        }
    </style>
</head>
<body>

    <div class="auth-shell">

        {{-- Panneau gauche : Identité --}}
        <div class="auth-brand-panel">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('img/parkingzone.jpg') }}" alt="ParkZone">
                </div>
                <div>
                    <div class="brand-title">ParkZone</div>
                    <small>Control Center</small>
                </div>
            </div>

            <div class="brand-hero">
                <h1>Pilotez vos parkings avec précision.</h1>
                <p>
                    Centralisez la gestion des sites, des places disponibles, des réservations
                    et des utilisateurs depuis une interface unique.
                </p>
            </div>

            <div class="brand-features">
                <div class="brand-feature-item">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Supervision en temps réel des places</span>
                </div>
                <div class="brand-feature-item">
                    <i class="bi bi-calendar-check"></i>
                    <span>Suivi et validation des réservations</span>
                </div>
                <div class="brand-feature-item">
                    <i class="bi bi-shield-check"></i>
                    <span>Accès sécurisé administrateur</span>
                </div>
            </div>
        </div>

        {{-- Panneau droit : Formulaire --}}
        <div class="auth-form-panel">

            <div class="auth-top-bar">
                <div class="theme-switcher" role="group" aria-label="Couleur de l'application">
                    <button type="button" class="theme-btn" data-theme-value="light">
                        <i class="bi bi-sun-fill"></i>
                        <span>Clair</span>
                    </button>
                    <button type="button" class="theme-btn" data-theme-value="dark">
                        <i class="bi bi-moon-stars-fill"></i>
                        <span>Sombre</span>
                    </button>
                </div>
            </div>

            <div class="auth-header">
                <h2>Connexion</h2>
                <p>Connectez-vous pour accéder à votre espace.</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert-status">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @if($errors->get('email')) is-invalid @endif"
                               placeholder="admin@smartparking.com"
                               required
                               autofocus
                               autocomplete="username">
                    </div>
                    @foreach ($errors->get('email') as $message)
                        <div class="invalid-msg">{{ $message }}</div>
                    @endforeach
                </div>

                {{-- Mot de passe --}}
                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input id="password"
                               type="password"
                               name="password"
                               class="form-control @if($errors->get('password')) is-invalid @endif"
                               placeholder="••••••••"
                               required
                               autocomplete="current-password">
                        <button type="button"
                                class="btn toggle-password-btn"
                                id="togglePassword"
                                aria-label="Afficher le mot de passe">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    @foreach ($errors->get('password') as $message)
                        <div class="invalid-msg">{{ $message }}</div>
                    @endforeach
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div class="form-check">
                        <input id="remember_me"
                               type="checkbox"
                               class="form-check-input"
                               name="remember">
                        <label for="remember_me" class="form-check-label">
                            {{ __('Remember me') }}
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-primary btn-login d-inline-flex align-items-center justify-content-center gap-2">
                    <span>{{ __('Log in') }}</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

        </div>

    </div>

    <script>
        (function () {
            // Afficher / Masquer le mot de passe
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && pwdInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = pwdInput.type === 'password';
                    pwdInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }

            // Sélecteur Clair / Sombre partagé avec le dashboard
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

</body>
</html>