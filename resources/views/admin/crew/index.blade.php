@extends('layouts.app')

@section('title', 'Crew')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Crew members</h1>
    <a href="{{ route('admin.crew.create') }}" class="btn btn-dark">Register crew member</a>
</div>

<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>Contact</th><th>Vehicle</th></tr></thead>
        <tbody>
        @forelse ($crew as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->user->email }}</td>
                <td>{{ $member->contact }}</td>
                <td>{{ $member->vehicle->plate_number }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No crew members registered yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
