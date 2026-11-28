<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fare Allocation System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Fare Allocation System</a>
        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.owners.index') }}">Owners</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.vehicles.index') }}">Vehicles</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.crew.index') }}">Crew</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.fee-rules.index') }}">Fee rules</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.payments.create') }}">Payments</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.held.index') }}">Held messages</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.ledger.index') }}">Ledger</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.statements.index') }}">Statements</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.settlements.index') }}">Settlements</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.sacco.edit') }}">Sacco settings</a></li>
                    @elseif (auth()->user()->isOwner())
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.ledger') }}">Ledger</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.statements') }}">Statements</a></li>
                    @endif
                </ul>
                <span class="navbar-text me-3">
                    {{ auth()->user()->name }}
                    ({{ auth()->user()->isAdmin() ? 'Sacco administrator' : ucfirst(auth()->user()->role) }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Log out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
