@extends('layouts.app')

@section('title', 'Ledger')

@section('content')
<h1 class="h4 mb-3">Ledger</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">{{ $paymentCount }}</div>
            <div class="text-muted">Payments recorded</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">KES {{ number_format((float) $ownerTotal, 2) }}</div>
            <div class="text-muted">Owners' share</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-center"><div class="card-body">
            <div class="h4 mb-0">KES {{ number_format((float) $saccoTotal, 2) }}</div>
            <div class="text-muted">Sacco fees</div>
        </div></div>
    </div>
</div>

<p class="text-muted small">Showing the latest 100 payments. Ledger entries cannot be edited or deleted.</p>

<div class="card"><div class="table-responsive">
    <table class="table table-sm mb-0">
        <thead>
            <tr><th>M-Pesa code</th><th>Vehicle</th><th>Time</th><th class="text-end">Amount</th><th class="text-end">Owner's share</th><th class="text-end">Sacco fee</th></tr>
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
            <tr><td colspan="6" class="text-center text-muted">No payments recorded yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
