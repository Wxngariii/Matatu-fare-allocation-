@extends('layouts.app')

@section('title', 'Add fee rule')

@section('content')
<h1 class="h4 mb-3">Add fee rule</h1>

<div class="card" style="max-width: 600px"><div class="card-body">
    <form method="POST" action="{{ route('admin.fee-rules.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="rule_type">Type of fee</label>
            <select id="rule_type" name="rule_type" class="form-select @error('rule_type') is-invalid @enderror" required>
                <option value="per_passenger" @selected(old('rule_type') === 'per_passenger')>Fee per passenger (a fixed amount on every payment)</option>
                <option value="percentage" @selected(old('rule_type') === 'percentage')>Percentage of each payment</option>
                <option value="daily_target" @selected(old('rule_type') === 'daily_target')>Daily target (the Sacco takes payments until the target is met each day)</option>
            </select>
            @error('rule_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="value">Value (KES for a fixed fee or daily target, or a percentage from 1 to 100)</label>
            <input type="number" step="0.01" id="value" name="value" value="{{ old('value') }}"
                   class="form-control @error('value') is-invalid @enderror" required>
            @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="vehicle_id">Applies to</label>
            <select id="vehicle_id" name="vehicle_id" class="form-select">
                <option value="">Whole Sacco</option>
                @foreach ($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" @selected((int) old('vehicle_id') === $vehicle->id)>{{ $vehicle->plate_number }} only</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="effective_from">Starts on</label>
                <input type="date" id="effective_from" name="effective_from" value="{{ old('effective_from', now()->toDateString()) }}"
                       class="form-control @error('effective_from') is-invalid @enderror" required>
                @error('effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="effective_to">Ends on (optional)</label>
                <input type="date" id="effective_to" name="effective_to" value="{{ old('effective_to') }}"
                       class="form-control @error('effective_to') is-invalid @enderror">
                @error('effective_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <button type="submit" class="btn btn-dark">Save fee rule</button>
        <a href="{{ route('admin.fee-rules.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection
