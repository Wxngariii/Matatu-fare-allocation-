@extends('layouts.app')

@section('title', 'Owner dashboard')

@section('content')
<h1 class="h4 mb-3">My vehicles</h1>

@if ($vehicles->isEmpty())
    <div class="alert alert-info">No vehicles are registered to you yet. Ask your Sacco administrator to add them.</div>
@else
    <div class="card"><div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Plate number</th><th>Pochi la Biashara number</th></tr></thead>
            <tbody>
            @foreach ($vehicles as $vehicle)
                <tr><td>{{ $vehicle->plate_number }}</td><td>{{ $vehicle->pochi_number }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
@endif
@endsection
