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
            /* Purple & Blue Palette (Light Mode) */
            --brand: #5b46b5;          /* Active violet from your screenshots */
            --brand-dark: #291663;     /* Deep royal purple from your login screen */
            --brand-soft: #ede9fe;     /* Soft lavender tint */
            --accent: #3b82f6;         /* Electric blue accent */
            --ink: #14161f;
            --muted: #646a7d;

            /* Font & Tight Corner Roundness (4px - 6px) */
            --bs-body-font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-body-color: var(--ink);
            --bs-link-color: var(--brand);
            --bs-link-hover-color: var(--brand-dark);
            --bs-border-radius: 4px;
            --bs-border-radius-sm: 3px;
            --bs-border-radius-lg: 6px;
            --bs-border-radius-xl: 6px;
            --bs-border-radius-pill: 4px;
        }

        body {
            background: #f5f6fa;
            font-variant-numeric: tabular-nums;
        }

        /* Navigation bar */
        .app-nav {
            background: linear-gradient(135deg, #1b0e45 0%, var(--brand-dark) 55%, var(--brand) 100%);
            box-shadow: 0 2px 12px rgba(41, 22, 99, .22);
        }
        .app-nav .navbar-brand { letter-spacing: .2px; }
        .app-nav .navbar-brand i { color: #93c5fd; }
        .app-nav .nav-link { color: rgba(255, 255, 255, .82); border-radius: 4px; padding: .45rem .8rem; }
        .app-nav .nav-link:hover, .app-nav .nav-link.active { color: #fff; background: rgba(255, 255, 255, .15); }
        .dropdown-menu { border: 1px solid #e2e5ef; border-radius: 6px; box-shadow: 0 8px 24px rgba(20, 22, 31, .12); padding: .4rem; }
        .dropdown-item { border-radius: 4px; padding: .45rem .75rem; }
        .dropdown-item:active { background: var(--brand); }
        .user-chip { color: #fff; font-size: .85rem; line-height: 1.2; text-align: right; }
        .user-chip small { color: rgba(255, 255, 255, .68); }

        /* Headings */
        h1.h4 { font-weight: 700; color: var(--brand-dark); }
        h2.h6 { font-weight: 600; color: var(--brand-dark); }

        /* Cards (Sharp 6px corners + clean hairline border) */
        .card {
            border: 1px solid #e2e5ef;
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(20, 22, 31, .04);
        }

        /* Buttons use the purple/blue brand palette with sharp 4px corners */
        .btn { border-radius: 4px; font-weight: 500; }
        .btn-dark, .btn-primary {
            --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand);
            color: #fff;
        }
        .btn-outline-dark, .btn-outline-primary {
            --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
        }

        /* Forms */
        .form-control, .form-select { border-radius: 4px; border-color: #d4d8e6; padding: .55rem .8rem; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(91, 70, 181, .18); }
        .form-label { font-weight: 500; font-size: .9rem; }

        /* Tables */
        .table { --bs-table-bg: transparent; }
        .table thead th {
            font-size: .72rem; text-transform: uppercase; letter-spacing: .05em;
            color: var(--muted); background: #f8f9fc; border-bottom: 1px solid #e2e5ef; font-weight: 600;
        }
        .table > :not(caption) > * > * { padding: .75rem .9rem; }
        .card > .table-responsive:first-child { border-radius: 6px 6px 0 0; overflow: hidden; }

        /* Alerts and badges */
        .alert { border: 1px solid transparent; border-radius: 4px; }
        .badge { font-weight: 600; padding: .42em .65em; border-radius: 4px; }

        /* Stat cards */
        .stat-card .card-body { padding: 1.1rem 1.2rem; }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 6px; flex: none;
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
            background: var(--brand-soft); color: var(--brand);
        }
        .stat-value { font-size: 1.35rem; font-weight: 700; line-height: 1.15; }
        .stat-label { font-size: .8rem; color: var(--muted); }
        .tone-amber .stat-icon { background: #eef2ff; color: #4338ca; }
        .tone-red .stat-icon { background: #fde4e4; color: #c53030; }
        .tone-blue .stat-icon { background: #dbeafe; color: #1d4ed8; }
        a .stat-card { transition: transform .15s ease, box-shadow .15s ease; }
        a:hover .stat-card { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(41, 22, 99, .10); }

        /* Welcome banner */
        .hero {
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 65%, #3b66f5 100%);
            color: #fff; border-radius: 6px; padding: 1.5rem 1.6rem;
            position: relative; overflow: hidden;
        }
        .hero::after {
            content: ''; position: absolute; right: -40px; top: -40px; width: 180px; height: 180px;
            border-radius: 50%; background: rgba(255, 255, 255, .08);
        }
        .hero h1 { font-size: 1.4rem; font-weight: 700; margin: 0; }
        .hero p { margin: .25rem 0 0; opacity: .88; }

        /* Login page */
        .login-card { overflow: hidden; border-radius: 6px; }
        .login-side {
            background: linear-gradient(160deg, #1b0e45 0%, var(--brand-dark) 55%, var(--brand) 100%);
            color: #fff; padding: 2.5rem;
        }
        .login-side .feature { display: flex; gap: .8rem; margin-top: 1.2rem; }
        .login-side .feature i { color: #93c5fd; font-size: 1.3rem; }
        .login-side .feature span { opacity: .88; font-size: .92rem; }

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
