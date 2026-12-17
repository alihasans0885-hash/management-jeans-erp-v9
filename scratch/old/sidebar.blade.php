@php
    $org = $sidebarOrg ?? [];
    $companyName = $org['name'] ?? 'JMCL';
    $companyTagline = $org['tagline'] ?? 'Jeans Manufacturing Company';
    $companyLogo = $org['logo'] ?? null;
    $badges = $sidebarBadges ?? [];

    // Group Active States
    $g1Active = request()->routeIs('dashboard', 'pos.*');
    $g2Active = request()->routeIs('requisitions.*', 'approvals.*') || (request()->routeIs('purchases.*') && request('status') === 'pending');
    $g3Active = request()->routeIs('scanner.*', 'barcodes.*', 'fabric-rolls.*', 'boxes.*', 'warehouses.*', 'inventory.*', 'products.*', 'categories.*', 'transfers.*');
    $g4Active = (request()->routeIs('purchases.*') && request('status') !== 'pending') || request()->routeIs('suppliers.*', 'purchases.quotations*');
    $g5Active = request()->routeIs('production.*', 'boms.*', 'qc.*');
    $g6Active = request()->routeIs('transport.*', 'challans.*');
    $g7Active = request()->routeIs('sales.*', 'customers.*', 'returns.*');
    $g8Active = request()->routeIs('accounts.*', 'expenses.*', 'journals.*', 'reports.financial*');
    $g9Active = request()->routeIs('maintenance.*', 'it_assets.*', 'employees.*', 'services.*', 'projects.*', 'reports.index');
    $g10Active = request()->routeIs('washing.*', 'dyeing.*');
    $g11Active = request()->routeIs('admin.*', 'settings.*');

    $user = auth()->user();
    $canAccessAdmin = $user && ($user->isSuperAdmin() || $user->hasRole('admin') || $user->hasRole('Super Admin') || $user->hasPermissionTo('access-admin-panel'));
@endphp

