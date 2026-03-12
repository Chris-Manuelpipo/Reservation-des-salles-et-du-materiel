<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion des réservations')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --md-primary: #1a73e8;
            --md-primary-700: #1558c0;
            --md-secondary: #34a853;
            --md-surface: #ffffff;
            --md-surface-2: #f8fafc;
            --md-bg: #f3f6fb;
            --md-text: #1f2937;
            --md-muted: #6b7280;
            --md-border: #e5e7eb;
            --md-shadow-1: 0 2px 8px rgba(15, 23, 42, 0.08);
            --md-shadow-2: 0 8px 20px rgba(15, 23, 42, 0.1);
            --md-shadow-3: 0 16px 36px rgba(15, 23, 42, 0.12);
            --md-radius: 16px;
            --md-radius-sm: 12px;
            --md-focus: 0 0 0 0.2rem rgba(26, 115, 232, 0.18);
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Roboto", "Open Sans", system-ui, -apple-system, sans-serif;
            color: var(--md-text);
            background:
                radial-gradient(1200px 600px at 90% -10%, rgba(26, 115, 232, 0.12), transparent 60%),
                radial-gradient(900px 500px at -10% 10%, rgba(52, 168, 83, 0.1), transparent 60%),
                var(--md-bg);
            min-height: 100vh;
        }

        .material-symbols-rounded {
            font-variation-settings: "FILL" 0, "wght" 500, "GRAD" 0, "opsz" 24;
            vertical-align: middle;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-bar {
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid var(--md-border);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
            backdrop-filter: blur(14px);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .nav-link {
            color: var(--md-muted);
            font-weight: 500;
            border-radius: 999px;
            padding: 0.35rem 0.9rem;
        }

        .nav-link:hover,
        .nav-link:focus {
            color: var(--md-primary);
            background: rgba(26, 115, 232, 0.08);
        }

        .navbar .btn-link {
            color: var(--md-muted);
            text-decoration: none;
        }

        .app-main {
            flex: 1;
            padding: 2.25rem 0 3rem;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .card {
            border: 1px solid var(--md-border);
            border-radius: var(--md-radius);
            background: var(--md-surface);
            box-shadow: var(--md-shadow-2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--md-shadow-3);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.12), rgba(26, 115, 232, 0.02));
            border-bottom: 1px solid var(--md-border);
            font-weight: 600;
        }

        .card-header .material-symbols-rounded {
            font-size: 1.2rem;
            margin-right: 0.35rem;
        }

        .btn {
            border-radius: 999px;
            padding: 0.55rem 1.2rem;
            font-weight: 500;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .btn-primary {
            background: var(--md-primary);
            border: none;
            box-shadow: 0 10px 20px rgba(26, 115, 232, 0.2);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--md-primary-700);
            transform: translateY(-1px);
        }

        .btn-outline-warning,
        .btn-outline-danger,
        .btn-outline-secondary {
            border-radius: 999px;
        }

        .form-control,
        .form-select {
            border-radius: var(--md-radius-sm);
            border-color: var(--md-border);
            padding: 0.6rem 0.85rem;
            background: var(--md-surface);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--md-primary);
            box-shadow: var(--md-focus);
        }

        .form-check-input:checked {
            background-color: var(--md-primary);
            border-color: var(--md-primary);
        }

        .form-check-input:focus {
            box-shadow: var(--md-focus);
        }

        .alert {
            border-radius: 14px;
            border: 1px solid transparent;
        }

        .alert-info {
            background: rgba(26, 115, 232, 0.08);
            color: var(--md-primary-700);
        }

        .alert-success {
            background: rgba(52, 168, 83, 0.12);
            color: #1e7b3a;
        }

        .toast {
            border-radius: 14px;
            border: 1px solid var(--md-border);
            box-shadow: var(--md-shadow-2);
        }

        .toast-header {
            border-bottom: 1px solid var(--md-border);
            background: rgba(255, 255, 255, 0.9);
            font-weight: 600;
        }

        .toast-body {
            color: var(--md-text);
        }

        .table {
            border-radius: 16px;
            overflow: hidden;
            background: var(--md-surface);
            box-shadow: var(--md-shadow-1);
        }

        .table thead th {
            background: rgba(26, 115, 232, 0.12);
            border-bottom: 1px solid var(--md-border);
            font-weight: 600;
        }

        .badge-soft {
            background: rgba(52, 168, 83, 0.12);
            color: #1e7b3a;
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
            font-weight: 500;
        }

        .fade-in {
            animation: fadeUp 0.4s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <nav class="navbar navbar-expand-lg app-bar navbar-light">
            <div class="container">
                <a class="navbar-brand" href="{{ route('planning') }}">
                    <span class="material-symbols-rounded">event</span>
                    Gestion des réservations
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('planning') }}">
                                <span class="material-symbols-rounded me-1">calendar_month</span>
                                Planning
                            </a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reservations.index') }}">
                                    <span class="material-symbols-rounded me-1">assignment</span>
                                    Mes réservations
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('responsable.index') }}">
                                    <span class="material-symbols-rounded me-1">school</span>
                                    Espace formations
                                </a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-link nav-link">Déconnexion</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <span class="material-symbols-rounded me-1">login</span>
                                    Connexion
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <span class="material-symbols-rounded me-1">person_add</span>
                                    Inscription
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="app-main">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        @if(session('success'))
            <div class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <span class="material-symbols-rounded me-2">check_circle</span>
                    <strong class="me-auto">Succès</strong>
                    <button type="button" class="btn-close ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <span class="material-symbols-rounded me-2">error</span>
                    <strong class="me-auto">Erreur</strong>
                    <button type="button" class="btn-close ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <span class="material-symbols-rounded me-2">error</span>
                    <strong class="me-auto">Validation</strong>
                    <button type="button" class="btn-close ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toast').forEach((toastEl) => {
            const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
            toast.show();
        });
    </script>
</body>
</html>
