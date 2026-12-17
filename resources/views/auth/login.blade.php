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
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $companyName }} – Workspace Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($companyLogo)
        <link rel="icon" type="image/png" href="{{ $companyLogo }}">
    @endif
    <style>
        body { font-family: 'Inter', -apple-system, sans-serif; background: radial-gradient(circle at top left, #172641 0%, #0B1324 55%, #070C17 100%); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full antialiased flex items-center justify-center p-4 sm:p-6">

<div class="w-full max-w-4xl" x-data="{ email: '{{ $adminEmail }}', password: 'password', showPass: false }">
    <div class="grid grid-cols-1 md:grid-cols-12 rounded-2xl overflow-hidden shadow-2xl border border-slate-800/80 bg-white">

        <!-- Left Brand & Enterprise Highlights Card -->
        <div class="md:col-span-5 p-7 sm:p-8 flex flex-col justify-between text-white" style="background: linear-gradient(160deg, #101C32 0%, #172641 100%);">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    @if(!empty($companyLogo))
                        <div class="bg-white rounded-xl px-3 py-1.5 shadow-sm inline-flex items-center justify-center shrink-0">
                            <img src="{{ $companyLogo }}" alt="{{ $companyName }}" style="max-height:40px;width:auto;max-width:120px;object-fit:contain;">
                        </div>
                    @else
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-base text-white shrink-0" style="background:#315ECA;">
                            JM
                        </div>
                    @endif
                    @if(!empty($companyBadge))
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border" style="background:rgba(49,94,202,0.22);color:#93C5FD;border-color:rgba(147,197,253,0.3);">{{ $companyBadge }}</span>
                    @endif
                </div>

                <h1 class="text-xl font-extrabold tracking-tight text-white leading-snug">{{ $companyName }}</h1>
                <p class="text-xs text-slate-300 mt-2 leading-relaxed">{{ $companySubtitle }}</p>

                <div class="mt-7 space-y-3">
                    <div class="p-3 rounded-xl border border-white/10" style="background:rgba(255,255,255,0.04);">
                        <p class="text-xs font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full" style="background:#159B72;"></span>
                            Live Department Operations
                        </p>
                        <p class="text-[11px] text-slate-300 mt-0.5">Real-time Store, Production, Washing, Dyeing &amp; Sales tracking.</p>
                    </div>
                    <div class="p-3 rounded-xl border border-white/10" style="background:rgba(255,255,255,0.04);">
                        <p class="text-xs font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full" style="background:#3B82F6;"></span>
                            QR, Barcode &amp; A4 PDF Suite
                        </p>
                        <p class="text-[11px] text-slate-300 mt-0.5">Automated labels, thermal slips, invoices &amp; Excel exports.</p>
                    </div>
                    <div class="p-3 rounded-xl border border-white/10" style="background:rgba(255,255,255,0.04);">
                        <p class="text-xs font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full" style="background:#E6A23C;"></span>
                            Enterprise Security &amp; Backups
                        </p>
                        <p class="text-[11px] text-slate-300 mt-0.5">Firewall, RBAC lock, audit logs &amp; local daily backups.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
                <span>256-bit SSL Secured</span>
                <span>Multi-Store ERP</span>
            </div>
        </div>

        <!-- Right Sign-In Form Card -->
        <div class="md:col-span-7 p-7 sm:p-9 bg-white flex flex-col justify-center">
            <div class="mb-6">
                <span class="text-[11px] font-bold uppercase tracking-wider" style="color:#315ECA;">Workspace Authentication</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Sign In to Your Account</h2>
                <p class="text-xs text-slate-500 mt-1">Enter your authorized staff credentials to continue.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
                    @foreach ($errors->all() as $error)
                        <p class="font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 p-3 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-700 font-medium">
                    {{ session('info') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Business Email</label>
                    <input type="email" name="email" x-model="email" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 transition"
                           placeholder="name@company.com">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Password</label>
                        <button type="button" @click="showPass = !showPass" class="text-[11px] font-semibold hover:underline" style="color:#315ECA;" x-text="showPass ? 'Hide password' : 'Show password'"></button>
                    </div>
                    <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 transition"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" checked class="w-4 h-4 rounded border-slate-300">
                        <span class="text-xs font-medium text-slate-600">Keep me signed in</span>
                    </label>
                    <span class="text-[11px] text-slate-400 font-medium">Default: password</span>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 text-white font-bold rounded-xl text-sm shadow-sm transition flex items-center justify-center gap-2"
                        style="background:#315ECA;">
                    <span>{{ $loginButtonText }}</span>
                    <span>&rarr;</span>
                </button>
            </form>

            <!-- Quick Demo Role Cards -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">Quick Access Profiles</p>
                <div class="grid grid-cols-3 gap-2.5">
                    <button type="button" @click="email = '{{ $adminEmail }}'; password = 'password'"
                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-left transition">
                        <div class="text-xs font-bold text-slate-900 truncate">Admin</div>
                        <div class="text-[10px] text-slate-500 truncate">Super Admin</div>
                    </button>
                    <button type="button" @click="email = '{{ $salesEmail }}'; password = 'password'"
                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-left transition">
                        <div class="text-xs font-bold text-slate-900 truncate">Sales</div>
                        <div class="text-[10px] text-slate-500 truncate">POS &amp; CRM</div>
                    </button>
                    <button type="button" @click="email = '{{ $financeEmail }}'; password = 'password'"
                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-left transition">
                        <div class="text-xs font-bold text-slate-900 truncate">Finance</div>
                        <div class="text-[10px] text-slate-500 truncate">Accounts</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
