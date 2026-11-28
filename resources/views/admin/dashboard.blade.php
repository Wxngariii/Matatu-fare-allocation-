@extends('layouts.app')

@section('title', 'Sacco administrator dashboard')

@section('content')
<h1 class="h4 mb-3">{{ $sacco->name }}: Sacco administrator dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="display-6">{{ $vehicleCount }}</div>
            <div class="text-muted">Vehicles</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="display-6">{{ $ownerCount }}</div>
            <div class="text-muted">Owners</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="display-6">{{ $crewCount }}</div>
            <div class="text-muted">Crew members</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <a href="{{ route('admin.held.index') }}" class="text-decoration-none">
            <div class="card text-center {{ $heldCount > 0 ? 'border-warning' : '' }}"><div class="card-body">
                <div class="display-6">{{ $heldCount }}</div>
                <div class="text-muted">Held messages</div>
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
</div>
@endsection
