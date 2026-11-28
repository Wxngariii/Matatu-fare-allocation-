@extends('layouts.app')

@section('title', 'Crew dashboard')

@section('content')
<h1 class="h4 mb-3">My vehicle</h1>

@if ($vehicle === null)
    <div class="alert alert-info">You are not assigned to a vehicle yet.</div>
@else
    <div class="card mb-3"><div class="card-body">
        <p class="mb-1"><strong>Plate number:</strong> {{ $vehicle->plate_number }}</p>
        <p class="mb-0"><strong>Pochi la Biashara number:</strong> {{ $vehicle->pochi_number }}</p>
    </div></div>

    <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end mb-3">
        <div class="col-8 col-md-4">
            <label class="form-label" for="date">Collections for</label>
            <input type="date" id="date" name="date" value="{{ $date->toDateString() }}" class="form-control">
        </div>
        <div class="col-4 col-md-2">
            <button type="submit" class="btn btn-dark w-100">Show</button>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <div class="card text-center"><div class="card-body">
                <div class="h4 mb-0">KES {{ number_format((float) $total, 2) }}</div>
                <div class="text-muted small">Collected on {{ $date->format('d M Y') }}</div>
            </div></div>
        </div>
        <div class="col-6">
            <div class="card text-center"><div class="card-body">
                <div class="h4 mb-0">{{ $transactions->count() }}</div>
                <div class="text-muted small">Payments</div>
            </div></div>
        </div>
    </div>

    <div class="card"><div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>M-Pesa code</th><th>Time</th><th class="text-end">Amount (KES)</th></tr></thead>
            <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->mpesa_code }}</td>
                    <td>{{ $transaction->transaction_time->format('g:i A') }}</td>
                    <td class="text-end">{{ number_format((float) $transaction->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">No payments on this day.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endif
@endsection
