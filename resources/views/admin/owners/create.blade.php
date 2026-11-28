@extends('layouts.app')

@section('title', 'Register owner')

@section('content')
<h1 class="h4 mb-3">Register owner</h1>

<div class="card" style="max-width: 560px"><div class="card-body">
    <form method="POST" action="{{ route('admin.owners.store') }}">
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
            <label class="form-label" for="password">Starting password (at least 8 characters)</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-dark">Register owner</button>
        <a href="{{ route('admin.owners.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection
