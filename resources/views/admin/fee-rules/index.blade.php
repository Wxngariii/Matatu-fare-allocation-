@extends('layouts.app')

@section('title', 'Fee rules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Fee rules</h1>
    <a href="{{ route('admin.fee-rules.create') }}" class="btn btn-dark">Add fee rule</a>
</div>

<p class="text-muted">
    For each payment, the system uses the rule in force on that day. A rule for a single vehicle is used
    before a rule for the whole Sacco. If a vehicle has no rule at all, its payments are held for review.
</p>

<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Rule</th><th>Applies to</th><th>From</th><th>To</th></tr></thead>
        <tbody>
        @forelse ($rules as $rule)
            <tr>
                <td>
                    @php
                        $text = match ($rule->rule_type) {
                            'per_passenger' => 'KES ' . number_format((float) $rule->value, 2) . ' per passenger payment',
                            'percentage' => number_format((float) $rule->value, 2) . '% of each payment',
                            'daily_target' => 'Daily target of KES ' . number_format((float) $rule->value, 2),
                            default => $rule->rule_type,
                        };
                    @endphp
                    {{ $text }}
                </td>
                <td>{{ $rule->vehicle ? $rule->vehicle->plate_number : 'Whole Sacco' }}</td>
                <td>{{ $rule->effective_from->format('d M Y') }}</td>
                <td>{{ $rule->effective_to ? $rule->effective_to->format('d M Y') : 'No end date' }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No fee rules yet. Add one before simulating payments.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
