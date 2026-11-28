@extends('layouts.app')

@section('title', 'Sacco administrator dashboard')

@section('content')
<div class="hero mb-4">
    <h1>{{ $sacco->name }}</h1>
    <p>Sacco administrator dashboard &middot; {{ now()->format('l, d F Y') }}</p>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'cash-stack', 'value' => 'KES ' . number_format((float) $todayCollected, 2), 'label' => 'Collected today'])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'piggy-bank', 'value' => 'KES ' . number_format((float) $todayFees, 2), 'label' => 'Sacco fees today', 'tone' => 'blue'])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'hourglass-split', 'value' => 'KES ' . number_format((float) $outstanding, 2), 'label' => 'Fees still owed', 'tone' => 'amber', 'href' => route('admin.statements.index')])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'exclamation-octagon', 'value' => $overdueCount, 'label' => 'Overdue statements', 'tone' => $overdueCount > 0 ? 'red' : 'green', 'href' => route('admin.statements.index')])
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'bus-front', 'value' => $vehicleCount, 'label' => 'Vehicles', 'href' => route('admin.vehicles.index')])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'person-badge', 'value' => $ownerCount, 'label' => 'Owners', 'href' => route('admin.owners.index')])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'patch-check', 'value' => $pendingSettlements, 'label' => 'Settlements to confirm', 'tone' => $pendingSettlements > 0 ? 'amber' : 'green', 'href' => route('admin.settlements.index')])
    </div>
    <div class="col-lg-3 col-6">
        @include('partials.stat-card', ['icon' => 'inbox', 'value' => $heldCount, 'label' => 'Held messages', 'tone' => $heldCount > 0 ? 'amber' : 'green', 'href' => route('admin.held.index')])
    </div>
</div>

<div class="card"><div class="card-body">
    <h2 class="h6 mb-3">Quick actions</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.owners.create') }}" class="btn btn-dark"><i class="bi bi-person-plus me-1"></i>Register owner</a>
        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-dark"><i class="bi bi-bus-front me-1"></i>Register vehicle</a>
        <a href="{{ route('admin.crew.create') }}" class="btn btn-dark"><i class="bi bi-person-vcard me-1"></i>Register crew member</a>
        <a href="{{ route('admin.fee-rules.create') }}" class="btn btn-outline-dark"><i class="bi bi-sliders me-1"></i>Add fee rule</a>
        <a href="{{ route('admin.payments.create') }}" class="btn btn-outline-dark"><i class="bi bi-phone me-1"></i>Simulate payments</a>
        <a href="{{ route('admin.statements.index') }}" class="btn btn-outline-dark"><i class="bi bi-receipt me-1"></i>Statements</a>
    </div>
</div></div>
@endsection
