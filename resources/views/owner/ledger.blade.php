@extends('layouts.app')

@section('title', 'My ledger')

@section('content')
<h1 class="h4 mb-3">My ledger</h1>

<form method="GET" action="{{ route('owner.ledger') }}" class="row g-2 align-items-end mb-3">
    <div class="col-md-4">
        <label class="form-label" for="vehicle_id">Vehicle</label>
        <select id="vehicle_id" name="vehicle_id" class="form-select">
            <option value="">All my vehicles</option>
            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected((int) request('vehicle_id') === $vehicle->id)>{{ $vehicle->plate_number }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="from">From</label>
        <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="to">To</label>
        <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-control">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-dark w-100">Filter</button>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h5 mb-0">{{ $paymentCount }}</div>
            <div class="text-muted small">Payments</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h5 mb-0">KES {{ number_format((float) $total, 2) }}</div>
            <div class="text-muted small">Total collected</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h5 mb-0">KES {{ number_format((float) $ownerTotal, 2) }}</div>
            <div class="text-muted small">My share</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="h5 mb-0">KES {{ number_format((float) $saccoTotal, 2) }}</div>
            <div class="text-muted small">Sacco fees</div>
        </div></div>
    </div>
</div>

<p class="text-muted small">Showing the latest 200 payments that match. Ledger entries cannot be edited or deleted.</p>

<div class="card"><div class="table-responsive">
    <table class="table table-sm mb-0">
        <thead>
            <tr><th>M-Pesa code</th><th>Vehicle</th><th>Time</th><th class="text-end">Amount</th><th class="text-end">My share</th><th class="text-end">Sacco fee</th></tr>
        </thead>
        <tbody>
        @forelse ($transactions as $transaction)
            <tr>
                <td>{{ $transaction->mpesa_code }}</td>
                <td>{{ $transaction->vehicle->plate_number }}</td>
                <td>{{ $transaction->transaction_time->format('d M Y, g:i A') }}</td>
                <td class="text-end">{{ number_format((float) $transaction->amount, 2) }}</td>
                <td class="text-end">{{ number_format((float) $transaction->allocations->firstWhere('party', 'owner')?->amount, 2) }}</td>
                <td class="text-end">{{ number_format((float) $transaction->allocations->firstWhere('party', 'sacco')?->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No payments match.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
