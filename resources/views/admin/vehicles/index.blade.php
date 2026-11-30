@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Vehicles</h1>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-dark">Register vehicle</a>
</div>

<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Plate number</th><th>Pochi la Biashara number</th><th>Owner</th><th></th></tr></thead>
        <tbody>
        @forelse ($vehicles as $vehicle)
            <tr>
                <td>{{ $vehicle->plate_number }}</td>
                <td>{{ $vehicle->pochi_number }}</td>
                <td>{{ $vehicle->owner->name }}</td>
                <td class="text-end"><a href="{{ route('vehicles.card', $vehicle) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-qr-code me-1"></i>Payment card</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No vehicles registered yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
