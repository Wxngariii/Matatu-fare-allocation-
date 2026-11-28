@extends('layouts.app')

@section('title', 'Simulate payments')

@section('content')
<h1 class="h4 mb-3">Simulate payments</h1>
<p class="text-muted">
    The project does not connect to the real M-Pesa. Use this page to send payment confirmation messages
    to the system as if they had arrived from M-Pesa.
</p>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <h2 class="h6">Send one message</h2>
            <form method="POST" action="{{ route('admin.payments.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="pochi_number">Pochi la Biashara number that received the payment</label>
                    <input type="text" id="pochi_number" name="pochi_number" list="pochi-list" value="{{ old('pochi_number') }}"
                           class="form-control @error('pochi_number') is-invalid @enderror" placeholder="0712345678" required>
                    <datalist id="pochi-list">
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->pochi_number }}">{{ $vehicle->plate_number }}</option>
                        @endforeach
                    </datalist>
                    @error('pochi_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="message">Message</label>
                    <textarea id="message" name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                              placeholder="QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00." required>{{ old('message') }}</textarea>
                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-dark">Send message</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h2 class="h6">Create sample payments</h2>
            <p class="small text-muted">Creates several messages for one vehicle and processes each one. Useful for filling the ledger.</p>
            <form method="POST" action="{{ route('admin.payments.generate') }}">
                @csrf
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
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label" for="count">How many</label>
                        <input type="number" id="count" name="count" value="{{ old('count', 10) }}" min="1" max="50"
                               class="form-control @error('count') is-invalid @enderror" required>
                        @error('count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label" for="amount">Fare (KES)</label>
                        <input type="number" step="0.01" id="amount" name="amount" value="{{ old('amount', 50) }}"
                               class="form-control @error('amount') is-invalid @enderror" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-dark">Create sample payments</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
