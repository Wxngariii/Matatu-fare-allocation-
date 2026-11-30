@extends('layouts.app')

@section('title', 'Payment card: ' . $vehicle->plate_number)

@section('content')
<style>
    .qr-large svg { width: 100%; height: auto; display: block; }
    .plate-big {
        display: inline-block; background: #ffe066; border: 3px solid #1c2b33; border-radius: 10px;
        padding: .2rem 1rem; font-weight: 800; letter-spacing: .1em; font-size: 1.6rem;
    }
    @media print {
        .app-nav, .no-print, .alert { display: none !important; }
        body { background: #fff !important; }
        .card { box-shadow: none !important; border: 2px solid #1c2b33 !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h1 class="h4 mb-0">Vehicle payment card</h1>
    <button type="button" class="btn btn-dark" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print card</button>
</div>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card text-center">
            <div class="hero" style="border-radius:16px 16px 0 0; padding:1.1rem">
                <div class="fw-bold"><i class="bi bi-bus-front-fill me-2"></i>{{ $vehicle->sacco->name }}</div>
                <div style="opacity:.85; font-size:.9rem">Pay your fare here</div>
            </div>
            <div class="card-body p-4">
                <span class="plate-big">{{ $vehicle->plate_number }}</span>

                <div class="qr-large mx-auto my-4" id="qr" style="max-width: 260px"></div>

                <div class="text-muted small">Send money to Pochi la Biashara</div>
                <div class="display-6 fw-bold">{{ $vehicle->pochi_number }}</div>
                <div class="text-muted small mt-1">Owner: {{ $vehicle->owner->name }}</div>
            </div>
        </div>
        <p class="small text-muted text-center mt-3 no-print">
            The QR code holds the vehicle's Pochi number and plate number, so a passenger can scan it and
            copy the right number instead of typing it. Stick the printed card inside the vehicle.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
<script>
    (function () {
        var qr = qrcode(0, 'M');
        qr.addData(@json($payload));
        qr.make();
        document.getElementById('qr').innerHTML = qr.createSvgTag(6, 2);
    })();
</script>
@endsection
