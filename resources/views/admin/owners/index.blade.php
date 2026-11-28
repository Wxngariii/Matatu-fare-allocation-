@extends('layouts.app')

@section('title', 'Owners')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Owners</h1>
    <a href="{{ route('admin.owners.create') }}" class="btn btn-dark">Register owner</a>
</div>

<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>Contact</th><th>Vehicles</th></tr></thead>
        <tbody>
        @forelse ($owners as $owner)
            <tr>
                <td>{{ $owner->name }}</td>
                <td>{{ $owner->user->email }}</td>
                <td>{{ $owner->contact }}</td>
                <td>{{ $owner->vehicles_count }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No owners registered yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
