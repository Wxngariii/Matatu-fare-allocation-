@extends('layouts.app')

@section('title', 'Settlements')

@section('content')
<h1 class="h4 mb-3">Settlements</h1>

<h2 class="h6">Waiting for your confirmation</h2>
<p class="small text-muted">Check that the M-Pesa code matches a payment you received, then confirm it.</p>

<div class="card mb-4"><div class="table-responsive">
    <table class="table mb-0">
        <thead>
            <tr><th>Vehicle</th><th>Period</th><th class="text-end">Amount</th><th>M-Pesa code</th><th>Recorded by</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($pending as $settlement)
            <tr>
                <td>{{ $settlement->statement->vehicle->plate_number }}</td>
                <td>{{ $settlement->statement->period_start->format('d M') }} to {{ $settlement->statement->period_end->format('d M Y') }}</td>
                <td class="text-end">KES {{ number_format((float) $settlement->amount, 2) }}</td>
                <td>{{ $settlement->mpesa_code }}</td>
                <td>{{ $settlement->recorder->name }}<div class="small text-muted">{{ $settlement->created_at->format('d M, g:i A') }}</div></td>
                <td class="text-nowrap">
                    <form method="POST" action="{{ route('admin.settlements.confirm', $settlement) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-dark btn-sm">Confirm</button>
                    </form>
                    <form method="POST" action="{{ route('admin.settlements.reject', $settlement) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Nothing is waiting for confirmation.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<h2 class="h6">Recently dealt with</h2>
<div class="card"><div class="table-responsive">
    <table class="table table-sm mb-0">
        <thead>
            <tr><th>Vehicle</th><th class="text-end">Amount</th><th>M-Pesa code</th><th>Recorded by</th><th>Decision</th></tr>
        </thead>
        <tbody>
        @forelse ($history as $settlement)
            <tr>
                <td>{{ $settlement->statement->vehicle->plate_number }}</td>
                <td class="text-end">KES {{ number_format((float) $settlement->amount, 2) }}</td>
                <td>{{ $settlement->mpesa_code }}</td>
                <td>{{ $settlement->recorder->name }}</td>
                <td>@include('partials.status-badge', ['status' => $settlement->status])</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No settlements have been confirmed or rejected yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
