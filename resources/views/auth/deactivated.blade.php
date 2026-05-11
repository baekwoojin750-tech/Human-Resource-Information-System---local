{{-- resources/views/auth/deactivated.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Account Deactivated — {{ config('app.name', 'NexusFile') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: #091a4a;
            color: #ffffff;
            min-height: 100%;
        }

        /* Background layers */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background: url("/images/bg.jpg") center / cover no-repeat;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed; inset: 0; z-index: 1;
            background: linear-gradient(
                135deg,
                rgba(4,12,40,0.95) 0%,
                rgba(7,20,60,0.93) 50%,
                rgba(10,28,80,0.91) 100%
            );
            pointer-events: none;
        }

        .page {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        /* Card */
        .card {
            width: 100%;
            max-width: 480px;
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(28px) saturate(160%);
            -webkit-backdrop-filter: blur(28px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 24px;
            box-shadow: 0 0 0 1px rgba(255,255,255,0.05),
                        0 24px 60px rgba(0,0,0,0.50),
                        inset 0 1px 0 rgba(255,255,255,0.10);
            overflow: hidden;
            text-align: center;
        }

        /* Top accent bar */
        .card-bar {
            height: 4px;
            background: linear-gradient(to right, #ef4444, #f87171);
        }

        .card-body {
            padding: 48px 40px 40px;
        }

        /* Icon bubble */
        .icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(239,68,68,0.12);
            border: 2px solid rgba(239,68,68,0.30);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .icon-wrap svg {
            width: 36px;
            height: 36px;
            stroke: #f87171;
        }

        /* PSA logo/seal */
        .seal-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .seal-img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid rgba(255,255,255,0.20);
        }
        .seal-label {
            font-family: 'Libre Baskerville', serif;
            font-size: 12px;
            font-weight: 700;
            color: rgba(255,255,255,0.70);
            letter-spacing: 0.04em;
            line-height: 1.3;
            text-align: left;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
            margin-bottom: 10px;
        }

        .sub {
            font-size: 14px;
            color: rgba(255,255,255,0.60);
            line-height: 1.65;
            margin-bottom: 32px;
        }

        .sub strong {
            color: rgba(255,255,255,0.85);
            font-weight: 600;
        }

        /* Info box */
        .info-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.22);
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 28px;
            text-align: left;
        }
        .info-box-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: rgba(255,255,255,0.65);
            line-height: 1.6;
        }
        .info-box-row svg {
            width: 15px;
            height: 15px;
            stroke: #f87171;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Back to login button */
        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 20px;
            background: #f5c518;
            color: #091a4a;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
            box-shadow: 0 4px 18px rgba(245,197,24,0.30);
        }
        .btn-back:hover {
            background: #fde68a;
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(245,197,24,0.45);
        }
        .btn-back svg {
            width: 16px;
            height: 16px;
        }

        /* Footer note */
        .footer-note {
            margin-top: 24px;
            font-size: 12px;
            color: rgba(255,255,255,0.30);
        }

        @media (max-width: 480px) {
            .card-body  { padding: 36px 24px 28px; }
            h1          { font-size: 19px; }
            .icon-wrap  { width: 68px; height: 68px; }
            .icon-wrap svg { width: 28px; height: 28px; }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="card">
        <div class="card-bar"></div>
        <div class="card-body">

            {{-- PSA Brand --}}
            <div class="seal-wrap">
                <img src="{{ asset('images/1.png') }}" alt="PSA Seal" class="seal-img">
                <div class="seal-label">Philippine Statistics Authority<br><span style="font-weight:400;font-size:11px;">PSA Davao Del Sur</span></div>
            </div>

            {{-- Icon --}}
            <div class="icon-wrap">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                </svg>
            </div>

            <h1>Account Deactivated</h1>

            <p class="sub">
                Your account has been <strong>deactivated</strong> by an administrator
                and you can no longer access this system.
            </p>

            {{-- Info box --}}
            <div class="info-box">
                <div class="info-box-row">
                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    If you believe this is a mistake, please contact your administrator
                    to have your account reactivated.
                </div>
            </div>

            {{-- Back to login --}}
            @php
                $loginRoute = auth('admin')->check() ? 'admin.login' : (auth('employee')->check() ? 'employee.login' : 'admin.login');
            @endphp
            <a href="{{ route($loginRoute) }}" class="btn-back">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
                Back to Login
            </a>

            <div class="footer-note">
                &copy; {{ date('Y') }} Philippine Statistics Authority. All rights reserved.
            </div>

        </div>
    </div>
</div>

</body>
</html>