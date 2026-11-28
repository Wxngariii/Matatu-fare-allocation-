@extends('layouts.app')

@section('title', 'Statements')

@section('content')
<h1 class="h4 mb-3">Fee statements</h1>

<div class="card mb-4"><div class="card-body">
    <h2 class="h6">Generate statements</h2>
    <p class="small text-muted mb-3">
        Adds up the Sacco fees for each vehicle over the period you choose. Your Sacco settles
        <strong>{{ $interval }}</strong>, so a suitable period is suggested. A vehicle that already has a
        statement overlapping the period is skipped, so fees are never billed twice.
    </p>
    <form method="POST" action="{{ route('admin.statements.generate') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label" for="period_start">From</label>
            <input type="date" id="period_start" name="period_start" value="{{ old('period_start', $defaultStart) }}"
                   class="form-control @error('period_start') is-invalid @enderror" required>
            @error('period_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="period_end">To</label>
            <input type="date" id="period_end" name="period_end" value="{{ old('period_end', $defaultEnd) }}"
                   class="form-control @error('period_end') is-invalid @enderror" required>
            @error('period_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-dark w-100">Generate statements</button>
        </div>
    </form>
</div></div>

<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Vehicle</th><th>Owner</th><th>Period</th>
                <th class="text-end">Fees owed</th><th class="text-end">Settled</th><th class="text-end">Balance</th>
                <th>Due</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($statements as $statement)
            <tr>
                <td>{{ $statement->vehicle->plate_number }}</td>
                <td>{{ $statement->vehicle->owner->name }}</td>
                <td>{{ $statement->period_start->format('d M') }} to {{ $statement->period_end->format('d M Y') }}</td>
                <td class="text-end">{{ number_format($statement->totalCents() / 100, 2) }}</td>
                <td class="text-end">{{ number_format($statement->confirmedCents() / 100, 2) }}</td>
                <td class="text-end">{{ number_format($statement->balanceCents() / 100, 2) }}</td>
                <td>{{ $statement->dueDate()->format('d M Y') }}</td>
                <td>@include('partials.status-badge', ['status' => $statement->displayStatus()])</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">No statements yet. Create some payments, then generate statements.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
