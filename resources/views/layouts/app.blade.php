<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fare Allocation System')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0b6e4f;
            --brand-dark: #07503a;
            --brand-soft: #e3f2ec;
            --accent: #f5a524;
            --ink: #1c2b33;
            --muted: #6b7c85;
            --bs-body-font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-body-color: var(--ink);
            --bs-link-color: var(--brand);
            --bs-link-hover-color: var(--brand-dark);
        }

        body { background: #f1f6f4; }

        /* Navigation bar */
        .app-nav {
            background: linear-gradient(135deg, #052e22 0%, var(--brand) 100%);
            box-shadow: 0 2px 12px rgba(5, 46, 34, .25);
        }
        .app-nav .navbar-brand { letter-spacing: .2px; }
        .app-nav .navbar-brand i { color: var(--accent); }
        .app-nav .nav-link { color: rgba(255, 255, 255, .8); border-radius: 8px; padding: .45rem .8rem; }
        .app-nav .nav-link:hover, .app-nav .nav-link.active { color: #fff; background: rgba(255, 255, 255, .14); }
        .dropdown-menu { border: 0; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, .15); padding: .5rem; }
        .dropdown-item { border-radius: 8px; padding: .5rem .8rem; }
        .dropdown-item:active { background: var(--brand); }
        .user-chip { color: #fff; font-size: .85rem; line-height: 1.2; text-align: right; }
        .user-chip small { color: rgba(255, 255, 255, .65); }

        /* Headings */
        h1.h4 { font-weight: 700; color: var(--brand-dark); }
        h2.h6 { font-weight: 600; color: var(--brand-dark); }

        /* Cards */
        .card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 14px rgba(28, 43, 51, .07);
        }

        /* Buttons use the brand colour */
        .btn { border-radius: 10px; font-weight: 500; }
        .btn-dark {
            --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand);
        }
        .btn-outline-dark {
            --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
        }

        /* Forms */
        .form-control, .form-select { border-radius: 10px; border-color: #d5e0db; padding: .55rem .8rem; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(11, 110, 79, .15); }
        .form-label { font-weight: 500; font-size: .9rem; }

        /* Tables */
        .table { --bs-table-bg: transparent; }
        .table thead th {
            font-size: .72rem; text-transform: uppercase; letter-spacing: .05em;
            color: var(--muted); background: #f7faf8; border-bottom: 1px solid #e3ece8; font-weight: 600;
        }
        .table > :not(caption) > * > * { padding: .75rem .9rem; }
        .card > .table-responsive:first-child { border-radius: 16px 16px 0 0; overflow: hidden; }

        /* Alerts and badges */
        .alert { border: 0; border-radius: 12px; }
        .badge { font-weight: 600; padding: .45em .7em; border-radius: 8px; }

        /* Stat cards */
        .stat-card .card-body { padding: 1.1rem 1.2rem; }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 14px; flex: none;
            display: flex; align-items: center; justify-content: center; font-size: 1.35rem;
            background: var(--brand-soft); color: var(--brand);
        }
        .stat-value { font-size: 1.35rem; font-weight: 700; line-height: 1.15; }
        .stat-label { font-size: .8rem; color: var(--muted); }
        .tone-amber .stat-icon { background: #fff3d9; color: #b7791f; }
        .tone-red .stat-icon { background: #fde4e4; color: #c53030; }
        .tone-blue .stat-icon { background: #e1effe; color: #1c64f2; }
        a .stat-card { transition: transform .15s ease, box-shadow .15s ease; }
        a:hover .stat-card { transform: translateY(-3px); box-shadow: 0 8px 22px rgba(28, 43, 51, .12); }

        /* Welcome banner */
        .hero {
            background: linear-gradient(135deg, var(--brand) 0%, #0f9d71 100%);
            color: #fff; border-radius: 18px; padding: 1.5rem 1.6rem;
            position: relative; overflow: hidden;
        }
        .hero::after {
            content: ''; position: absolute; right: -40px; top: -40px; width: 180px; height: 180px;
            border-radius: 50%; background: rgba(255, 255, 255, .1);
        }
        .hero h1 { font-size: 1.4rem; font-weight: 700; margin: 0; }
        .hero p { margin: .25rem 0 0; opacity: .85; }

        /* Login page */
        .login-card { overflow: hidden; border-radius: 20px; }
        .login-side {
            background: linear-gradient(160deg, #052e22 0%, var(--brand) 100%);
            color: #fff; padding: 2.5rem;
        }
        .login-side .feature { display: flex; gap: .8rem; margin-top: 1.2rem; }
        .login-side .feature i { color: var(--accent); font-size: 1.3rem; }
        .login-side .feature span { opacity: .85; font-size: .92rem; }

        main.container { max-width: 1140px; }
    </style>
</head>
<body>
@auth
    @php $user = auth()->user(); @endphp
    <nav class="navbar navbar-expand-lg navbar-dark app-nav sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-bus-front-fill me-2"></i>Fare Allocation
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>

                    @if ($user->isAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.owners.*', 'admin.vehicles.*', 'admin.crew.*') ? 'active' : '' }}"
                               href="#" data-bs-toggle="dropdown"><i class="bi bi-people me-1"></i>People</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.owners.index') }}">Owners</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.vehicles.index') }}">Vehicles</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.crew.index') }}">Crew</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.fee-rules.*', 'admin.payments.*', 'admin.ledger.*', 'admin.statements.*', 'admin.settlements.*') ? 'active' : '' }}"
                               href="#" data-bs-toggle="dropdown"><i class="bi bi-cash-coin me-1"></i>Money</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.fee-rules.index') }}">Fee rules</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.payments.create') }}">Payments</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.ledger.index') }}">Ledger</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.statements.index') }}">Statements</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.settlements.index') }}">Settlements</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.held.*') ? 'active' : '' }}" href="{{ route('admin.held.index') }}">
                                <i class="bi bi-inbox me-1"></i>Held messages
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.sacco.*') ? 'active' : '' }}" href="{{ route('admin.sacco.edit') }}">
                                <i class="bi bi-gear me-1"></i>Sacco settings
                            </a>
                        </li>
                    @elseif ($user->isOwner())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('owner.ledger') ? 'active' : '' }}" href="{{ route('owner.ledger') }}">
                                <i class="bi bi-journal-text me-1"></i>Ledger
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('owner.statements') ? 'active' : '' }}" href="{{ route('owner.statements') }}">
                                <i class="bi bi-receipt me-1"></i>Statements
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="user-chip me-3 d-none d-lg-block">
                    {{ $user->name }}<br>
                    <small>{{ $user->isAdmin() ? 'Sacco administrator' : ucfirst($user->role) }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Log out</button>
                </form>
            </div>
        </div>
    </nav>
@endauth

<main class="container py-4">
    @if (session('status'))
        <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>{{ session('status') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. When Log out is clicked, hide the page straight away. The browser keeps a snapshot of the
    //    page it is leaving, so this makes the snapshot blank and the old page cannot flash up later.
    document.querySelectorAll('form[action$="/logout"]').forEach(function (form) {
        form.addEventListener('submit', function () {
            document.documentElement.style.visibility = 'hidden';
        });
    });

    // 2. If the browser still brings a page back from its back/forward memory, hide it and reload it
    //    so the server decides what to show (the login page, if the user has logged out).
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            document.documentElement.style.visibility = 'hidden';
            window.location.reload();
        }
    });
</script>
</body>
</html>
