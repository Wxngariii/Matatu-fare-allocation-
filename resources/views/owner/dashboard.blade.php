@extends('layouts.app')

@section('title', 'Owner dashboard')

@section('content')
<h1 class="h4 mb-3">My dashboard</h1>

@if ($vehicles->isEmpty())
    <div class="alert alert-info">No vehicles are registered to you yet. Ask your Sacco administrator to add them.</div>
@else
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card text-center"><div class="card-body">
                <div class="h4 mb-0">KES {{ number_format((float) $todayOwner, 2) }}</div>
                <div class="text-muted small">My share today ({{ $todayCount }} payments)</div>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card text-center"><div class="card-body">
                <div class="h4 mb-0">KES {{ number_format((float) $todaySacco, 2) }}</div>
                <div class="text-muted small">Sacco fee today</div>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('owner.statements') }}" class="text-decoration-none">
                <div class="card text-center"><div class="card-body">
                    <div class="h4 mb-0">KES {{ number_format((float) $outstanding, 2) }}</div>
                    <div class="text-muted small">Fees I still owe</div>
                </div></div>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('owner.statements') }}" class="text-decoration-none">
                <div class="card text-center {{ $overdueCount > 0 ? 'border-danger' : '' }}"><div class="card-body">
                    <div class="h4 mb-0">{{ $overdueCount }}</div>
                    <div class="text-muted small">Overdue statements</div>
                </div></div>
            </a>
        </div>
    </div>

    <h2 class="h6">My vehicles</h2>
    <div class="card mb-4"><div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Plate number</th><th>Pochi la Biashara number</th></tr></thead>
            <tbody>
            @foreach ($vehicles as $vehicle)
                <tr><td>{{ $vehicle->plate_number }}</td><td>{{ $vehicle->pochi_number }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div></div>

    <div class="d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-2">Latest payments</h2>
        <a href="{{ route('owner.ledger') }}" class="small">See the full ledger</a>
    </div>
    <div class="card"><div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr><th>Vehicle</th><th>Time</th><th class="text-end">Amount</th><th class="text-end">My share</th><th class="text-end">Sacco fee</th></tr>
            </thead>
            <tbody>
            @forelse ($recent as $transaction)
                <tr>
                    <td>{{ $transaction->vehicle->plate_number }}</td>
                    <td>{{ $transaction->transaction_time->format('d M, g:i A') }}</td>
                    <td class="text-end">{{ number_format((float) $transaction->amount, 2) }}</td>
                    <td class="text-end">{{ number_format((float) $transaction->allocations->firstWhere('party', 'owner')?->amount, 2) }}</td>
                    <td class="text-end">{{ number_format((float) $transaction->allocations->firstWhere('party', 'sacco')?->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No payments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endif
@endsection
