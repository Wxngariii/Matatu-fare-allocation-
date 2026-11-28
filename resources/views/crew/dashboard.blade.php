@extends('layouts.app')

@section('title', 'Crew dashboard')

@section('content')
<div class="hero mb-4">
    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>
        @if ($vehicle)
            My vehicle: {{ $vehicle->plate_number }} &middot; Pochi la Biashara {{ $vehicle->pochi_number }}
        @else
            My vehicle: none assigned yet
        @endif
    </p>
</div>

@if ($vehicle === null)
    <div class="alert alert-info">You are not assigned to a vehicle yet.</div>
@else
    <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end mb-3">
        <div class="col-8 col-md-4">
            <label class="form-label" for="date">Collections for</label>
            <input type="date" id="date" name="date" value="{{ $date->toDateString() }}" class="form-control">
        </div>
        <div class="col-4 col-md-2">
            <button type="submit" class="btn btn-dark w-100">Show</button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6">
            @include('partials.stat-card', ['icon' => 'cash-stack', 'value' => 'KES ' . number_format((float) $total, 2), 'label' => 'Collected on ' . $date->format('d M Y')])
        </div>
        <div class="col-6">
            @include('partials.stat-card', ['icon' => 'people', 'value' => $transactions->count(), 'label' => 'Payments', 'tone' => 'blue'])
        </div>
    </div>

    <div class="card"><div class="table-responsive">
        <table class="table mb-0">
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
