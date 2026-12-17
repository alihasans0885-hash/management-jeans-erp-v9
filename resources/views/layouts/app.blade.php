<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F4F7FB]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#101C32">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="JMCL ERP">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $title ?? $__env->yieldContent('title', 'Dashboard') }} – {{ $sidebarOrg['name'] ?? 'JMCL' }} ERP</title>
    @if(!empty($sidebarOrg['logo']))
        <link rel="icon" type="image/png" href="{{ $sidebarOrg['logo'] }}">
        <link rel="apple-touch-icon" href="{{ $sidebarOrg['logo'] }}">
    @endif

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & App JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .sidebar-item-active {
            background-color: #EFF6FF !important;
            color: #1D4ED8 !important;
            border-left: 3px solid #2563EB !important;
            font-weight: 700 !important;
        }
        .sidebar-item-active span {
            color: #1D4ED8 !important;
            font-weight: 700 !important;
        }
        .sidebar-item-active svg,
        .sidebar-item-active i {
            color: #2563EB !important;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #CBD5E1;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/erp-theme.css') }}?v=10">
    <script>if (localStorage.getItem('jmcl_theme') === 'dark') document.documentElement.classList.add('dark');</script>
    <script defer src="{{ asset('js/erp-currency.js') }}?v=3"></script>
    <script defer src="{{ asset('js/erp-export.js') }}?v=4"></script>
</head>
<body class="h-full antialiased bg-[#F4F7FB] text-[#1B2B45]"
      x-data="{
          sidebarOpen: (localStorage.getItem('jmcl_sidebar_expanded') === null) ? true : (localStorage.getItem('jmcl_sidebar_expanded') === 'true'),
          mobileSidebarOpen: false,
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              localStorage.setItem('jmcl_sidebar_expanded', this.sidebarOpen);
          },
          currentCurrency: '{{ $org['currency'] ?? 'BDT' }}',
          currencySymbol: '{{ $org['currency_symbol'] ?? '৳' }}',
          notificationsOpen: false,
          userMenuOpen: false,
          warehouseMenuOpen: false,
          selectedWarehouse: localStorage.getItem('jmcl_warehouse') || 'Central Raw Materials Store',
          setWarehouse(name) {
              this.selectedWarehouse = name;
              localStorage.setItem('jmcl_warehouse', name);
              window.dispatchEvent(new CustomEvent('notify', { detail: { id: Date.now(), type: 'info', message: 'Active store: ' + name } }));
          },
          isFullscreen: false,
          darkMode: localStorage.getItem('jmcl_theme') === 'dark',
          toggleTheme() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              localStorage.setItem('jmcl_theme', this.darkMode ? 'dark' : 'light');
          },
          toggleFullscreen() {
              if (!document.fullscreenElement) {
                  document.documentElement.requestFullscreen().catch(() => {});
                  this.isFullscreen = true;
              } else {
                  if (document.exitFullscreen) {
                      document.exitFullscreen().catch(() => {});
                      this.isFullscreen = false;
                  }
              }
          }
      }"
      @keydown.window.f2.prevent="window.location.href = '{{ route('pos.index') }}'">

    <!-- Toast Notifications Container -->
    <div x-data="{ toasts: [] }"
         @notify.window="toasts.push($event.detail); setTimeout(() => { toasts = toasts.filter(t => t.id !== $event.detail.id) }, 4000)"
         class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none">
        <template x-for="t in toasts" :key="t.id">
            <div class="pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-xl text-white text-xs font-semibold transition transform duration-200"
                 :class="{
                     'bg-[#16A36A]': t.type === 'success',
                     'bg-[#E5484D]': t.type === 'error',
                     'bg-[#3478F6]': t.type === 'info',
                     'bg-[#E7A33E]': t.type === 'warning'
                 }">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" x-show="t.type === 'success'"></i>
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0" x-show="t.type === 'warning'"></i>
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0" x-show="t.type === 'error'"></i>
                <span x-text="t.message"></span>
            </div>
        </template>
    </div>

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden">
    </div>

    <div class="flex h-full overflow-hidden">

        <!-- ============================================== -->
        <!-- PREMIUM ENTERPRISE ERP SIDEBAR                 -->
        <!-- ============================================== -->
        @include('layouts.sidebar')

        <!-- ============================================== -->
        <!-- MAIN CONTENT AREA & TOP NAVIGATION              -->
        <!-- ============================================== -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F4F7FB]">

            @php
                $companySubtitle = $sidebarOrg['sub_title'] ?? 'Executive Analytics & Industrial Business Intelligence';
                $companyAddress = $sidebarOrg['address'] ?? 'Jeans Manufacturing Company Ltd. • Dhaka';
            @endphp

            <!-- Top Navigation Bar -->
            <header class="h-14 bg-white border-b border-[#E5EAF1] flex items-center justify-between px-2.5 sm:px-6 gap-1.5 sm:gap-2 z-20 shrink-0">
                <div class="flex items-center gap-1.5 sm:gap-2 min-w-0 flex-1">
                    <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 shrink-0" aria-label="Open Navigation">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <button @click="toggleSidebar()" class="erp-desktop-toggle p-1.5 rounded-lg border border-[#E5EAF1] text-slate-500 hover:text-slate-800 hover:bg-slate-50 shrink-0" title="Expand / Collapse Sidebar">
                        <i data-lucide="panel-left" class="w-4 h-4"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-xs sm:text-sm font-bold text-[#1B2B45] leading-tight truncate">{{ $companySubtitle }}</h1>
                        <p class="text-[10px] text-[#738198] font-medium truncate hidden sm:block">{{ $companyAddress }}</p>
                    </div>
                </div>

                <!-- Global Search & Header Actions -->
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <!-- Live Global Search -->
                    <div class="relative hidden xl:block w-60"
                         x-data="{
                             q: '',
                             open: false,
                             loading: false,
                             results: [],
                             timer: null,
                             search() {
                                 clearTimeout(this.timer);
                                 if (this.q.trim().length < 2) { this.results = []; this.open = false; return; }
                                 this.loading = true;
                                 this.timer = setTimeout(async () => {
                                     try {
                                         const res = await fetch('{{ route('global-search') }}?q=' + encodeURIComponent(this.q.trim()), { headers: { 'Accept': 'application/json' } });
                                         const data = await res.json();
                                         this.results = data.results || [];
                                         this.open = true;
                                     } catch { this.results = []; }
                                     this.loading = false;
                                 }, 220);
                             }
                         }"
                         @keydown.window.ctrl.k.prevent="$refs.searchInput.focus()"
                         @keydown.escape.window="open = false"
                         @click.away="open = false">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </span>
                        <input x-ref="searchInput" type="text" x-model="q" @input="search()" @focus="if (results.length) open = true"
                               placeholder="Search SKU, PO, Invoice, Buyer... (Ctrl+K)"
                               class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB] text-xs font-medium focus:ring-1 focus:ring-[#254B85] focus:bg-white transition placeholder-slate-400">
                        <div x-show="open" x-cloak class="absolute left-0 right-0 mt-1.5 bg-white rounded-xl shadow-xl border border-[#E5EAF1] overflow-hidden z-40 max-h-80 overflow-y-auto">
                            <template x-if="loading">
                                <div class="px-3 py-3 text-xs text-slate-400 text-center">Searching ERP records...</div>
                            </template>
                            <template x-if="!loading && results.length === 0">
                                <div class="px-3 py-3 text-xs text-slate-400 text-center">No matching records found.</div>
                            </template>
                            <template x-for="(item, idx) in results" :key="idx">
                                <a :href="item.url" class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-[#F4F7FB] border-b border-slate-100 last:border-0 transition">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#1B2B45] truncate" x-text="item.title"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="item.meta"></p>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EFF6FF] text-[#254B85]" x-text="item.type"></span>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- Warehouse Selector -->
                    <div class="relative hidden xl:block" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-white text-xs font-semibold text-[#1B2B45] hover:bg-slate-50">
                            <i data-lucide="warehouse" class="w-3.5 h-3.5 text-[#3478F6]"></i>
                            <span x-text="selectedWarehouse" class="max-w-[140px] truncate">Central RM Store</span>
                            <i data-lucide="chevron-down" class="w-3 h-3 text-slate-400"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-1 w-56 bg-white rounded-xl shadow-lg border border-[#E5EAF1] py-1 text-xs z-30">
                            <button @click="setWarehouse('Central Raw Materials Store'); open = false" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 font-medium text-slate-700">Central Raw Materials Store</button>
                            <button @click="setWarehouse('Packaging Materials Store'); open = false" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 font-medium text-slate-700">Packaging Materials Store</button>
                            <button @click="setWarehouse('Factory Floor WIP Store'); open = false" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 font-medium text-slate-700">Factory Floor WIP Store</button>
                            <button @click="setWarehouse('Central Finished Goods Warehouse'); open = false" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 font-medium text-slate-700">Central Finished Goods Warehouse</button>
                        </div>
                    </div>

                    <!-- Currency Switcher (BDT ৳ <-> USD $) -->
                    <div class="relative" x-data="{
                        cur: localStorage.getItem('jmcl_currency') || 'BDT',
                        rate: parseFloat(localStorage.getItem('jmcl_usd_rate') || '120'),
                        openRate: false,
                        switchCur(c) {
                            this.cur = c;
                            if (window.jmclSetCurrency) window.jmclSetCurrency(c, this.rate);
                            window.dispatchEvent(new CustomEvent('notify', { detail: { id: Date.now(), type: 'info', message: c === 'USD' ? 'Converted to USD ($ @ 1:' + this.rate + ')' : 'Switched to BDT (৳)' } }));
                        }
                    }">
                        <div class="flex items-center rounded-lg border border-[#E5EAF1] bg-[#F4F7FB] p-0.5 text-[11px] font-bold">
                            <button type="button" @click="switchCur('BDT')" :class="cur === 'BDT' ? 'bg-white text-[#254B85] shadow-2xs' : 'text-slate-500 hover:text-slate-800'" class="px-2 py-1 rounded-md transition">৳ BDT</button>
                            <button type="button" @click="switchCur('USD')" :class="cur === 'USD' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-500 hover:text-slate-800'" class="px-2 py-1 rounded-md transition">$ USD</button>
                            <button type="button" @click="openRate = !openRate" class="hidden sm:inline-flex px-1.5 py-1 text-slate-400 hover:text-slate-700" title="Set USD Exchange Rate">
                                <i data-lucide="sliders-horizontal" class="w-3 h-3"></i>
                            </button>
                        </div>
                        <div x-show="openRate" @click.away="openRate = false" x-cloak class="absolute right-0 mt-1.5 w-52 bg-white rounded-xl shadow-xl border border-[#E5EAF1] p-3 text-xs z-40 space-y-2">
                            <label class="block font-bold text-[#172A4A]">Exchange Rate (1 USD = ? BDT)</label>
                            <div class="flex gap-1.5">
                                <input type="number" step="0.1" min="1" x-model.number="rate" class="w-full px-2 py-1 rounded-lg border border-slate-200 text-xs font-mono">
                                <button type="button" @click="switchCur(cur); openRate = false" class="px-2.5 py-1 rounded-lg bg-[#254B85] text-white font-bold">Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Language Switcher (EN / বাংলা) -->
                    <div class="hidden sm:flex items-center rounded-lg border border-[#E5EAF1] bg-[#F4F7FB] p-0.5 text-[11px] font-bold">
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 rounded-md transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#254B85] shadow-2xs' : 'text-slate-500 hover:text-slate-800' }}">EN</a>
                        <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-1 rounded-md transition {{ app()->getLocale() === 'bn' ? 'bg-white text-[#254B85] shadow-2xs' : 'text-slate-500 hover:text-slate-800' }}">বাংলা</a>
                    </div>

                    <!-- Quick POS Button -->
                    <a href="{{ route('pos.index') }}" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-[#2563EB] transition shadow-sm">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        <span>POS</span>
                    </a>

                    <!-- Install PWA App Button (shown when browser allows install) -->
                    <button id="erp-install-btn" type="button" style="display:none"
                            class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-[#EFF6FF] text-[#1D4ED8] text-xs font-bold hover:bg-blue-100 transition"
                            title="Install JMCL ERP App">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span class="hidden md:inline">Install App</span>
                    </button>

                    <!-- Dark Mode Toggle -->
                    <button @click="toggleTheme()" class="p-1.5 rounded-lg border border-[#E5EAF1] text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition" title="Toggle Dark / Light Mode">
                        <i data-lucide="moon" class="w-4 h-4" x-show="!darkMode"></i>
                        <i data-lucide="sun" class="w-4 h-4 text-amber-400" x-show="darkMode" x-cloak></i>
                    </button>

                    <!-- Fullscreen Toggle -->
                    <button @click="toggleFullscreen()" class="hidden md:inline-flex p-1.5 rounded-lg border border-[#E5EAF1] text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition" title="Toggle Fullscreen">
                        <i data-lucide="maximize" class="w-4 h-4"></i>
                    </button>

                    <!-- Notifications Dropdown (10s cached plain arrays for 100+ concurrent users) -->
                    @php
                        $bellData = \Illuminate\Support\Facades\Cache::remember('erp_bell_alerts_v2', 10, function () {
                            $reqs = \App\Models\StoreRequisition::whereIn('status', ['pending_approval', 'submitted', 'approved', 'partially_issued'])
                                ->latest()->limit(5)->get(['id', 'department', 'requisition_no', 'status'])
                                ->map(fn($r) => ['id' => $r->id, 'department' => $r->department, 'requisition_no' => $r->requisition_no, 'status' => $r->status])->all();
                            $lows = \App\Models\Product::select('id', 'name', 'sku', 'reorder_level')
                                ->selectSub(fn($q) => $q->from('inventories')->whereColumn('inventories.product_id', 'products.id')->selectRaw('COALESCE(SUM(quantity), 0)'), 'qty')
                                ->whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level')
                                ->limit(4)->get()
                                ->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'qty' => (float)$p->qty, 'reorder_level' => $p->reorder_level])->all();
                            $dueCount = \App\Models\Purchase::where('payment_status', '!=', 'paid')->count();
                            $logs = \App\Models\ActivityLog::latest()->limit(3)->get(['action', 'description'])
                                ->map(fn($l) => ['action' => $l->action, 'description' => $l->description])->all();
                            return compact('reqs', 'lows', 'dueCount', 'logs');
                        });
                        $alertRequisitions = $bellData['reqs'];
                        $alertLowStock = $bellData['lows'];
                        $alertDueCount = $bellData['dueCount'];
                        $recentLogs = $bellData['logs'];
                        $totalAlerts = count($alertRequisitions) + count($alertLowStock) + ($alertDueCount > 0 ? 1 : 0);
                    @endphp
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-1.5 rounded-lg border border-[#E5EAF1] text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition" title="Notifications & Alerts">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            @if($totalAlerts > 0)
                                <span class="absolute -top-1.5 -right-1.5 min-w-[17px] h-[17px] px-1 rounded-full bg-[#D94B55] text-white text-[9px] font-bold flex items-center justify-center ring-2 ring-white">{{ $totalAlerts }}</span>
                            @endif
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-1 w-80 bg-white rounded-xl shadow-xl border border-[#E5EAF1] p-3 text-xs z-30">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100 font-bold text-slate-800">
                                <span>Smart Operations Alerts</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] {{ $totalAlerts > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">{{ $totalAlerts }} Active</span>
                            </div>
                            <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto mt-2">
                                @foreach($alertRequisitions as $aReq)
                                    <a href="{{ route('requisitions.show', $aReq['id']) }}" class="block py-2 hover:bg-slate-50 rounded px-1">
                                        <p class="font-bold text-[#1E40AF] flex items-center justify-between gap-2">
                                            <span class="truncate">Req: {{ $aReq['department'] }} ({{ $aReq['requisition_no'] }})</span>
                                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-blue-50 text-[#1E40AF] uppercase shrink-0">{{ str_replace('_', ' ', $aReq['status']) }}</span>
                                        </p>
                                        <p class="text-[10px] text-slate-500">Click to approve, hold, or issue materials</p>
                                    </a>
                                @endforeach
                                @foreach($alertLowStock as $lowItem)
                                    <a href="{{ route('purchases.create', ['product_id' => $lowItem['id']]) }}" class="block py-2 hover:bg-slate-50 rounded px-1">
                                        <p class="font-bold text-amber-700 flex items-center justify-between">
                                            <span>Low Stock: {{ $lowItem['name'] }}</span>
                                            <span class="text-[10px] text-[#254B85] underline">Order</span>
                                        </p>
                                        <p class="text-[10px] text-slate-500">Remaining: {{ number_format($lowItem['qty']) }} (Reorder: {{ $lowItem['reorder_level'] }})</p>
                                    </a>
                                @endforeach
                                @if($alertDueCount > 0)
                                    <a href="{{ route('purchases.index', ['payment_status' => 'unpaid']) }}" class="block py-2 hover:bg-slate-50 rounded px-1">
                                        <p class="font-bold text-rose-600">Supplier Payments Due</p>
                                        <p class="text-[10px] text-slate-500">{{ $alertDueCount }} purchase invoice(s) awaiting settlement.</p>
                                    </a>
                                @endif
                                @forelse($recentLogs as $rLog)
                                    <div class="py-2 px-1">
                                        <p class="font-bold text-slate-800">{{ ucfirst($rLog['action']) }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $rLog['description'] }}</p>
                                    </div>
                                @empty
                                    @if($totalAlerts === 0)
                                        <div class="py-4 text-center text-slate-400 text-xs">All systems healthy. No active alerts.</div>
                                    @endif
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 p-1 rounded-lg hover:bg-slate-50 transition">
                            <div class="w-7 h-7 rounded-lg bg-[#3478F6] text-white flex items-center justify-center text-xs font-bold shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name ?: 'J', 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-left leading-tight">
                                <span class="text-xs font-bold text-slate-800 block truncate max-w-[120px]">{{ auth()->user()->name ?: 'JMCL Admin' }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ auth()->user()->role ?? 'Super Admin' }}</span>
                            </div>
                            <i data-lucide="chevron-down" class="w-3 h-3 text-slate-400"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-1 w-48 bg-white rounded-xl shadow-lg border border-[#E5EAF1] py-1 text-xs z-30">
                            <div class="px-3 py-2 border-b border-slate-100">
                                <p class="font-bold text-slate-800">{{ auth()->user()->name ?: 'JMCL Admin' }}</p>
                                <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@jmcl.com' }}</p>
                            </div>
                            <a href="{{ route('settings.index', ['tab' => 'profile']) }}" class="block px-3 py-1.5 hover:bg-slate-50 text-slate-800 font-medium">My Profile & Role</a>
                            <a href="{{ route('settings.index', ['tab' => 'general']) }}" class="block px-3 py-1.5 hover:bg-slate-50 text-slate-700">Company Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-1.5 text-rose-600 hover:bg-rose-50 font-semibold">Sign Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="mb-4 flex items-center gap-3 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold shadow-sm">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 flex items-center gap-3 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold shadow-sm">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold shadow-sm">
                        <p class="font-bold mb-1">Please address the following validation errors:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px]">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {!! $slot ?? $__env->yieldContent('content') !!}
            </main>

            <!-- Native-Style Mobile App Bottom Navigation (< 768px: iPhone & Android) -->
            <nav class="erp-mobile-nav" aria-label="Mobile Quick Navigation">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <i data-lucide="boxes" class="w-4 h-4"></i>
                    <span>Stock</span>
                </a>
                <a href="{{ route('production.index') }}" class="{{ request()->routeIs('production.*') ? 'active' : '' }}">
                    <i data-lucide="factory" class="w-4 h-4"></i>
                    <span>Prod</span>
                </a>
                <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">
                    <i data-lucide="calculator" class="w-4 h-4"></i>
                    <span>POS</span>
                </a>
                <button type="button" @click="mobileSidebarOpen = true">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                    <span>Menu</span>
                </button>
            </nav>
        </div>
    </div>

    <!-- Chart.js and Lucide scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Register PWA Service Worker & Install Prompt
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
        let deferredInstallPrompt = null;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredInstallPrompt = e;
            const btn = document.getElementById('erp-install-btn');
            if (btn) {
                btn.style.display = 'inline-flex';
                btn.onclick = async () => {
                    if (!deferredInstallPrompt) return;
                    deferredInstallPrompt.prompt();
                    await deferredInstallPrompt.userChoice;
                    deferredInstallPrompt = null;
                    btn.style.display = 'none';
                };
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
            // Prevent accidental double-submits & show instant feedback on form POSTs
            document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(form => {
                if (form.hasAttribute('@submit.prevent')) return;
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('button[type="submit"]:not([disabled])');
                    if (btn && !btn.dataset.submitted) {
                        btn.dataset.submitted = '1';
                        setTimeout(() => { btn.disabled = true; btn.style.opacity = '0.7'; }, 10);
                    }
                });
            });
        });
    </script>
</body>
</html>