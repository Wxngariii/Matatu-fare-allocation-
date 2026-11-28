@extends('layouts.app')

@section('title', 'Sacco settings')

@section('content')
<h1 class="h4 mb-3">Sacco settings</h1>

<div class="card" style="max-width: 560px"><div class="card-body">
    <form method="POST" action="{{ route('admin.sacco.update') }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="name">Sacco name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $sacco->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="settlement_interval">How often owners settle their fees</label>
            <select id="settlement_interval" name="settlement_interval" class="form-select">
                @foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('settlement_interval', $sacco->settlement_interval) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Save</button>
    </form>
</div></div>
@endsection
