<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — PSA Davao Del Sur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --navy:       #0d2461;
        --navy-deep:  #091a4a;
        --navy-mid:   #163080;
        --gold:       #f5c518;
        --gold-dark:  #d4a017;
        --white:      #ffffff;
        --white-dim:  rgba(255,255,255,0.78);
        --white-mute: rgba(255,255,255,0.48);
        --white-faint:rgba(255,255,255,0.10);
    }

    html, body {
        height: 100%;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--navy-deep);
        color: var(--white);
        overflow: hidden;
    }

    .page-bg {
        position: fixed; inset: 0; z-index: 0;
        background: url("{{ asset('images/bg.jpg') }}") center / cover no-repeat;
        overflow: hidden;
    }
    .page-bg::before {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(
            135deg,
            rgba(4,12,40,0.91) 0%,
            rgba(7,20,60,0.89) 50%,
            rgba(10,28,80,0.87) 100%
        );
    }
    .glow-1 {
        position: absolute;
        width: 600px; height: 600px; border-radius: 50%;
        background: radial-gradient(circle, rgba(245,197,24,0.10) 0%, transparent 68%);
        top: -100px; left: -100px;
        animation: drift1 14s ease-in-out infinite alternate;
    }
    .glow-2 {
        position: absolute;
        width: 500px; height: 500px; border-radius: 50%;
        background: radial-gradient(circle, rgba(99,140,220,0.09) 0%, transparent 65%);
        bottom: -80px; right: -80px;
        animation: drift2 18s ease-in-out infinite alternate;
    }
    .glow-3 {
        position: absolute;
        width: 350px; height: 350px; border-radius: 50%;
        background: radial-gradient(circle, rgba(245,197,24,0.07) 0%, transparent 65%);
        top: 55%; left: 48%;
        transform: translate(-50%, -50%);
        animation: drift1 20s ease-in-out infinite alternate-reverse;
    }
    @keyframes drift1 {
        from { transform: translate(0,0) scale(1); }
        to   { transform: translate(40px, 30px) scale(1.1); }
    }
    @keyframes drift2 {
        from { transform: translate(0,0) scale(1); }
        to   { transform: translate(-30px, -20px) scale(1.08); }
    }

    .layout {
        position: relative; z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        height: 100vh;
    }

    .v-divider {
        position: absolute;
        top: 8%; bottom: 8%; left: 50%;
        width: 1px;
        background: linear-gradient(to bottom,
            transparent,
            rgba(245,197,24,0.35) 25%,
            rgba(245,197,24,0.35) 75%,
            transparent);
        z-index: 5;
    }

    .panel-left {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 48px 56px;
        animation: fadeUp 0.9s ease both;
    }

    .seal-wrap {
        position: relative;
        width: 110px; height: 110px;
        margin-bottom: 32px;
    }
    .seal-wrap::before,
    .seal-wrap::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: transparent;
        border: 2px solid rgba(255,255,255,0.35);
        inset: -10px;
        animation: sealPulse 2.8s ease-out infinite;
    }
    .seal-wrap::after {
        inset: -20px;
        border-color: rgba(255,255,255,0.18);
        animation-delay: 0.6s;
    }
    .seal-ring3 {
        position: absolute;
        border-radius: 50%;
        background: transparent;
        border: 1.5px solid rgba(255,255,255,0.10);
        inset: -32px;
        animation: sealPulse 2.8s ease-out infinite;
        animation-delay: 1.2s;
    }
    @keyframes sealPulse {
        0%   { transform: scale(0.92); opacity: 0.9; }
        60%  { transform: scale(1.05); opacity: 0.4; }
        100% { transform: scale(1.14); opacity: 0; }
    }

    .seal-glow {
        position: absolute;
        width: 90px; height: 24px;
        bottom: -14px; left: 50%;
        transform: translateX(-50%);
        background: rgba(255,255,255,0.22);
        border-radius: 50%;
        filter: blur(10px);
        animation: glowPulse 2.8s ease-in-out infinite;
    }
    @keyframes glowPulse {
        0%, 100% { opacity: 0.5; transform: translateX(-50%) scaleX(0.9); }
        50%       { opacity: 1;   transform: translateX(-50%) scaleX(1.1); }
    }

    .seal-img {
        position: relative; z-index: 2;
        width: 110px; height: 110px;
        border-radius: 50%;
        border: 2.5px solid rgba(245,197,24,0.5);
        background: rgba(255,255,255,0.08);
        object-fit: cover;
        mix-blend-mode: screen;
        box-shadow:
            0 0 0 4px rgba(255,255,255,0.07),
            0 8px 32px rgba(0,0,0,0.35);
        animation: sealFloat 4s ease-in-out infinite;
    }
    @keyframes sealFloat {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-6px); }
    }

    .province {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.3rem, 2.5vw, 1.85rem);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        margin-bottom: 4px;
        text-shadow: 0 2px 12px rgba(0,0,0,0.6), 0 0 40px rgba(0,0,0,0.4);
        animation: fadeUp 1s 0.15s ease both;
    }
    .office-label {
        font-size: 0.68rem;
        font-weight: 600;
        color: rgba(255,255,255,0.88);
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin-bottom: 28px;
        text-shadow: 0 1px 8px rgba(0,0,0,0.5);
        animation: fadeUp 1s 0.2s ease both;
    }

    .headline {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: clamp(1.35rem, 2.4vw, 2rem);
        font-weight: 700;
        color: #f5c518;
        line-height: 1.25;
        margin-bottom: 14px;
        text-shadow: 0 2px 8px rgba(0,0,0,0.6), 0 0 32px rgba(245,197,24,0.35);
        animation: fadeUp 1s 0.24s ease both;
    }

    .gold-rule {
        width: 44px; height: 2.5px;
        background: var(--gold);
        border-radius: 2px;
        margin: 0 auto 22px;
        opacity: 0.65;
        animation: fadeUp 1s 0.27s ease both;
    }

    .sub-text {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.92);
        line-height: 1.75;
        max-width: 310px;
        margin-bottom: 28px;
        text-shadow: 0 1px 6px rgba(0,0,0,0.55);
        animation: fadeUp 1s 0.3s ease both;
    }

    .features {
        display: flex; flex-direction: column; gap: 9px;
        text-align: left;
        animation: fadeUp 1s 0.34s ease both;
    }
    .feature {
        display: flex; align-items: center; gap: 10px;
    }
    .feature-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: var(--gold); flex-shrink: 0;
    }
    .feature span {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.92);
        text-shadow: 0 1px 6px rgba(0,0,0,0.5);
    }

    .url-label {
        margin-top: 28px;
        font-size: 0.68rem;
        color: rgba(255,255,255,0.70);
        letter-spacing: 0.06em;
        text-shadow: 0 1px 6px rgba(0,0,0,0.5);
        animation: fadeUp 1s 0.38s ease both;
    }

    .panel-right {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 52px;
        animation: fadeUp 0.9s 0.1s ease both;
    }

    .glass-card {
        width: 100%;
        max-width: 410px;
        background: rgba(255,255,255,0.10);
        backdrop-filter: blur(28px) saturate(160%);
        -webkit-backdrop-filter: blur(28px) saturate(160%);
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 24px;
        padding: 40px 36px 32px;
        box-shadow:
            0 8px 32px rgba(0,0,0,0.28),
            0 2px 8px rgba(0,0,0,0.15),
            inset 0 1px 0 rgba(255,255,255,0.18);
        animation: cardIn 0.75s 0.22s cubic-bezier(.22,1,.36,1) both;
        position: relative;
        overflow: hidden;
    }
    .glass-card::before {
        content: '';
        position: absolute;
        top: 0; left: 10%; right: 10%; height: 1px;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.45), transparent);
        border-radius: 50%;
    }
    @keyframes cardIn {
        from { opacity: 0; transform: translateY(28px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .card-org {
        text-align: center;
        margin-bottom: 20px;
    }
    .card-org-name {
        font-family: 'Trajan Pro', 'Trajan', 'Times New Roman', 'Big Caslon', Georgia, serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #f5c518;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 6px;
        text-shadow: 0 2px 12px rgba(245,197,24,0.4), 0 0 30px rgba(245,197,24,0.2);
    }
    /* ── UPDATED: sub text now white ── */
    .card-org-sub {
        font-size: 0.72rem;
        color: #ffffff;
        line-height: 1.55;
        font-weight: 400;
    }

    .card-rule {
        height: 1.5px;
        background: linear-gradient(to right, transparent, rgba(245,197,24,0.55), transparent);
        border-radius: 2px;
        margin-bottom: 22px;
    }

    .error-box {
        background: rgba(252,165,165,0.12);
        border: 1px solid rgba(252,165,165,0.35);
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.78rem;
        color: #fca5a5;
        margin-bottom: 16px;
        display: flex; align-items: center; gap: 8px;
    }

    .form-group { margin-bottom: 15px; }
    /* ── UPDATED: form labels now white ── */
    .form-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 7px;
    }
    .input-wrap { position: relative; }
    .input-wrap .field-icon {
        position: absolute;
        left: 13px; top: 50%;
        transform: translateY(-50%);
        width: 15px; height: 15px;
        stroke: rgba(255,255,255,0.4);
        fill: none;
        pointer-events: none;
        transition: stroke 0.2s;
    }
    .form-input {
        width: 100%;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 10px;
        color: var(--white);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.86rem;
        padding: 12px 16px 12px 40px;
        outline: none;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }
    .form-input::placeholder { color: rgba(255,255,255,0.28); }
    .form-input:focus {
        border-color: rgba(245,197,24,0.65);
        background: rgba(255,255,255,0.13);
        box-shadow: 0 0 0 3px rgba(245,197,24,0.12);
    }
    .form-input:focus ~ .field-icon { stroke: var(--gold); }
    .input-wrap:focus-within .field-icon { stroke: var(--gold); }

    .toggle-pw {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none; cursor: pointer; padding: 2px;
        display: flex; align-items: center;
    }
    .toggle-pw svg {
        width: 15px; height: 15px;
        stroke: rgba(255,255,255,0.38); fill: none;
        transition: stroke 0.2s;
    }
    .toggle-pw:hover svg { stroke: var(--gold); }

    .form-extras {
        display: flex; align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .remember-wrap {
        display: flex; align-items: center; gap: 7px;
    }
    .remember-wrap input[type="checkbox"] {
        width: 14px; height: 14px;
        accent-color: var(--gold); cursor: pointer;
    }
    /* ── UPDATED: Remember me label — white default, gold hover ── */
    .remember-wrap label {
        font-size: 0.76rem;
        color: #ffffff;
        cursor: pointer;
        transition: color 0.18s;
    }
    .remember-wrap label:hover { color: var(--gold); }

    .forgot-link {
        font-size: 0.76rem; font-weight: 700;
        color: var(--gold); text-decoration: none;
        transition: color 0.18s;
    }
    .forgot-link:hover { color: #fde68a; }

    .btn-login-wrap {
        position: relative;
        width: 100%;
        margin-bottom: 14px;
        transform-style: preserve-3d;
        perspective: 600px;
    }

    .btn-login {
        width: 100%;
        padding: 13px 20px;
        background: var(--gold);
        color: var(--navy-deep);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.88rem; font-weight: 800;
        letter-spacing: 0.09em; text-transform: uppercase;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        display: block;
        transform: skewX(-8deg);
        transition: background 0.2s, box-shadow 0.25s, transform 0.18s;
        box-shadow:
            4px 6px 0px rgba(180,130,0,0.7),
            0 8px 24px rgba(245,197,24,0.35);
    }
    .btn-login .btn-text {
        display: inline-block;
        transform: skewX(8deg);
        pointer-events: none;
    }
    .btn-login:hover {
        background: #fde68a;
        transform: skewX(-8deg) translateY(-3px) scale(1.02);
        box-shadow:
            5px 9px 0px rgba(180,130,0,0.65),
            0 14px 32px rgba(245,197,24,0.45);
    }
    .btn-login:active {
        transform: skewX(-8deg) translateY(1px) scale(0.99);
        box-shadow:
            2px 3px 0px rgba(180,130,0,0.7),
            0 4px 12px rgba(245,197,24,0.3);
    }
    .btn-login .ripple {
        position: absolute; width: 0; height: 0;
        background: rgba(255,255,255,0.3); border-radius: 50%;
        transform: translate(-50%,-50%);
        animation: ripple 0.55s ease-out forwards;
        pointer-events: none;
    }
    @keyframes ripple { to { width: 320px; height: 320px; opacity: 0; } }

    .back-home {
        display: block; text-align: center;
        font-size: 0.78rem; font-weight: 600;
        color: rgba(255,255,255,0.6); text-decoration: none;
        margin-bottom: 18px; transition: color 0.18s;
    }
    .back-home:hover { color: var(--white); }

    .card-footer {
        text-align: center; font-size: 0.67rem;
        color: rgba(255,255,255,0.28);
        border-top: 1px solid rgba(255,255,255,0.10);
        padding-top: 14px;
    }

    .field-error { font-size: 0.7rem; color: #fca5a5; margin-top: 4px; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        html, body { overflow: auto; }
        .layout { grid-template-columns: 1fr; height: auto; min-height: 100vh; }
        .panel-left { padding: 52px 28px 40px; min-height: 55vh; }
        .panel-right { padding: 28px 20px 52px; }
        .v-divider { display: none; }
        .glass-card { padding: 32px 22px 28px; }
    }
    @media (max-width: 480px) {
        .province { font-size: 1.15rem; }
        .headline  { font-size: 1.25rem; }
        .seal-wrap { width: 88px; height: 88px; }
        .seal-img  { width: 88px; height: 88px; }
    }
    </style>
</head>
<body>

<div class="page-bg">
    <div class="glow-1"></div>
    <div class="glow-2"></div>
    <div class="glow-3"></div>
</div>

<div class="layout">

    <div class="v-divider"></div>

    {{-- LEFT: Welcome Panel --}}
    <div class="panel-left">

        <div class="seal-wrap">
            <span class="seal-ring3"></span>
            <div class="seal-glow"></div>
            <img class="seal-img" src="{{ asset('images/1.png') }}" alt="PSA Seal">
        </div>

        <div class="province">Davao Del Sur</div>
        <div class="office-label">Provincial Statistical Office</div>

        <h1 class="headline">
            The Official Human Resource<br>
            Information System of<br>
            PSA Davao del Sur
        </h1>

        <div class="gold-rule"></div>

        <p class="sub-text">
            Easily manage employee records, monitor attendance, process requests, and access HR tools in one centralized system.
        </p>

        <div class="features">
            <div class="feature"><div class="feature-dot"></div><span>Role-based access for admins &amp; employees</span></div>
            <div class="feature"><div class="feature-dot"></div><span>Document management with live tracking</span></div>
            <div class="feature"><div class="feature-dot"></div><span>Department &amp; position management</span></div>
            <div class="feature"><div class="feature-dot"></div><span>Activity logs &amp; full audit trail</span></div>
        </div>

        <div class="url-label">rsso11.psa.gov.ph/davao-del-sur</div>

    </div>

    {{-- RIGHT: Glass Login Form --}}
    <div class="panel-right">
        <div class="glass-card">

            <div class="card-org">
                <div class="card-org-name">PSA Davao Del Sur</div>
                <div class="card-org-sub">
                    Philippines Statistics Authority<br>
                    Human Resources Information Management
                </div>
            </div>

            <div class="card-rule"></div>

            @if ($errors->any())
                <div class="error-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" width="14" height="14" stroke="#fca5a5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif
            @if (session('error'))
                <div class="error-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" width="14" height="14" stroke="#fca5a5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <input class="form-input" type="email" id="email" name="email"
                            value="{{ old('email') }}" placeholder="Enter your email"
                            autocomplete="email" autofocus>
                        <svg class="field-icon" viewBox="0 0 24 24" stroke-width="1.8">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input class="form-input" type="password" id="password" name="password"
                            placeholder="Enter your password" autocomplete="current-password">
                        <svg class="field-icon" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password">
                            <svg id="eyeIcon" viewBox="0 0 24 24" stroke-width="1.8">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-extras">
                    <div class="remember-wrap">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <div class="btn-login-wrap">
                    <button type="submit" class="btn-login" id="submitBtn">
                        <span class="btn-text">Login</span>
                    </button>
                </div>

            </form>

            <div class="card-footer">
                &copy; {{ date('Y') }} Philippine Statistics Authority. All rights reserved.
            </div>

        </div>
    </div>

</div>

<script>
    const togglePw = document.getElementById('togglePw');
    const pwInput  = document.getElementById('password');
    const eyeIcon  = document.getElementById('eyeIcon');
    togglePw.addEventListener('click', () => {
        const isText = pwInput.type === 'text';
        pwInput.type = isText ? 'password' : 'text';
        eyeIcon.innerHTML = isText
            ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    });

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const r = document.createElement('span');
        r.className = 'ripple';
        r.style.left = (e.clientX - rect.left) + 'px';
        r.style.top  = (e.clientY - rect.top)  + 'px';
        this.appendChild(r);
        setTimeout(() => r.remove(), 600);
    });

    document.getElementById('loginForm').addEventListener('submit', function() {
        submitBtn.querySelector('.btn-text').textContent = 'Signing in…';
        submitBtn.disabled      = true;
        submitBtn.style.opacity = '0.8';
    });
</script>

</body>
</html>