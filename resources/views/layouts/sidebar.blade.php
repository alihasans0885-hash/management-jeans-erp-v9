@php
    $org = $sidebarOrg ?? [];
    $companyName = $org['name'] ?? 'JMCL';
    $companyTagline = $org['tagline'] ?? 'Jeans Manufacturing Company Ltd.';
    $companyLogo = $org['logo'] ?? null;
    $badges = $sidebarBadges ?? [];

    $user = auth()->user();
    $canAccessAdmin = $user && ($user->isSuperAdmin() || $user->hasRole('admin') || $user->hasRole('Super Admin') || $user->hasPermissionTo('access-admin-panel'));

    $menu = [
        'Executive' => [
            ['dashboard', 'layout-dashboard', 'Executive dashboard'],
            ['reports.index', 'bar-chart-3', 'Reports'],
        ],
        'Operations' => [
            ['inventory.index', 'package', 'Stock', 'low_stock'],
            ['fabric-rolls.index', 'layers', 'Fabric rolls'],
            ['products.index', 'shirt', 'Products'],
            ['requisitions.index', 'clipboard-list', 'Requisitions', 'pending_requisitions'],
            ['barcodes.labels', 'qr-code', 'QR & barcode labels'],
        ],
        'Purchase' => [
            ['purchases.index', 'shopping-bag', 'Purchase orders', 'pending_purchases'],
            ['suppliers.index', 'truck', 'Suppliers'],
            ['approvals.index', 'check-circle', 'Approvals', 'pending_approvals'],
        ],
        'Production' => [
            ['production.index', 'factory', 'Production orders', 'active_production'],
            ['floor-tracker.index', 'activity', 'Shop-floor tracker'],
            ['boms.index', 'list', 'Bill of materials'],
            ['costing.index', 'calculator', 'Style costing & margin'],
            ['washing.dashboard', 'droplets', 'Washing', 'active_washing'],
            ['dyeing.dashboard', 'palette', 'Dyeing', 'active_dyeing'],
            ['qc.index', 'shield-check', 'Quality control', 'pending_qc'],
        ],
        'Sales & Delivery' => [
            ['sales.index', 'receipt', 'Sales'],
            ['customers.index', 'users', 'Buyers'],
            ['challans.index', 'file-check', 'Delivery challans'],
        ],
        'Accounts' => [
            ['accounts.index', 'landmark', 'Chart of accounts'],
            ['expenses.index', 'wallet', 'Expenses'],
            ['journals.index', 'book-open', 'Journals'],
            ['reports.financial', 'trending-up', 'Financial reports'],
        ],
        'People & IT' => [
            ['employees.index', 'id-card', 'Employees'],
            ['it_assets.index', 'monitor', 'IT assets'],
            ['services.index', 'life-buoy', 'Support tickets'],
            ['maintenance.index', 'wrench', 'Maintenance'],
        ],
    ];
    if ($canAccessAdmin) {
        $menu['Administration'] = [
            ['admin.dashboard', 'shield', 'Admin control center'],
            ['admin.access.index', 'key-round', 'Staff access'],
            ['admin.users.index', 'user-cog', 'Users'],
            ['admin.roles.index', 'key', 'Roles & matrix'],
            ['admin.departments.index', 'building-2', 'Departments'],
            ['admin.backups.index', 'database-backup', 'Backups'],
            ['admin.audit.index', 'history', 'Audit logs'],
            ['settings.index', 'settings', 'Settings'],
        ];
    }

    $hasDeptDashboards = false;
    foreach (\App\Http\Controllers\DepartmentDashboardController::NAMES as $dk => $dl) {
        if ($user?->hasPermissionTo("$dk.dashboard")) {
            $hasDeptDashboards = true;
            break;
        }
    }
