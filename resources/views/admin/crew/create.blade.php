@extends('layouts.app')

@section('title', 'Register crew member')

@section('content')
<h1 class="h4 mb-3">Register crew member</h1>

@if ($vehicles->isEmpty())
    <div class="alert alert-warning">
        Register a vehicle first, then come back to add its crew.
        <a href="{{ route('admin.vehicles.create') }}">Register vehicle</a>
    </div>
@else
<div class="card" style="max-width: 560px"><div class="card-body">
    <form method="POST" action="{{ route('admin.crew.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Full name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email (used to log in)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="contact">Phone number</label>
            <input type="text" id="contact" name="contact" value="{{ old('contact') }}" placeholder="0712345678"
                   class="form-control @error('contact') is-invalid @enderror" required>
            @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="vehicle_id">Vehicle</label>
            <select id="vehicle_id" name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                <option value="">Choose a vehicle</option>
                @foreach ($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" @selected((int) old('vehicle_id') === $vehicle->id)>{{ $vehicle->plate_number }}</option>
                @endforeach
            </select>
            @error('vehicle_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Starting password (at least 8 characters)</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-dark">Register crew member</button>
        <a href="{{ route('admin.crew.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endif
@endsection
