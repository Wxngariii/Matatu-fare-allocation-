@extends('layouts.app')

@section('title', 'My statements')

@section('content')
<h1 class="h4 mb-3">My fee statements</h1>
<p class="text-muted">
    A statement shows the Sacco's fees for one of your vehicles over a period. After you pay the Sacco,
    record the payment here. It shows as paid once the Sacco administrator confirms it.
</p>

@forelse ($statements as $statement)
    @php
        $availableCents = $statement->balanceCents() - $statement->pendingCents();
    @endphp
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <div class="fw-semibold">{{ $statement->vehicle->plate_number }}</div>
                <div class="small text-muted">
                    {{ $statement->period_start->format('d M') }} to {{ $statement->period_end->format('d M Y') }}.
                    Due {{ $statement->dueDate()->format('d M Y') }}
                </div>
            </div>
            <div>@include('partials.status-badge', ['status' => $statement->displayStatus()])</div>
        </div>

        <div class="row mt-3 text-center">
            <div class="col-4"><div class="fw-semibold">KES {{ number_format($statement->totalCents() / 100, 2) }}</div><div class="small text-muted">Fees owed</div></div>
            <div class="col-4"><div class="fw-semibold">KES {{ number_format($statement->confirmedCents() / 100, 2) }}</div><div class="small text-muted">Confirmed paid</div></div>
            <div class="col-4"><div class="fw-semibold">KES {{ number_format($statement->balanceCents() / 100, 2) }}</div><div class="small text-muted">Balance</div></div>
        </div>

        @if ($statement->settlements->isNotEmpty())
            <table class="table table-sm mt-3 mb-0">
                <thead><tr><th>M-Pesa code</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($statement->settlements as $settlement)
                    <tr>
                        <td>{{ $settlement->mpesa_code }}</td>
                        <td class="text-end">{{ number_format((float) $settlement->amount, 2) }}</td>
                        <td>@include('partials.status-badge', ['status' => $settlement->status])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        @if ($availableCents > 0)
            <form method="POST" action="{{ route('owner.settlements.store', $statement) }}" class="row g-2 align-items-end mt-2">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small">Amount paid (KES)</label>
                    <input type="number" step="0.01" name="amount" value="{{ number_format($availableCents / 100, 2, '.', '') }}" class="form-control" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">M-Pesa code of your payment</label>
                    <input type="text" name="mpesa_code" maxlength="10" class="form-control" placeholder="QGH7X8Y2KL" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark w-100">Record payment</button>
                </div>
            </form>
        @endif
    </div></div>
@empty
    <div class="alert alert-info">You have no statements yet. They appear after your Sacco generates them.</div>
@endforelse

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
@endsection
