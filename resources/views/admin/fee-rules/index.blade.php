@extends('layouts.app')

@section('title', 'Fee rules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Fee rules</h1>
    <a href="{{ route('admin.fee-rules.create') }}" class="btn btn-dark">Add fee rule</a>
</div>

<div class="card mb-4"><div class="card-body">
    <h2 class="h6">What each vehicle is charged today</h2>
    <p class="small text-muted mb-3">This is the rule the system will use for the next payment. If a vehicle shows no rule, its payments are held for review.</p>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Vehicle</th><th>Rule in force</th><th>Where it comes from</th></tr></thead>
            <tbody>
            @forelse ($vehicleRules as $row)
                <tr>
                    <td>{{ $row['plate'] }}</td>
                    @if ($row['rule'])
                        <td>{{ $row['rule']->description() }}</td>
                        <td class="text-muted">{{ $row['source'] }}</td>
                    @else
                        <td class="text-danger">No rule</td>
                        <td class="text-muted">Payments will be held</td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">No vehicles registered yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>

<h2 class="h6">All fee rules</h2>
<p class="small text-muted">
    If two rules apply to the same vehicle (or both to the whole Sacco), the one that started most recently is used.
    If they started on the same day, the one added last is used. Use <strong>End rule</strong> to stop using a rule
    that was a mistake. It stays in the list for the record.
</p>

<div class="card"><div class="table-responsive">
    <table class="table mb-0 align-middle">
        <thead><tr><th>Rule</th><th>Applies to</th><th>From</th><th>To</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($rules as $rule)
            @php
                $status = $statuses[$rule->id];
                $badge = match ($status) {
                    'in_force' => ['success', 'In force'],
                    'replaced' => ['warning', 'Replaced'],
                    'scheduled' => ['info', 'Scheduled'],
                    'expired' => ['secondary', 'Expired'],
                    default => ['dark', 'Ended'],
                };
            @endphp
            <tr>
                <td>{{ $rule->description() }}</td>
                <td>{{ $rule->vehicle ? $rule->vehicle->plate_number : 'Whole Sacco' }}</td>
                <td>{{ $rule->effective_from->format('d M Y') }}</td>
                <td>{{ $rule->effective_to ? $rule->effective_to->format('d M Y') : 'No end date' }}</td>
                <td>
                    <span class="badge text-bg-{{ $badge[0] }}">{{ $badge[1] }}</span>
                    @if ($status === 'replaced')
                        <div class="small text-muted">A newer rule is used instead</div>
                    @elseif ($status === 'ended')
                        <div class="small text-muted">Ended {{ $rule->ended_at->format('d M, g:i A') }}</div>
                    @elseif ($status === 'in_force' && ! $rule->vehicle)
                        <div class="small text-muted">For vehicles without their own rule</div>
                    @elseif ($status === 'in_force')
                        <div class="small text-muted">Used for this vehicle</div>
                    @endif
                </td>
                <td class="text-end">
                    @if (in_array($status, ['in_force', 'replaced', 'scheduled'], true))
                        <form method="POST" action="{{ route('admin.fee-rules.end', $rule) }}"
                              onsubmit="return confirm('End this rule? The system will stop using it straight away.');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">End rule</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No fee rules yet. Add one before simulating payments.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