@endphp
<aside :class="{ 'w-64': sidebarOpen, 'w-[72px]': !sidebarOpen, 'translate-x-0': mobileSidebarOpen, '-translate-x-full lg:translate-x-0': !mobileSidebarOpen }"
       class="erp-side fixed lg:static inset-y-0 left-0 z-50 flex flex-col shrink-0">
    <div class="erp-brand" :style="(!sidebarOpen && !mobileSidebarOpen) ? 'display:flex;flex-direction:column;align-items:center;gap:8px;padding:10px 8px;' : 'display:flex;align-items:center;justify-content:space-between;gap:8px;'">
        <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:10px;min-width:0;width:auto;padding:0;background:transparent;color:#FFFFFF;" :style="(!sidebarOpen && !mobileSidebarOpen) ? 'justify-content:center;' : 'flex:1;'">
            @if($companyLogo)
                <img src="{{ $companyLogo }}" alt="Jeans Manufacturing Company Ltd." class="erp-brand-logo"
                     :style="(!sidebarOpen && !mobileSidebarOpen) ? 'max-width:44px;max-height:28px;padding:2px;' : ''">
            @endif
            <div style="min-width:0;flex:1;" x-show="sidebarOpen || mobileSidebarOpen">
                <b style="color:#FFFFFF;font-size:13px;line-height:1.2;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Jeans Manufacturing</b>
                <span style="color:#94A3B8;font-size:10.5px;line-height:1.2;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Company Ltd. (JMCL)</span>
            </div>
        </a>
        <button type="button" @click="toggleSidebar()" class="erp-brand-toggle hidden lg:inline-flex" title="Toggle Sidebar">
            <i data-lucide="panel-left-close" class="w-4 h-4" x-show="sidebarOpen"></i>
            <i data-lucide="panel-left-open" class="w-4 h-4" x-show="!sidebarOpen" x-cloak></i>
        </button>
    </div>

    <nav>
        @if($hasDeptDashboards)
            <h2 x-show="sidebarOpen || mobileSidebarOpen">{{ __('Management') }}</h2>
            @foreach (\App\Http\Controllers\DepartmentDashboardController::NAMES as $key => $label)
                @if ($user?->hasPermissionTo("$key.dashboard"))
                    <a href="{{ route('department.dashboard', $key) }}" title="{{ $label }} dashboard" @class(['on' => request()->is("department/$key")])>
                        <i data-lucide="bar-chart-3"></i>
                        <span x-show="sidebarOpen || mobileSidebarOpen">{{ __($label . ' dashboard') }}</span>
                    </a>
                @endif
            @endforeach
        @endif

        @foreach ($menu as $heading => $links)
            <h2 x-show="sidebarOpen || mobileSidebarOpen">{{ __($heading) }}</h2>
            @foreach ($links as $link)
                @php $module = \App\Http\Middleware\DepartmentAccess::moduleFor((string) parse_url(Route::has($link[0]) ? route($link[0], [], false) : '', PHP_URL_PATH)); @endphp
                @if (Route::has($link[0]) && ($user?->isSuperAdmin() || ($heading === 'Administration' && $canAccessAdmin) || ($module && $user?->hasPermissionTo("$module.view"))))
                    <a href="{{ route($link[0]) }}" title="{{ $link[2] }}" @class(['on' => request()->routeIs($link[0], preg_replace('/\.(index|dashboard)$/', '.*', $link[0]))])>
                        <i data-lucide="{{ $link[1] }}"></i>
                        <span x-show="sidebarOpen || mobileSidebarOpen">{{ __($link[2]) }}</span>
                        @if (($badges[$link[3] ?? ''] ?? 0) > 0)
                            <em x-show="sidebarOpen || mobileSidebarOpen">{{ $badges[$link[3]] }}</em>
                        @endif
                    </a>
                @endif
            @endforeach
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" title="Log out"><i data-lucide="log-out"></i><span x-show="sidebarOpen || mobileSidebarOpen">{{ __('Log out') }}</span></button>
    </form>
</aside>
