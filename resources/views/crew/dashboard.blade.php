@extends('layouts.app')

@section('title', 'Crew dashboard')

@section('content')
<h1 class="h4 mb-3">My vehicle</h1>

@if ($vehicle === null)
    <div class="alert alert-info">You are not assigned to a vehicle yet.</div>
@else
    <div class="card"><div class="card-body">
        <p class="mb-1"><strong>Plate number:</strong> {{ $vehicle->plate_number }}</p>
        <p class="mb-0"><strong>Pochi la Biashara number:</strong> {{ $vehicle->pochi_number }}</p>
    </div></div>
@endif
@endsection
