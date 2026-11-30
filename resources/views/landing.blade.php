<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fare Allocation System for matatu Saccos</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0b6e4f; --brand-dark: #07503a; --brand-soft: #e3f2ec;
            --accent: #f5a524; --ink: #1c2b33; --muted: #6b7c85;
            --bs-body-font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-body-color: var(--ink);
        }
        html { scroll-behavior: smooth; }
        body { background: #fff; }

        .top-nav { position: absolute; top: 0; left: 0; right: 0; z-index: 10; padding: 1.1rem 0; }
        .top-nav .brand { color: #fff; font-weight: 700; font-size: 1.15rem; text-decoration: none; }
        .top-nav .brand i { color: var(--accent); }
        .top-nav a.link { color: rgba(255,255,255,.85); text-decoration: none; margin-right: 1.4rem; font-size: .95rem; }
        .top-nav a.link:hover { color: #fff; }

        .hero-wrap {
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,.08) 0, transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(245,165,36,.18) 0, transparent 35%),
                linear-gradient(135deg, #052e22 0%, #0b6e4f 60%, #0f9d71 100%);
            color: #fff; padding: 8rem 0 5.5rem; position: relative; overflow: hidden;
        }
        .hero-wrap h1 { font-size: clamp(2.2rem, 5vw, 3.6rem); font-weight: 800; line-height: 1.08; letter-spacing: -.02em; }
        .hero-wrap h1 span { color: var(--accent); }
        .hero-wrap .lead { color: rgba(255,255,255,.82); max-width: 34rem; }
        .btn-accent { background: var(--accent); border: 0; color: #2b1d00; font-weight: 700; border-radius: 12px; padding: .8rem 1.6rem; }
        .btn-accent:hover { background: #ffb73d; color: #2b1d00; }
        .btn-glass { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.3); color: #fff; border-radius: 12px; padding: .8rem 1.6rem; font-weight: 500; }
        .btn-glass:hover { background: rgba(255,255,255,.22); color: #fff; }

        .pay-card {
            background: #fff; color: var(--ink); border-radius: 24px; padding: 1.6rem; max-width: 330px;
            box-shadow: 0 30px 60px rgba(0,0,0,.3); transform: rotate(2deg); margin-left: auto;
        }
        .pay-card .plate {
            display: inline-block; background: #ffe066; border: 2px solid #1c2b33; border-radius: 8px;
            padding: .15rem .7rem; font-weight: 800; letter-spacing: .08em;
        }
        .qr-box svg { width: 100%; height: auto; display: block; }
        .bus { width: 100%; max-width: 330px; display: block; margin: 0 0 .6rem auto; }

        section.block { padding: 4.5rem 0; }
        .eyebrow { color: var(--brand); font-weight: 700; text-transform: uppercase; letter-spacing: .12em; font-size: .78rem; }
        .section-title { font-weight: 800; letter-spacing: -.01em; }

        .feature { border: 0; border-radius: 20px; background: #f3f8f6; padding: 1.6rem; height: 100%; transition: transform .15s ease, box-shadow .15s ease; }
        .feature:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(28,43,51,.1); }
        .feature .ico {
            width: 52px; height: 52px; border-radius: 15px; background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 1rem;
        }
        .step-num {
            width: 46px; height: 46px; border-radius: 50%; background: var(--accent); color: #2b1d00;
            display: flex; align-items: center; justify-content: center; font-weight: 800; flex: none;
        }
        .dark-band { background: #0d1f1a; color: #fff; }
        .role-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 20px; padding: 1.6rem; height: 100%; }
        .role-card i { color: var(--accent); font-size: 1.7rem; }
        .role-card p { color: rgba(255,255,255,.7); margin: 0; }
        footer { background: #08130f; color: rgba(255,255,255,.6); padding: 1.6rem 0; font-size: .9rem; }
    </style>
</head>
<body>

<div class="top-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ url('/') }}" class="brand"><i class="bi bi-bus-front-fill me-2"></i>Fare Allocation</a>
        <div class="d-flex align-items-center">
            <a href="#how" class="link d-none d-md-inline">How it works</a>
            <a href="#features" class="link d-none d-md-inline">Features</a>
            <a href="#users" class="link d-none d-md-inline">Who it is for</a>
            <a href="{{ route('login') }}" class="btn btn-accent btn-sm px-4">Log in</a>
        </div>
    </div>
</div>

<header class="hero-wrap">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="mb-3"><span class="badge rounded-pill text-bg-light px-3 py-2"><i class="bi bi-stars me-1"></i>For Nairobi matatu Saccos</span></div>
                <h1>Every fare, split <span>fairly</span>. The moment it is paid.</h1>
                <p class="lead mt-3 mb-4">
                    Passengers pay the owner's Pochi la Biashara. The system reads each payment, takes the Sacco's fee
                    by the Sacco's own rules, and records both shares in a ledger that nobody can change.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-accent btn-lg">Log in</a>
                    <a href="#how" class="btn btn-glass btn-lg">See how it works</a>
                </div>
            </div>

            <div class="col-lg-5">
                <svg class="bus" viewBox="0 0 320 130" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="8" y="14" width="296" height="86" rx="20" fill="#ffffff"/>
                    <rect x="8" y="64" width="296" height="14" fill="#f5a524"/>
                    <rect x="26" y="28" width="46" height="28" rx="6" fill="#bfe3d4"/>
                    <rect x="82" y="28" width="46" height="28" rx="6" fill="#bfe3d4"/>
                    <rect x="138" y="28" width="46" height="28" rx="6" fill="#bfe3d4"/>
                    <rect x="194" y="28" width="46" height="28" rx="6" fill="#bfe3d4"/>
                    <path d="M252 28h36a8 8 0 0 1 8 8v20h-44z" fill="#bfe3d4"/>
                    <circle cx="78" cy="102" r="19" fill="#1c2b33"/><circle cx="78" cy="102" r="8" fill="#cbd5d1"/>
                    <circle cx="238" cy="102" r="19" fill="#1c2b33"/><circle cx="238" cy="102" r="8" fill="#cbd5d1"/>
                </svg>

                <div class="pay-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="plate">KAA 111A</span>
                        <small class="text-muted">Sample card</small>
                    </div>
                    <div class="qr-box" id="hero-qr"></div>
                    <div class="text-center mt-3">
                        <div class="small text-muted">Pochi la Biashara</div>
                        <div class="h5 fw-bold mb-0">0722 000 111</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="block" id="features">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Features</div>
            <h2 class="section-title">Everything a Sacco needs to share fares clearly</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-lightning-charge"></i></div><h3 class="h5 fw-bold">Instant split</h3><p class="text-muted mb-0">Each payment is divided between the owner and the Sacco using a fee per passenger, a percentage or a daily target.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-journal-check"></i></div><h3 class="h5 fw-bold">A ledger that cannot be changed</h3><p class="text-muted mb-0">Every payment and its split is kept permanently. Entries cannot be edited or deleted.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-shield-check"></i></div><h3 class="h5 fw-bold">No double counting</h3><p class="text-muted mb-0">A payment code that was already recorded is rejected, so no fare is counted twice.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-inbox"></i></div><h3 class="h5 fw-bold">Exceptions are held for review</h3><p class="text-muted mb-0">Unreadable messages and unknown numbers wait for the administrator instead of being guessed.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-receipt"></i></div><h3 class="h5 fw-bold">Statements and settlement</h3><p class="text-muted mb-0">Fee statements are produced for each period, with overdue balances flagged.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="feature"><div class="ico"><i class="bi bi-qr-code"></i></div><h3 class="h5 fw-bold">Payment card for every vehicle</h3><p class="text-muted mb-0">A printable card with a QR code carries the vehicle's Pochi number, so passengers pay the right one.</p></div></div>
        </div>
    </div>
</section>

<section class="block" id="how" style="background:#f3f8f6">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">How it works</div>
            <h2 class="section-title">From a passenger's payment to a settled fee</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3"><div class="d-flex gap-3"><div class="step-num">1</div><div><h3 class="h6 fw-bold">Passenger pays</h3><p class="text-muted small mb-0">The fare is sent to the vehicle's Pochi la Biashara number.</p></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="d-flex gap-3"><div class="step-num">2</div><div><h3 class="h6 fw-bold">System reads it</h3><p class="text-muted small mb-0">The confirmation message gives the code, amount and time. In this prototype the messages are simulated.</p></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="d-flex gap-3"><div class="step-num">3</div><div><h3 class="h6 fw-bold">Fare is split</h3><p class="text-muted small mb-0">The Sacco's rule is applied and both shares are saved in the ledger.</p></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="d-flex gap-3"><div class="step-num">4</div><div><h3 class="h6 fw-bold">Fees are settled</h3><p class="text-muted small mb-0">The owner pays the Sacco's fee and the administrator confirms it.</p></div></div></div>
        </div>
    </div>
</section>

<section class="block dark-band" id="users">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow" style="color:var(--accent)">Who it is for</div>
            <h2 class="section-title">One system, three views</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="role-card"><i class="bi bi-building"></i><h3 class="h5 fw-bold mt-3">Sacco administrator</h3><p>Registers vehicles, sets the fee rules, reviews held messages, and confirms settlements.</p></div></div>
            <div class="col-md-4"><div class="role-card"><i class="bi bi-person-badge"></i><h3 class="h5 fw-bold mt-3">Vehicle owner</h3><p>Sees every payment and their share as it happens, and records what they pay the Sacco.</p></div></div>
            <div class="col-md-4"><div class="role-card"><i class="bi bi-person-vcard"></i><h3 class="h5 fw-bold mt-3">Crew</h3><p>Has a read-only view of the day's collections for their vehicle.</p></div></div>
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('login') }}" class="btn btn-accent btn-lg">Log in to continue</a>
        </div>
    </div>
</section>

<footer>
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span><i class="bi bi-bus-front-fill me-2"></i>Fare Allocation System</span>
        <span>Project prototype &middot; payments are simulated</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
<script>
    (function () {
        var qr = qrcode(0, 'M');
        qr.addData(@json("Pochi la Biashara: 0722000111\nVehicle: KAA 111A (sample)"));
        qr.make();
        document.getElementById('hero-qr').innerHTML = qr.createSvgTag(6, 2);
    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
