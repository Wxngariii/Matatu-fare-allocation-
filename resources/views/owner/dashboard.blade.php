@extends('layouts.app')

@section('title', 'Owner dashboard')

@section('content')
<div class="hero mb-4">
    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>My dashboard &middot; your vehicles and earnings &middot; {{ now()->format('l, d F Y') }}</p>
</div>

@if ($vehicles->isEmpty())
    <div class="alert alert-info">No vehicles are registered to you yet. Ask your Sacco administrator to add them.</div>
@else
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-6">
            @include('partials.stat-card', ['icon' => 'wallet2', 'value' => 'KES ' . number_format((float) $todayOwner, 2), 'label' => 'My share today (' . $todayCount . ' payments)'])
        </div>
        <div class="col-lg-3 col-6">
            @include('partials.stat-card', ['icon' => 'piggy-bank', 'value' => 'KES ' . number_format((float) $todaySacco, 2), 'label' => 'Sacco fee today', 'tone' => 'blue'])
        </div>
        <div class="col-lg-3 col-6">
            @include('partials.stat-card', ['icon' => 'hourglass-split', 'value' => 'KES ' . number_format((float) $outstanding, 2), 'label' => 'Fees I still owe', 'tone' => 'amber', 'href' => route('owner.statements')])
        </div>
        <div class="col-lg-3 col-6">
            @include('partials.stat-card', ['icon' => 'exclamation-octagon', 'value' => $overdueCount, 'label' => 'Overdue statements', 'tone' => $overdueCount > 0 ? 'red' : 'green', 'href' => route('owner.statements')])
        </div>
    </div>

    <h2 class="h6">My vehicles</h2>
    <div class="card mb-4"><div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Plate number</th><th>Pochi la Biashara number</th><th></th></tr></thead>
            <tbody>
            @foreach ($vehicles as $vehicle)
                <tr><td class="fw-semibold">{{ $vehicle->plate_number }}</td><td>{{ $vehicle->pochi_number }}</td><td class="text-end"><a href="{{ route('vehicles.card', $vehicle) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-qr-code me-1"></i>Payment card</a></td></tr>
            @endforeach
            </tbody>
        </table>
    </div></div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 mb-0">Latest payments</h2>
        <a href="{{ route('owner.ledger') }}" class="small">See the full ledger</a>
    </div>
    <div class="card"><div class="table-responsive">
        <table class="table mb-0">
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