<aside :class="{ 'w-64': sidebarOpen, 'w-[72px]': !sidebarOpen, 'translate-x-0': mobileSidebarOpen, '-translate-x-full lg:translate-x-0': !mobileSidebarOpen }"
       class="fixed lg:static inset-y-0 left-0 z-50 flex flex-col bg-white border-r border-[#E2E8F0] transition-all duration-300 ease-in-out shrink-0 select-none shadow-sm lg:shadow-none">

    <!-- ============================================== -->
    <!-- COMPANY BRANDING HEADER                         -->
    <!-- ============================================== -->
    <div class="h-16 flex items-center px-3.5 border-b border-[#E2E8F0] shrink-0 bg-white transition-all duration-300"
         :class="{ 'justify-between': sidebarOpen, 'justify-center': !sidebarOpen }">
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden group">
            <div class="w-9 h-9 rounded-xl bg-white p-1 flex items-center justify-center shrink-0 shadow-md border border-slate-200 overflow-hidden group-hover:scale-105 transition shadow-sm">
                @if(!empty($companyLogo))
                    <img src="{{ $companyLogo }}" alt="{{ $companyName }}" class="max-w-full max-h-full object-contain">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-black text-xs rounded-lg tracking-wider">JM</div>
                @endif
            </div>
            <div x-show="sidebarOpen" x-transition.opacity class="overflow-hidden whitespace-nowrap leading-tight">
                <span class="text-sm font-bold text-slate-900 tracking-wide block truncate">JMCL</span>
                <p class="text-[10px] text-slate-500 font-medium truncate mt-0.5">Jeans Manufacturing Company</p>
            </div>
        </a>

        <!-- Desktop Collapse Button (Expanded Mode) -->
        <button @click="toggleSidebar()"
                x-show="sidebarOpen"
                type="button"
                class="hidden lg:flex p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition"
                title="Collapse Sidebar (Alt+S)">
            <i data-lucide="panel-left-close" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- Collapsed Mode Expand Toggle -->
    <div x-show="!sidebarOpen" class="hidden lg:flex justify-center py-2 border-b border-[#E2E8F0] shrink-0">
        <button @click="toggleSidebar()"
                type="button"
                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition"
                title="Expand Sidebar">
            <i data-lucide="panel-left-open" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- ============================================== -->
    <!-- 11 ACCORDION NAVIGATION GROUPS                  -->
    <!-- ============================================== -->
    <div class="flex-1 overflow-y-auto sidebar-scroll py-3 px-2 space-y-2 text-xs font-semibold text-slate-700"
         x-data="{
             activeGroups: {
                 g1: {{ $g1Active ? 'true' : 'false' }},
                 g2: {{ $g2Active ? 'true' : 'false' }},
                 g3: {{ $g3Active ? 'true' : 'false' }},
                 g4: {{ $g4Active ? 'true' : 'false' }},
                 g5: {{ $g5Active ? 'true' : 'false' }},
                 g6: {{ $g6Active ? 'true' : 'false' }},
                 g7: {{ $g7Active ? 'true' : 'false' }},
                 g8: {{ $g8Active ? 'true' : 'false' }},
                 g9: {{ $g9Active ? 'true' : 'false' }},
                 g10: {{ $g10Active ? 'true' : 'false' }},
                 g11: {{ $g11Active ? 'true' : 'false' }}
             },
             toggleGroup(key) {
                 this.activeGroups[key] = !this.activeGroups[key];
             }
         }">

        <!-- 01. OVERVIEW -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g1')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g1, 'text-slate-700': !activeGroups.g1 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g1Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g1 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">01. Overview</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g1, 'text-slate-800': activeGroups.g1 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g1 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Analytics Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Analytics Dashboard</span>
                    <!-- Collapsed Tooltip -->
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Analytics Dashboard</span>
                    </div>
                </a>
                <!-- Retail & Dispatch POS -->
                <a href="{{ route('pos.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('pos.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Retail & Dispatch POS</span>
                    <span x-show="sidebarOpen" class="text-[9px] bg-emerald-500/20 text-emerald-600 font-bold px-1 py-0.5 rounded">F2</span>
                    <!-- Collapsed Tooltip -->
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Retail & Dispatch POS</span>
                        <span class="text-[9px] bg-emerald-500/20 text-emerald-600 font-bold px-1 rounded">F2</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 02. REQUISITIONS & APPROVALS -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g2')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g2, 'text-slate-700': !activeGroups.g2 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g2Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g2 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">02. Requisitions & Approvals</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g2, 'text-slate-800': activeGroups.g2 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g2 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Store Requisitions -->
                <a href="{{ route('requisitions.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('requisitions.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="clipboard-list" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Store Requisitions</span>
                    @if(($badges['pending_requisitions'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $badges['pending_requisitions'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Store Requisitions</span>
                        @if(($badges['pending_requisitions'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-amber-100 text-amber-700">{{ $badges['pending_requisitions'] }}</span>
                        @endif
                    </div>
                </a>
                <!-- Purchase Requisitions -->
                <a href="{{ route('purchases.index') }}?status=pending"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ (request()->routeIs('purchases.*') && request('status') === 'pending') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="file-plus-2" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Purchase Requisitions</span>
                    @if(($badges['pending_purchases'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $badges['pending_purchases'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Purchase Requisitions</span>
                        @if(($badges['pending_purchases'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-amber-100 text-amber-700">{{ $badges['pending_purchases'] }}</span>
                        @endif
                    </div>
                </a>
                <!-- Approval Center -->
                <a href="{{ route('approvals.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('approvals.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="shield-check" class="w-4 h-4 text-purple-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Approval Center</span>
                    @if(($badges['pending_approvals'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                            {{ $badges['pending_approvals'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Approval Center</span>
                        @if(($badges['pending_approvals'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-purple-100 text-purple-700">{{ $badges['pending_approvals'] }}</span>
                        @endif
                    </div>
                </a>
            </div>
        </div>

        <!-- 03. STORE & INVENTORY -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g3')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g3, 'text-slate-700': !activeGroups.g3 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g3Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g3 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">03. Store & Inventory</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g3, 'text-slate-800': activeGroups.g3 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g3 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Barcode Scanner -->
                <a href="{{ route('scanner.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('scanner.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="scan-barcode" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Barcode Scanner</span>
                    <span x-show="sidebarOpen" class="text-[9px] bg-blue-500/20 text-blue-600 font-bold px-1 rounded">Scan</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Barcode Scanner</span>
                        <span class="text-[9px] bg-blue-500/20 text-blue-600 font-bold px-1 rounded">Scan</span>
                    </div>
                </a>
                <!-- Label & Carton Studio -->
                <a href="{{ route('barcodes.labels') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('barcodes.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="printer" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Label & Carton Studio</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Label & Carton Studio</span>
                    </div>
                </a>
                <!-- Fabric Roll Barcodes -->
                <a href="{{ route('fabric-rolls.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('fabric-rolls.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="scroll" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Fabric Roll Barcodes</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Fabric Roll Barcodes</span>
                    </div>
                </a>
                <!-- Boxes & Cartons -->
                <a href="{{ route('boxes.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('boxes.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="box" class="w-4 h-4 text-teal-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Boxes & Cartons</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Boxes & Cartons</span>
                    </div>
                </a>
                <!-- Warehouse Overview -->
                <a href="{{ route('warehouses.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('warehouses.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="warehouse" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Warehouse Overview</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Warehouse Overview</span>
                    </div>
                </a>
                <!-- Inventory & Stock Matrix -->
                <a href="{{ route('inventory.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('inventory.index') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="boxes" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Inventory & Stock Matrix</span>
                    @if(($badges['low_stock'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-rose-500/15 text-rose-400 border border-rose-500/30">
                            {{ $badges['low_stock'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Inventory & Stock Matrix</span>
                        @if(($badges['low_stock'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-rose-500/20 text-rose-400">{{ $badges['low_stock'] }} Low</span>
                        @endif
                    </div>
                </a>
                <!-- Jeans Item Master -->
                <a href="{{ route('products.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="layers" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Jeans Item Master</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Jeans Item Master</span>
                    </div>
                </a>
                <!-- Categories & Brands -->
                <a href="{{ route('categories.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('categories.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="tags" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Categories & Brands</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Categories & Brands</span>
                    </div>
                </a>
                <!-- Stock Transfers -->
                <a href="{{ route('transfers.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transfers.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="arrow-left-right" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Stock Transfers</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Stock Transfers</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 04. PURCHASE & PROCUREMENT -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g4')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g4, 'text-slate-700': !activeGroups.g4 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g4Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g4 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">04. Purchase & Procurement</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g4, 'text-slate-800': activeGroups.g4 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g4 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Purchase Orders & GRN -->
                <a href="{{ route('purchases.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ (request()->routeIs('purchases.*') && request('status') !== 'pending') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="shopping-bag" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Purchase Orders & GRN</span>
                    @if(($badges['pending_purchases'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $badges['pending_purchases'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Purchase Orders & GRN</span>
                        @if(($badges['pending_purchases'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-amber-100 text-amber-700">{{ $badges['pending_purchases'] }}</span>
                        @endif
                    </div>
                </a>
                <!-- Vendors & Suppliers -->
                <a href="{{ route('suppliers.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('suppliers.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="building-2" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Vendors & Suppliers</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Vendors & Suppliers</span>
                    </div>
                </a>
                <!-- Supplier Quotations -->
                <a href="{{ route('purchases.quotations') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('purchases.quotations*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="file-text" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Supplier Quotations</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Supplier Quotations</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 05. PRODUCTION & QUALITY -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g5')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g5, 'text-slate-700': !activeGroups.g5 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g5Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g5 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">05. Production & Quality</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g5, 'text-slate-800': activeGroups.g5 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g5 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Work Orders & Batches -->
                <a href="{{ route('production.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('production.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="factory" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Work Orders & Batches</span>
                    @if(($badges['active_production'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $badges['active_production'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Work Orders & Batches</span>
                        @if(($badges['active_production'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-emerald-500/20 text-emerald-600">{{ $badges['active_production'] }} Active</span>
                        @endif
                    </div>
                </a>
                <!-- Bill of Materials (BOM) -->
                <a href="{{ route('boms.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('boms.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Bill of Materials (BOM)</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Bill of Materials (BOM)</span>
                    </div>
                </a>
                <!-- Quality Control (QC) -->
                <a href="{{ route('qc.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('qc.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Quality Control (QC)</span>
                    @if(($badges['pending_qc'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $badges['pending_qc'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Quality Control (QC)</span>
                        @if(($badges['pending_qc'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-amber-100 text-amber-700">{{ $badges['pending_qc'] }} Pending</span>
                        @endif
                    </div>
                </a>
            </div>
        </div>

        <!-- 06. TRANSPORT & LOGISTICS -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g6')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g6, 'text-slate-700': !activeGroups.g6 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g6Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g6 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">06. Transport & Logistics</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g6, 'text-slate-800': activeGroups.g6 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g6 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Fleet, Trips & Gate Passes -->
                <a href="{{ route('transport.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transport.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="truck" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Fleet, Trips & Gate Passes</span>
                    @if(($badges['active_trips'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $badges['active_trips'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Fleet, Trips & Gate Passes</span>
                        @if(($badges['active_trips'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-blue-500/20 text-blue-600">{{ $badges['active_trips'] }} Active</span>
                        @endif
                    </div>
                </a>
                <!-- Delivery Challans -->
                <a href="{{ route('challans.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('challans.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="file-check" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Delivery Challans</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Delivery Challans</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 07. SALES & DISTRIBUTION -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g7')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g7, 'text-slate-700': !activeGroups.g7 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g7Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g7 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">07. Sales & Distribution</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g7, 'text-slate-800': activeGroups.g7 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g7 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Sales & Invoices -->
                <a href="{{ route('sales.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('sales.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="receipt" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Sales & Invoices</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Sales & Invoices</span>
                    </div>
                </a>
                <!-- Customer Accounts -->
                <a href="{{ route('customers.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('customers.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="users" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Customer Accounts</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Customer Accounts</span>
                    </div>
                </a>
                <!-- Sales Returns -->
                <a href="{{ route('returns.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('returns.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Sales Returns</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Sales Returns</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 08. ACCOUNTS & FINANCE -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g8')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g8, 'text-slate-700': !activeGroups.g8 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g8Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g8 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">08. Accounts & Finance</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g8, 'text-slate-800': activeGroups.g8 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g8 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Bank & Accounts -->
                <a href="{{ route('accounts.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('accounts.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="landmark" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Bank & Accounts</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Bank & Accounts</span>
                    </div>
                </a>
                <!-- Daily Expenses -->
                <a href="{{ route('expenses.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('expenses.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="wallet" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Daily Expenses</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Daily Expenses</span>
                    </div>
                </a>
                <!-- General Ledger & Journals -->
                <a href="{{ route('journals.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('journals.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="book-open" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">General Ledger & Journals</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>General Ledger & Journals</span>
                    </div>
                </a>
                <!-- P&L and Balance Sheet -->
                <a href="{{ route('reports.financial') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('reports.financial*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="scale" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">P&L and Balance Sheet</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>P&L and Balance Sheet</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 09. ENGINEERING & ADMIN -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g9')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-slate-900 font-bold': activeGroups.g9, 'text-slate-700': !activeGroups.g9 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g9Active ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider truncate" :class="activeGroups.g9 ? 'text-slate-900 font-black' : 'text-slate-700 group-hover:text-slate-900'">09. Engineering & Admin</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-slate-500 group-hover:text-slate-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g9, 'text-slate-800': activeGroups.g9 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g9 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Plant Machinery & Spares -->
                <a href="{{ route('maintenance.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('maintenance.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="cog" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Plant Machinery & Spares</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Plant Machinery & Spares</span>
                    </div>
                </a>
                <!-- IT Asset Management -->
                <a href="{{ route('it_assets.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('it_assets.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="monitor" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">IT Asset Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>IT Asset Management</span>
                    </div>
                </a>
                <!-- Employees & Payroll -->
                <a href="{{ route('employees.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('employees.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="user-check" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Employees & Payroll</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Employees & Payroll</span>
                    </div>
                </a>
                <!-- Workshop & Repairs -->
                <a href="{{ route('services.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('services.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="wrench" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Workshop & Repairs</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Workshop & Repairs</span>
                    </div>
                </a>
                <!-- Projects & Costing -->
                <a href="{{ route('projects.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('projects.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="briefcase" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Projects & Costing</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Projects & Costing</span>
                    </div>
                </a>
                <!-- Industrial BI Reports -->
                <a href="{{ route('reports.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('reports.index') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Industrial BI Reports</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Industrial BI Reports</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 10. WASHING & DYEING (Dedicated Denim Finishing Hub) -->
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g10')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-cyan-900 font-bold': activeGroups.g10, 'text-cyan-700': !activeGroups.g10 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g10Active ? 'bg-cyan-600 ring-2 ring-cyan-100' : 'bg-cyan-400' }}"></span>
                    <span x-show="sidebarOpen" class="text-[11px] font-bold uppercase tracking-wider text-cyan-700 group-hover:text-cyan-900 truncate">10. Washing & Dyeing</span>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-cyan-600 group-hover:text-cyan-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g10 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g10 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Washing Dashboard -->
                <a href="{{ route('washing.dashboard') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('washing.dashboard') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="waves" class="w-4 h-4 text-cyan-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Washing Dashboard</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Washing Dashboard</span>
                    </div>
                </a>
                <!-- Washing Production -->
                <a href="{{ route('washing.orders.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ (request()->routeIs('washing.orders.*') && request('filter') !== 'qc_pending') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="clock" class="w-4 h-4 text-cyan-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Washing Production</span>
                    @if(($badges['active_washing'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-cyan-50 text-cyan-700 border border-cyan-200">
                            {{ $badges['active_washing'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Washing Production</span>
                        @if(($badges['active_washing'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-cyan-100 text-cyan-700">{{ $badges['active_washing'] }}</span>
                        @endif
                    </div>
                </a>
                <!-- Wash Recipe Management -->
                <a href="{{ route('washing.recipes.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('washing.recipes.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="flask-conical" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Wash Recipe Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Wash Recipe Management</span>
                    </div>
                </a>
                <!-- Wash Chemical Management -->
                <a href="{{ route('washing.processes.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('washing.processes.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="test-tubes" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Wash Chemical Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Wash Chemical Management</span>
                    </div>
                </a>
                <!-- Dyeing Dashboard -->
                <a href="{{ route('dyeing.dashboard') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dyeing.dashboard') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="palette" class="w-4 h-4 text-purple-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Dyeing Dashboard</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Dyeing Dashboard</span>
                    </div>
                </a>
                <!-- Dyeing Production -->
                <a href="{{ route('dyeing.orders.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dyeing.orders.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="droplets" class="w-4 h-4 text-purple-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate flex-1">Dyeing Production</span>
                    @if(($badges['active_dyeing'] ?? 0) > 0)
                        <span x-show="sidebarOpen" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                            {{ $badges['active_dyeing'] }}
                        </span>
                    @endif
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none items-center gap-2">
                        <span>Dyeing Production</span>
                        @if(($badges['active_dyeing'] ?? 0) > 0)
                            <span class="text-[9px] font-bold px-1 rounded bg-purple-100 text-purple-700">{{ $badges['active_dyeing'] }}</span>
                        @endif
                    </div>
                </a>
                <!-- Dye & Color Management -->
                <a href="{{ route('dyeing.colors.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dyeing.colors.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="swatch-book" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Dye & Color Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Dye & Color Management</span>
                    </div>
                </a>
                <!-- Dye Recipe Management -->
                <a href="{{ route('dyeing.recipes.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dyeing.recipes.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="beaker" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Dye Recipe Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Dye Recipe Management</span>
                    </div>
                </a>
                <!-- Washing & Dyeing QC -->
                <a href="{{ route('washing.orders.index') }}?filter=qc_pending"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ (request()->routeIs('washing.orders.*') && request('filter') === 'qc_pending') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="microscope" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate">Washing & Dyeing QC</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Washing & Dyeing QC</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 11. SYSTEM ADMINISTRATION (Super Admin Control Panel) -->
        @if($canAccessAdmin)
        <div class="rounded-xl overflow-visible">
            <button type="button"
                    @click="toggleGroup('g11')"
                    class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-left transition hover:bg-slate-100/80 group"
                    :class="{ 'text-rose-900 font-bold': activeGroups.g11, 'text-rose-700': !activeGroups.g11 }">
                <div class="flex items-center gap-2 overflow-hidden" :class="{ 'mx-auto': !sidebarOpen }">
                    <span class="w-2 h-2 rounded-full shrink-0 {{ $g11Active ? 'bg-rose-600 ring-2 ring-rose-100' : 'bg-rose-400' }}"></span>
                    <div x-show="sidebarOpen" class="flex items-center gap-1.5 truncate">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 group-hover:text-rose-900 truncate">11. System Administration</span>
                        <span class="text-[9px] bg-rose-100 text-rose-700 border border-rose-200 px-1.5 py-0.5 rounded font-black tracking-wider">ADMIN</span>
                    </div>
                </div>
                <i data-lucide="chevron-down" x-show="sidebarOpen" class="w-3.5 h-3.5 text-rose-600 group-hover:text-rose-800 transition-transform duration-200" :class="{ 'rotate-180': activeGroups.g11 }"></i>
            </button>
            <div x-show="sidebarOpen ? activeGroups.g11 : true" class="space-y-0.5 pt-0.5" :class="{ 'pl-1': sidebarOpen }">
                <!-- Admin Control Panel -->
                <a href="{{ route('admin.dashboard') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate font-semibold text-slate-900">Admin Control Center</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Admin Control Center</span>
                    </div>
                </a>
                <!-- User Management -->
                <a href="{{ route('admin.users.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="users" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">User Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>User Management</span>
                    </div>
                </a>
                <!-- Role & Permissions -->
                <a href="{{ route('admin.roles.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.roles.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="key" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Role & Permissions</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Role & Permissions</span>
                    </div>
                </a>
                <!-- Department Management -->
                <a href="{{ route('admin.departments.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.departments.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="network" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Department Management</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Department Management</span>
                    </div>
                </a>
                <!-- Workflow Configuration -->
                <a href="{{ route('admin.workflows.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.workflows.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="git-pull-request" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Workflow Configuration</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Workflow Configuration</span>
                    </div>
                </a>
                <!-- System Settings -->
                <a href="{{ route('settings.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('settings.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="settings" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">System Settings</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>System Settings</span>
                    </div>
                </a>
                <!-- Audit Logs -->
                <a href="{{ route('admin.security.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.security.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="lock" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Audit Logs & Security</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Audit Logs & Security</span>
                    </div>
                </a>
                <!-- Dynamic Item Master -->
                <a href="{{ route('admin.items.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.items.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="package-plus" class="w-4 h-4 text-[#3B82F6] shrink-0"></i>
                    <span x-show="sidebarOpen" class="truncate font-semibold text-white">Dynamic Item Master</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Dynamic Item Master</span>
                    </div>
                </a>
                <!-- Categories & Subcategories -->
                <a href="{{ route('admin.categories.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="folder-tree" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Categories & Subcategories</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Categories & Subcategories</span>
                    </div>
                </a>
                <!-- Item Collections -->
                <a href="{{ route('admin.collections.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.collections.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="layers" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Item Collections</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Item Collections</span>
                    </div>
                </a>
                <!-- Custom Field Builder -->
                <a href="{{ route('admin.custom-fields.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.custom-fields.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="sliders" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Custom Field Builder</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Custom Field Builder</span>
                    </div>
                </a>
                <!-- Task Tracker & Kanban -->
                <a href="{{ route('admin.tasks.index') }}"
                   class="group relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.tasks.*') ? 'sidebar-item-active' : 'hover:bg-slate-100 hover:text-slate-900 font-semibold' }}"
                   :class="{ 'justify-center px-0': !sidebarOpen }">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-slate-500 group-hover:text-slate-800 shrink-0 transition"></i>
                    <span x-show="sidebarOpen" class="truncate">Task Tracker & Kanban</span>
                    <div x-show="!sidebarOpen" class="hidden group-hover:flex absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11px] font-semibold rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none">
                        <span>Task Tracker & Kanban</span>
                    </div>
                </a>
            </div>
        </div>
        @endif

    </div>

    <!-- ============================================== -->
    <!-- USER PROFILE FOOTER                             -->
    <!-- ============================================== -->
    <div class="p-2.5 bg-[#F8FAFC] border-t border-[#E2E8F0] relative shrink-0"
         x-data="{ profileMenuOpen: false }">

        <!-- Profile Dropdown Popup -->
        <div x-show="profileMenuOpen"
             @click.away="profileMenuOpen = false"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
             :class="{ 'left-2 right-2': sidebarOpen, 'left-14 w-60': !sidebarOpen }"
             class="absolute bottom-full mb-2 bg-white border border-slate-200 rounded-xl shadow-2xl p-1.5 text-xs text-slate-700 z-50">
            
            <div class="px-2.5 py-2 border-b border-slate-100 mb-1">
                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Marcus Sterling' }}</p>
                <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email ?? 'admin@jmcl.com' }}</p>
                <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase tracking-wider">
                    {{ auth()->user()->role ?? 'Super Admin' }}
                </span>
            </div>

            <a href="{{ route('settings.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <i data-lucide="user" class="w-3.5 h-3.5 text-slate-500"></i>
                <span class="font-medium">My Profile</span>
            </a>
            <a href="{{ route('settings.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <i data-lucide="settings" class="w-3.5 h-3.5 text-slate-500"></i>
                <span class="font-medium">Account Settings</span>
            </a>
            <a href="{{ route('settings.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <i data-lucide="key" class="w-3.5 h-3.5 text-slate-500"></i>
                <span class="font-medium">Change Password</span>
            </a>
            <a href="{{ route('admin.security.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-slate-500"></i>
                <span class="font-medium">Activity Log</span>
            </a>

            <div class="border-t border-slate-100 my-1"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>

        <!-- User Profile Pill -->
        <div class="flex items-center rounded-lg p-1 hover:bg-slate-200/60 transition cursor-pointer"
             @click="profileMenuOpen = !profileMenuOpen"
             :class="{ 'justify-center': !sidebarOpen, 'justify-between': sidebarOpen }">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-xs font-black shrink-0 shadow-md ring-1 ring-blue-400/30">
                    {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                </div>
                <div x-show="sidebarOpen" class="overflow-hidden leading-tight">
                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Marcus Sterling' }}</p>
                    <p class="text-xs font-semibold text-slate-600 truncate">{{ auth()->user()->role ?? 'Super Admin' }}</p>
                </div>
            </div>
            <div x-show="sidebarOpen" class="flex items-center text-slate-500">
                <i data-lucide="chevrons-up-down" class="w-3.5 h-3.5"></i>
            </div>
        </div>
    </div>
</aside>
