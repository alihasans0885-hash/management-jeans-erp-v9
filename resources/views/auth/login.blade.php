@php
    $org = \App\Models\Organization::first();
    $companyName = \App\Models\Setting::get('login_title', $org?->name ?? 'JMCL');
    $companyBadge = \App\Models\Setting::get('login_badge', 'Cloud ERP');
    $companySubtitle = \App\Models\Setting::get('login_subtitle', $org?->sub_title ?? ($org?->tagline ?? 'Enterprise Cloud ERP & Business Intelligence Suite'));
    $loginButtonText = \App\Models\Setting::get('login_button_text', 'Access ' . ($org?->name ?? 'JMCL') . ' ERP');
    $companyLogo = $org?->logo ? asset('storage/' . $org->logo) : null;

    $adminUser = \App\Models\User::where('role', 'Super Admin')->first() ?? \App\Models\User::first();
    $adminEmail = $adminUser?->email ?? 'admin@inomanage.com';

    $salesUser = \App\Models\User::where('role', 'like', '%Sales%')->first();
    $salesEmail = $salesUser?->email ?? 'sales@inomanage.com';

    $financeUser = \App\Models\User::where('role', 'like', '%Account%')->first();
    $financeEmail = $financeUser?->email ?? 'accountant@inomanage.com';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#0C1425]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $companyName }} – Enterprise Workspace Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased font-sans flex items-center justify-center p-4 bg-gradient-to-br from-[#070D18] via-[#0C1425] to-[#121E36]">

<div class="w-full max-w-md" x-data="{ email: '{{ $adminEmail }}', password: 'password' }">
    <!-- Brand Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white p-2 text-white shadow-2xl shadow-blue-600/20 mb-4 ring-4 ring-blue-500/20 border border-slate-700/30 overflow-hidden">
            @if(!empty($companyLogo))
                <img src="{{ $companyLogo }}" alt="{{ $companyName }}" class="max-w-full max-h-full object-contain">
            @else
                <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-black text-xl rounded-xl">
                    {{ strtoupper(substr($companyName, 0, 2)) }}
                </div>
            @endif
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-white flex items-center justify-center gap-2">
            <span>{{ $companyName }}</span>
            @if(!empty($companyBadge))
                <span class="text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full border border-blue-500/30">{{ $companyBadge }}</span>
            @endif
        </h1>
        <p class="text-sm text-slate-400 mt-1.5">{{ $companySubtitle }}</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-8 backdrop-blur-sm">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Sign In to Workspace</h2>
            <p class="text-xs text-slate-500 mt-0.5">Enter your business credentials to access your ERP dashboard.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 p-3 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-700 flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-blue-500 shrink-0"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Business Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" name="email" x-model="email" required
                           class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#3B82F6] focus:border-[#3B82F6] transition text-slate-900 bg-slate-50/50 hover:bg-white"
                           placeholder="name@company.com">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-slate-700">Password</label>
                    <span class="text-[11px] text-[#3B82F6] hover:underline cursor-pointer">Default: password</span>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" name="password" x-model="password" required
                           class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#3B82F6] focus:border-[#3B82F6] transition text-slate-900 bg-slate-50/50 hover:bg-white"
                           placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" checked class="w-4 h-4 text-[#3B82F6] rounded border-slate-300 focus:ring-[#3B82F6]">
                    <span class="text-xs text-slate-600">Remember credentials</span>
                </label>
                <span class="text-xs text-slate-500">256-bit SSL</span>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 bg-[#3B82F6] hover:bg-blue-600 text-white font-medium rounded-xl text-sm shadow-lg shadow-blue-500/25 transition duration-150 flex items-center justify-center gap-2">
                <span>{{ $loginButtonText }}</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <!-- Quick Demo Switcher -->
        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2.5 text-center">Quick Demo Accounts</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="email = '{{ $adminEmail }}'; password = 'password'"
                        class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 text-left transition">
                    <div class="text-[11px] font-semibold text-slate-900 truncate">Admin</div>
                    <div class="text-[9px] text-slate-500 truncate">Super Admin</div>
                </button>
                <button type="button" @click="email = '{{ $salesEmail }}'; password = 'password'"
                        class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 text-left transition">
                    <div class="text-[11px] font-semibold text-slate-900 truncate">Sales</div>
                    <div class="text-[9px] text-slate-500 truncate">POS & CRM</div>
                </button>
                <button type="button" @click="email = '{{ $financeEmail }}'; password = 'password'"
                        class="p-2 rounded-lg bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 text-left transition">
                    <div class="text-[11px] font-semibold text-slate-900 truncate">Finance</div>
                    <div class="text-[9px] text-slate-500 truncate">Accounts</div>
                </button>
            </div>
        </div>
    </div>

    <!-- Footer Security Note -->
    <div class="text-center mt-6 text-xs text-slate-500 flex items-center justify-center gap-4">
        <span class="flex items-center gap-1.5"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i> Role Based Access</span>
        <span>•</span>
        <span>Multi-branch Ready</span>
        <span>•</span>
        <span>v2.4 Enterprise</span>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.createIcons && window.lucideIcons) {
            window.createIcons({ icons: window.lucideIcons });
        }
    });
</script>
</body>
</html>
