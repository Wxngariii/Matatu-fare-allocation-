@extends('layouts.app')

@section('title', 'Sacco administrator dashboard')

@section('content')
<h1 class="h4 mb-3">{{ $sacco->name }}: Sacco administrator dashboard</h1>

<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">KES {{ number_format((float) $todayCollected, 2) }}</div>
            <div class="text-muted small">Collected today</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">KES {{ number_format((float) $todayFees, 2) }}</div>
            <div class="text-muted small">Sacco fees today</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <a href="{{ route('admin.statements.index') }}" class="text-decoration-none">
            <div class="card text-center"><div class="card-body">
                <div class="h4 mb-0">KES {{ number_format((float) $outstanding, 2) }}</div>
                <div class="text-muted small">Fees still owed</div>
            </div></div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="{{ route('admin.statements.index') }}" class="text-decoration-none">
            <div class="card text-center {{ $overdueCount > 0 ? 'border-danger' : '' }}"><div class="card-body">
                <div class="h4 mb-0">{{ $overdueCount }}</div>
                <div class="text-muted small">Overdue statements</div>
            </div></div>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">{{ $vehicleCount }}</div>
            <div class="text-muted small">Vehicles</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">{{ $ownerCount }}</div>
            <div class="text-muted small">Owners</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <a href="{{ route('admin.settlements.index') }}" class="text-decoration-none">
            <div class="card text-center {{ $pendingSettlements > 0 ? 'border-warning' : '' }}"><div class="card-body">
                <div class="h4 mb-0">{{ $pendingSettlements }}</div>
                <div class="text-muted small">Settlements to confirm</div>
            </div></div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="{{ route('admin.held.index') }}" class="text-decoration-none">
            <div class="card text-center {{ $heldCount > 0 ? 'border-warning' : '' }}"><div class="card-body">
                <div class="h4 mb-0">{{ $heldCount }}</div>
                <div class="text-muted small">Held messages</div>
            </div></div>
        </a>
    </div>
</div>

<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.owners.create') }}" class="btn btn-dark">Register owner</a>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-dark">Register vehicle</a>
    <a href="{{ route('admin.crew.create') }}" class="btn btn-dark">Register crew member</a>
    <a href="{{ route('admin.fee-rules.create') }}" class="btn btn-outline-dark">Add fee rule</a>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-outline-dark">Simulate payments</a>
    <a href="{{ route('admin.statements.index') }}" class="btn btn-outline-dark">Statements</a>
</div>
@endsection
