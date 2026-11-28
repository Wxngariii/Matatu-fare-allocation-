@extends('layouts.app')

@section('title', 'Held messages')

@section('content')
<h1 class="h4 mb-3">Held messages</h1>
<p class="text-muted">
    These messages could not be recorded automatically. Choose the vehicle the payment belongs to and
    it will be processed again, or dismiss the message.
</p>

@forelse ($messages as $message)
    <div class="card mb-3"><div class="card-body">
        <div class="fw-semibold">{{ $message->reason }}</div>
        <div class="small text-muted mb-2">Received {{ $message->created_at->format('d M Y, g:i A') }}</div>
        <pre class="bg-light p-2 small" style="white-space: pre-wrap">{{ $message->message_text }}</pre>

        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.held.assign', $message) }}" class="d-flex gap-2">
                @csrf
                <select name="vehicle_id" class="form-select form-select-sm" required>
                    <option value="">Choose a vehicle</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-dark btn-sm text-nowrap">Assign vehicle</button>
            </form>
            <form method="POST" action="{{ route('admin.held.dismiss', $message) }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Dismiss</button>
            </form>
        </div>
    </div></div>
@empty
    <div class="alert alert-info">No messages are waiting for review.</div>
@endforelse
@endsection
