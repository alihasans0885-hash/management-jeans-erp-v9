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
@php
    // Heading => [route, icon, label, badge key]
    // Only what a jeans factory uses daily. Other modules stay reachable by URL.
    $menu = [
        'Overview' => [['dashboard','layout-dashboard','Dashboard'],['reports.index','bar-chart-3','Reports']],
        'Store' => [['inventory.index','package','Stock','low_stock'],['fabric-rolls.index','layers','Fabric rolls'],['products.index','shirt','Products'],['requisitions.index','clipboard-list','Requisitions','pending_requisitions'],['barcodes.labels','qr-code','QR & barcode labels']],
        'Purchase' => [['purchases.index','shopping-bag','Purchases','pending_purchases'],['suppliers.index','truck','Suppliers'],['approvals.index','check-circle','Approvals','pending_approvals']],
        'Production' => [['production.index','factory','Production orders','active_production'],['floor-tracker.index','activity','Shop-floor tracker'],['boms.index','list','Bill of materials'],['costing.index','calculator','Style costing & margin'],['washing.dashboard','droplets','Washing','active_washing'],['dyeing.dashboard','palette','Dyeing','active_dyeing'],['qc.index','shield-check','Quality control','pending_qc']],
        'Sales & delivery' => [['sales.index','receipt','Sales'],['customers.index','users','Buyers'],['challans.index','file-check','Delivery challans']],
        'Accounts' => [['accounts.index','landmark','Chart of accounts'],['expenses.index','wallet','Expenses'],['journals.index','book-open','Journals'],['reports.financial','trending-up','Financial reports']],
        'People & machines' => [['employees.index','id-card','Employees'],['it_assets.index','monitor','IT assets'],['services.index','life-buoy','Support tickets'],['maintenance.index','wrench','Maintenance']],
    ];
    if ($canAccessAdmin) {
        $menu['Administration'] = [
            ['admin.dashboard','shield','Admin control center'],
            ['admin.access.index','key-round','Staff access'],
            ['admin.users.index','user-cog','Users'],
            ['admin.roles.index','key','Roles & matrix'],
            ['admin.departments.index','building-2','Departments'],
            ['admin.backups.index','database-backup','Backups'],
            ['admin.audit.index','history','Audit logs'],
            ['settings.index','settings','Settings'],
        ];
    }
@endphp
<aside :class="{ 'w-64': sidebarOpen, 'w-[72px]': !sidebarOpen, 'translate-x-0': mobileSidebarOpen, '-translate-x-full lg:translate-x-0': !mobileSidebarOpen }"
       class="erp-side fixed lg:static inset-y-0 left-0 z-50 flex flex-col shrink-0">
    <div class="erp-brand flex items-center gap-2.5">
        @if($companyLogo)
            <img src="{{ $companyLogo }}" alt="{{ $companyName }}" class="w-8 h-8 rounded-lg object-cover bg-white shrink-0">
        @endif
        <div class="min-w-0">
            <b class="truncate">{{ $companyName }}</b>
            <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">{{ $companyTagline }}</span>
        </div>
    </div>
    <nav>
        @foreach (\App\Http\Controllers\DepartmentDashboardController::NAMES as $key => $label)
            @if ($user?->hasPermissionTo("$key.dashboard"))
                <a href="{{ route('department.dashboard', $key) }}" title="{{ $label }} dashboard" @class(['on' => request()->is("department/$key")])>
                    <i data-lucide="bar-chart-3"></i><span x-show="sidebarOpen || mobileSidebarOpen">{{ $label }} dashboard</span>
                </a>
            @endif
        @endforeach
        @foreach ($menu as $heading => $links)
            <h2 x-show="sidebarOpen || mobileSidebarOpen">{{ $heading }}</h2>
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
        <button type="submit"><i data-lucide="log-out"></i><span x-show="sidebarOpen || mobileSidebarOpen">{{ __('Log out') }}</span></button>
    </form>
</aside>
