@extends('layouts.app')

@section('title', 'Register vehicle')

@section('content')
<h1 class="h4 mb-3">Register vehicle</h1>

@if ($owners->isEmpty())
    <div class="alert alert-warning">
        Register an owner first, then come back to add their vehicle.
        <a href="{{ route('admin.owners.create') }}">Register owner</a>
    </div>
@else
<div class="card" style="max-width: 560px"><div class="card-body">
    <form method="POST" action="{{ route('admin.vehicles.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="plate_number">Plate number</label>
            <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number') }}" placeholder="KAA 123A"
                   class="form-control @error('plate_number') is-invalid @enderror" required>
            @error('plate_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="pochi_number">Pochi la Biashara number</label>
            <input type="text" id="pochi_number" name="pochi_number" value="{{ old('pochi_number') }}" placeholder="0712345678"
                   class="form-control @error('pochi_number') is-invalid @enderror" required>
            @error('pochi_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="owner_id">Owner</label>
            <select id="owner_id" name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                <option value="">Choose an owner</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}" @selected((int) old('owner_id') === $owner->id)>{{ $owner->name }}</option>
                @endforeach
            </select>
            @error('owner_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-dark">Register vehicle</button>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endif
@endsection
