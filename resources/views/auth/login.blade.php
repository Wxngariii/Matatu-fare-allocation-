@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<div class="row justify-content-center pt-lg-4">
    <div class="col-lg-9">
        <div class="card login-card">
            <div class="row g-0">
                <div class="col-md-5 login-side d-flex flex-column justify-content-center">
                    <div class="fs-1 mb-2"><i class="bi bi-bus-front-fill"></i></div>
                    <h1 class="h3 fw-bold mb-1">Fare Allocation</h1>
                    <p class="mb-0" style="opacity:.85">for Nairobi matatu Saccos</p>

                    <div class="feature"><i class="bi bi-lightning-charge-fill"></i><span>Every fare is split between the owner and the Sacco the moment it is paid.</span></div>
                    <div class="feature"><i class="bi bi-journal-check"></i><span>A permanent ledger that nobody can edit or delete.</span></div>
                    <div class="feature"><i class="bi bi-phone"></i><span>Passengers keep paying with Pochi la Biashara. No app needed.</span></div>
                </div>

                <div class="col-md-7">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1">Welcome back</h2>
                        <p class="text-muted mb-4">Log in to continue.</p>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-dark w-100 py-2">Log in</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
