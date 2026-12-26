@php
    $org = \App\Models\Organization::first();
    $companyName = \App\Models\Setting::get('login_title', 'Jeans Manufacturing Company Ltd.');
    $companyBadge = \App\Models\Setting::get('login_badge', 'Enterprise ERP');
    $companySubtitle = \App\Models\Setting::get('login_subtitle', $org?->sub_title ?? ($org?->tagline ?? 'Industrial Denim Manufacturing & Business Intelligence Suite'));
    $loginButtonText = \App\Models\Setting::get('login_button_text', 'Sign In to Workspace');
    $companyLogo = $org?->logo ? asset('storage/' . $org->logo) : null;

    $adminUser = \App\Models\User::where('role', 'Super Admin')->first() ?? \App\Models\User::first();
    $adminEmail = $adminUser?->email ?? 'admin@jmcl.com';

    $salesUser = \App\Models\User::where('role', 'like', '%Sales%')->first();
    $salesEmail = $salesUser?->email ?? 'sales@jmcl.com';

    $financeUser = \App\Models\User::where('role', 'like', '%Account%')->first();
    $financeEmail = $financeUser?->email ?? 'accountant@jmcl.com';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#101C32">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="JMCL ERP">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $companyName }} – Workspace Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($companyLogo)
        <link rel="icon" type="image/png" href="{{ $companyLogo }}">
        <link rel="apple-touch-icon" href="{{ $companyLogo }}">
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { min-height: 100%; overflow-x: hidden; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
            padding: 16px;
            overflow-x: hidden;
            position: relative;
            background: #070C17;
            color: #172033;
        }
        /* React Bits Aurora-inspired subtle background glow */
        .aurora-bg {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
            background: radial-gradient(circle at 15% 15%, #172641 0%, #0C1526 55%, #070C17 100%);
        }
        .aurora-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: 0.34;
            will-change: transform;
        }
        .aurora-orb-1 {
            width: 520px;
            height: 520px;
            top: -160px;
            left: -120px;
            background: radial-gradient(circle, #315ECA 0%, transparent 70%);
            animation: auroraDriftA 16s ease-in-out infinite alternate;
        }
        .aurora-orb-2 {
            width: 460px;
            height: 460px;
            bottom: -150px;
            right: -100px;
            background: radial-gradient(circle, #159B72 0%, transparent 70%);
            animation: auroraDriftB 20s ease-in-out infinite alternate;
        }
        @keyframes auroraDriftA {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(60px, 40px, 0) scale(1.1); }
        }
        @keyframes auroraDriftB {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-50px, -35px, 0) scale(1.08); }
        }
        @keyframes cardEnter {
            0% { opacity: 0; transform: translate3d(0, 14px, 0) scale(0.99); }
            100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes featEnter {
            0% { opacity: 0; transform: translate3d(-10px, 0, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        [x-cloak] { display: none !important; }
        .login-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 920px;
            margin: auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            border-radius: 18px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 24px 60px rgba(3, 7, 18, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: cardEnter 450ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @media (min-width: 820px) {
            .login-shell { grid-template-columns: 43% 57%; }
        }
        .login-brand {
            position: relative;
            background:
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(160deg, #101C32 0%, #172641 100%);
            background-size: 28px 28px, 28px 28px, 100% 100%;
            color: #FFFFFF;
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 28px;
        }
        .login-logo-row { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .login-logo-pill {
            background: #FFFFFF;
            border-radius: 10px;
            padding: 6px 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .login-logo-pill img { max-height: 36px; width: auto; max-width: 120px; object-fit: contain; display: block; }
        .login-badge {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 9999px;
            background: rgba(49, 94, 202, 0.25);
            color: #93C5FD;
            border: 1px solid rgba(147, 197, 253, 0.35);
        }
        .login-brand h1 { font-size: 20px; font-weight: 800; line-height: 1.3; margin: 0; color: #FFFFFF; }
        .login-brand .sub { font-size: 12.5px; color: #CBD5E1; margin: 8px 0 0; line-height: 1.55; }
        .login-features { display: grid; gap: 10px; margin-top: 24px; }
        .login-feat {
            position: relative;
            overflow: hidden;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.09);
            transition: border-color 200ms ease, transform 200ms ease;
            animation: featEnter 420ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .login-feat:nth-child(1) { animation-delay: 90ms; }
        .login-feat:nth-child(2) { animation-delay: 160ms; }
        .login-feat:nth-child(3) { animation-delay: 230ms; }
        .login-feat::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(240px circle at var(--mx, 50%) var(--my, 50%), rgba(96, 165, 250, 0.16), transparent 65%);
            opacity: 0;
            transition: opacity 220ms ease;
            pointer-events: none;
        }
        .login-feat:hover {
            border-color: rgba(147, 197, 253, 0.35);
            transform: translateY(-1px);
        }
        .login-feat:hover::before { opacity: 1; }
        .login-feat strong { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; color: #FFFFFF; }
        .login-feat p { margin: 4px 0 0; font-size: 11px; color: #94A3B8; line-height: 1.45; }
        .dot { width: 8px; height: 8px; border-radius: 9999px; flex-shrink: 0; }
        .login-brand-foot {
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #94A3B8;
        }
        .login-form-pane {
            background: #FFFFFF;
            padding: 38px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 819px) {
            body { padding: 12px; }
            .login-brand { padding: 20px 20px; gap: 0; }
            .login-logo-row { margin-bottom: 10px; }
            .login-brand h1 { font-size: 17px; }
            .login-brand .sub { font-size: 11.5px; margin-top: 4px; }
            .login-features, .login-brand-foot { display: none; }
            .login-form-pane { padding: 24px 20px; }
            .login-form-pane h2 { font-size: 19px; }
            .login-form-pane .hint { margin-bottom: 16px; }
        }
        .eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #315ECA; }
        .login-form-pane h2 { font-size: 21px; font-weight: 800; color: #172033; margin: 4px 0 4px; }
        .login-form-pane .hint { font-size: 12.5px; color: #748096; margin: 0 0 22px; }
        .field { margin-bottom: 16px; }
        .field-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .field label { display: block; font-size: 12px; font-weight: 700; color: #172033; }
        .field input[type="email"], .field input[type="password"], .field input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            font-size: 13.5px;
            color: #172033;
            transition: border-color 150ms ease, box-shadow 150ms ease, background 150ms ease;
        }
        .field input:focus {
            outline: none;
            background: #FFFFFF;
            border-color: #315ECA;
            box-shadow: 0 0 0 3px rgba(49, 94, 202, 0.14);
        }
        .show-btn { border: 0; background: none; padding: 0; font-size: 11.5px; font-weight: 600; color: #315ECA; cursor: pointer; }
        .show-btn:hover { text-decoration: underline; }
        .login-opts { display: flex; align-items: center; justify-content: space-between; margin: 4px 0 18px; font-size: 12px; color: #475569; }
        .login-opts label { display: inline-flex; align-items: center; gap: 7px; cursor: pointer; font-weight: 500; }
        .submit-btn {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 11px 16px;
            border: 0;
            border-radius: 10px;
            background: #315ECA;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 150ms ease, transform 150ms ease, box-shadow 150ms ease;
        }
        .submit-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transition: left 480ms ease;
            pointer-events: none;
        }
        .submit-btn:hover {
            background: #172641;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(49, 94, 202, 0.28);
        }
        .submit-btn:hover::after { left: 140%; }
        .submit-btn:active { transform: translateY(0); }
        .demo-box { margin-top: 24px; padding-top: 18px; border-top: 1px solid #E6EAF0; }
        .demo-box p { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #748096; margin: 0 0 10px; }
        .demo-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .demo-card {
            min-width: 0;
            text-align: left;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #E6EAF0;
            background: #F5F7FB;
            cursor: pointer;
            transition: border-color 140ms ease, background 140ms ease, transform 140ms ease;
        }
        .demo-card:hover { border-color: #315ECA; background: #EFF6FF; transform: translateY(-1px); }
        @media (prefers-reduced-motion: reduce) {
            .aurora-orb, .login-shell, .login-feat { animation: none !important; }
            .submit-btn, .demo-card, .login-feat { transition: none !important; }
            .submit-btn::after, .login-feat::before { display: none !important; }
        }
        .demo-card strong { display: block; font-size: 12px; font-weight: 700; color: #172033; }
        .demo-card span { display: block; font-size: 10.5px; color: #748096; margin-top: 1px; }
        .alert-err { margin-bottom: 16px; padding: 10px 12px; border-radius: 10px; background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; font-size: 12px; font-weight: 500; }
        .alert-info { margin-bottom: 16px; padding: 10px 12px; border-radius: 10px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1D4ED8; font-size: 12px; font-weight: 500; }
    </style>
</head>
<body>
<div class="aurora-bg" aria-hidden="true">
    <div class="aurora-orb aurora-orb-1"></div>
    <div class="aurora-orb aurora-orb-2"></div>
</div>

<div class="login-shell" x-data="{ email: '{{ $adminEmail }}', password: 'password', showPass: false }">
    <!-- Left Brand Panel -->
    <div class="login-brand">
        <div>
            <div class="login-logo-row">
                @if(!empty($companyLogo))
                    <div class="login-logo-pill">
                        <img src="{{ $companyLogo }}" alt="{{ $companyName }}">
                    </div>
                @endif
                @if(!empty($companyBadge))
                    <span class="login-badge">{{ $companyBadge }}</span>
                @endif
            </div>

            <h1>{{ $companyName }}</h1>
            <p class="sub">{{ $companySubtitle }}</p>

            <div class="login-features">
                <div class="login-feat">
                    <strong><span class="dot" style="background:#159B72;"></span> Live Department Operations</strong>
                    <p>Real-time Store, Production, Washing, Dyeing &amp; Sales monitoring.</p>
                </div>
                <div class="login-feat">
                    <strong><span class="dot" style="background:#3B82F6;"></span> QR, Barcode &amp; A4 PDF Suite</strong>
                    <p>Automated labels, thermal slips, invoices &amp; Excel exports.</p>
                </div>
                <div class="login-feat">
                    <strong><span class="dot" style="background:#E6A23C;"></span> Enterprise Security &amp; Backups</strong>
                    <p>Active firewall, RBAC lock, audit trail &amp; daily folder backups.</p>
                </div>
            </div>
        </div>

        <div class="login-brand-foot">
            <span>256-bit SSL Secured</span>
            <span>Multi-Store ERP</span>
        </div>
    </div>

    <!-- Right Sign-In Form -->
    <div class="login-form-pane">
        <span class="eyebrow">Workspace Authentication</span>
        <h2>Sign In to Your Account</h2>
        <p class="hint">Enter your authorized staff credentials to continue.</p>

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('info'))
            <div class="alert-info">{{ session('info') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="field">
                <label>Business Email</label>
                <input type="email" name="email" x-model="email" required placeholder="name@company.com">
            </div>

            <div class="field">
                <div class="field-head">
                    <label>Password</label>
                    <button type="button" class="show-btn" @click="showPass = !showPass" x-text="showPass ? 'Hide password' : 'Show password'"></button>
                </div>
                <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required placeholder="••••••••">
            </div>

            <div class="login-opts">
                <label>
                    <input type="checkbox" name="remember" checked>
                    <span>Keep me signed in</span>
                </label>
                <span style="color:#94A3B8;font-size:11px;">Default: password</span>
            </div>

            <button type="submit" class="submit-btn">
                <span>{{ $loginButtonText }}</span>
                <span>&rarr;</span>
            </button>
        </form>

        <div class="demo-box">
            <p>Quick Access Profiles</p>
            <div class="demo-grid">
                <button type="button" class="demo-card" @click="email = '{{ $adminEmail }}'; password = 'password'">
                    <strong>Admin</strong>
                    <span>Super Admin</span>
                </button>
                <button type="button" class="demo-card" @click="email = '{{ $salesEmail }}'; password = 'password'">
                    <strong>Sales</strong>
                    <span>POS &amp; CRM</span>
                </button>
                <button type="button" class="demo-card" @click="email = '{{ $financeEmail }}'; password = 'password'">
                    <strong>Finance</strong>
                    <span>Accounts</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.login-feat').forEach((card) => {
    card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
    });
});
</script>
</body>
</html>
