<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BarcodeLabelController;
use App\Http\Controllers\BarcodeScannerController;
use App\Http\Controllers\BomController;
use App\Http\Controllers\BoxController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryChallanController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FabricRollController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItAssetController;
use App\Http\Controllers\ItemMasterController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\QualityControlController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequisitionController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WashingController;
use App\Http\Controllers\DyeingController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected ERP System Routes
Route::middleware(['auth', \App\Http\Middleware\DepartmentAccess::class])->group(function () {

    // 01. OVERVIEW
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-pulse', [DashboardController::class, 'livePulse'])->name('dashboard.live-pulse');
    Route::get('/global-search', \App\Http\Controllers\GlobalSearchController::class)->name('global-search');
    Route::post('/quick-entry', \App\Http\Controllers\QuickEntryController::class)->name('quick-entry');
    Route::get('/lang/{locale}', function (string $locale) {
        if (in_array($locale, ['en', 'bn'], true)) {
            session(['locale' => $locale]);
        }
        return back();
    })->name('lang.switch');
    Route::get('/department/{department}', \App\Http\Controllers\DepartmentDashboardController::class)->name('department.dashboard');
    Route::get('/admin/access', [\App\Http\Controllers\AccessController::class, 'index'])->name('admin.access.index');
    Route::post('/admin/access', [\App\Http\Controllers\AccessController::class, 'store'])->name('admin.access.store');
    Route::post('/admin/access/{user}', [\App\Http\Controllers\AccessController::class, 'update'])->name('admin.access.update');
    Route::post('/dashboard/ai-summary', \App\Http\Controllers\AiSummaryController::class)->middleware('throttle:60,1')->name('dashboard.ai-summary');
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    // 02. REQUISITIONS & APPROVALS
    Route::resource('requisitions', RequisitionController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/requisitions/{requisition}/approve', [RequisitionController::class, 'approve'])->name('requisitions.approve');
    Route::post('/requisitions/{requisition}/reject', [RequisitionController::class, 'reject'])->name('requisitions.reject');
    Route::post('/requisitions/{requisition}/issue', [RequisitionController::class, 'issue'])->name('requisitions.issue');
    Route::get('/requisitions/{requisition}/slip', [RequisitionController::class, 'slip'])->name('requisitions.slip');
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals/{approval}/action', [ApprovalController::class, 'action'])->name('approvals.action');

    // 03. STORE & INVENTORY
    Route::get('/scanner', [BarcodeScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/lookup', [BarcodeScannerController::class, 'lookup'])->name('scanner.lookup');
    Route::post('/scanner/commit', [BarcodeScannerController::class, 'commit'])->name('scanner.commit');
    Route::get('/barcodes/labels', [BarcodeLabelController::class, 'index'])->name('barcodes.labels');
    Route::get('/barcodes/print', [BarcodeLabelController::class, 'print'])->name('barcodes.print');
    Route::get('/fabric-rolls', [FabricRollController::class, 'index'])->name('fabric-rolls.index');
    Route::get('/boxes', [BoxController::class, 'index'])->name('boxes.index');
    Route::resource('warehouses', WarehouseController::class)->except(['create', 'show', 'edit']);
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::resource('transfers', StockTransferController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/products/import', [\App\Http\Controllers\ImportController::class, 'index'])->name('products.import');
    Route::get('/products/import/template', [\App\Http\Controllers\ImportController::class, 'template'])->name('products.import.template');
    Route::post('/products/import', [\App\Http\Controllers\ImportController::class, 'store'])->name('products.import.store');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::post('/brands', [CategoryController::class, 'storeBrand'])->name('brands.store');

    // 04. PURCHASE & PROCUREMENT
    Route::post('/purchases/{purchase}/payment', [PurchaseController::class, 'addPayment'])->name('purchases.payment');
    Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receiveStock'])->name('purchases.receive');
    Route::post('/purchases/{purchase}/return', [PurchaseController::class, 'returnPurchase'])->name('purchases.return');
    Route::resource('suppliers', SupplierController::class);
    Route::get('/suppliers/{supplier}/ledger', [\App\Http\Controllers\LedgerController::class, 'supplier'])->name('suppliers.ledger');
    Route::post('/suppliers/{supplier}/payment', [SupplierController::class, 'paySupplier'])->name('suppliers.payment');
    Route::get('/purchase-quotations', [PurchaseController::class, 'quotations'])->name('purchases.quotations');
    Route::post('/purchase-quotations', [PurchaseController::class, 'storeQuotation'])->name('purchases.quotations.store');
    Route::post('/purchase-quotations/{id}/convert', [PurchaseController::class, 'convertQuotationToPo'])->name('purchases.quotations.convert');

    // 05. PRODUCTION & QUALITY
    Route::post('/production/{production}/correct', [ProductionController::class, 'correct'])->name('production.correct');
    Route::delete('/production/{production}', [ProductionController::class, 'destroy'])->name('production.destroy');
    Route::resource('production', ProductionController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/production/{production}/issue-materials', [ProductionController::class, 'issueMaterials'])->name('production.issue');
    Route::post('/production/{production}/complete', [ProductionController::class, 'complete'])->name('production.complete');
    Route::post('/production/{production}/record-inspection', [ProductionController::class, 'recordInspection'])->name('production.record-inspection');
    Route::resource('boms', BomController::class)->except(['edit', 'update']);
    Route::get('/costing', \App\Http\Controllers\CostingController::class)->name('costing.index');
    Route::get('/floor-tracker', [\App\Http\Controllers\FloorTrackerController::class, 'index'])->name('floor-tracker.index');
    Route::post('/floor-tracker/{production}/progress', [\App\Http\Controllers\FloorTrackerController::class, 'updateProgress'])->name('floor-tracker.update');
    Route::resource('qc', QualityControlController::class)->only(['index', 'store']);
    Route::get('/qc/{inspection}/certificate', [QualityControlController::class, 'certificate'])->name('qc.certificate');

    // Denim Washing Department
    Route::get('/washing', [WashingController::class, 'dashboard'])->name('washing.dashboard');
    Route::get('/washing/orders', [WashingController::class, 'index'])->name('washing.orders.index');
    Route::post('/washing/orders', [WashingController::class, 'storeOrder'])->name('washing.orders.store');
    Route::get('/washing/orders/{id}', [WashingController::class, 'showOrder'])->name('washing.orders.show');
    Route::post('/washing/orders/{id}/start', [WashingController::class, 'startOrder'])->name('washing.orders.start');
    Route::post('/washing/orders/{id}/complete', [WashingController::class, 'completeOrder'])->name('washing.orders.complete');
    Route::post('/washing/orders/{id}/qc', [WashingController::class, 'recordQc'])->name('washing.orders.qc');
    Route::get('/washing/recipes', [WashingController::class, 'recipes'])->name('washing.recipes.index');
    Route::post('/washing/recipes', [WashingController::class, 'storeRecipe'])->name('washing.recipes.store');
    Route::get('/washing/processes', [WashingController::class, 'processes'])->name('washing.processes.index');
    Route::post('/washing/processes', [WashingController::class, 'storeProcess'])->name('washing.processes.store');

    // Garment Dyeing Department
    Route::get('/dyeing', [DyeingController::class, 'dashboard'])->name('dyeing.dashboard');
    Route::get('/dyeing/orders', [DyeingController::class, 'index'])->name('dyeing.orders.index');
    Route::post('/dyeing/orders', [DyeingController::class, 'storeOrder'])->name('dyeing.orders.store');
    Route::get('/dyeing/orders/{id}', [DyeingController::class, 'showOrder'])->name('dyeing.orders.show');
    Route::post('/dyeing/orders/{id}/start', [DyeingController::class, 'startOrder'])->name('dyeing.orders.start');
    Route::post('/dyeing/orders/{id}/complete', [DyeingController::class, 'completeOrder'])->name('dyeing.orders.complete');
    Route::post('/dyeing/orders/{id}/qc', [DyeingController::class, 'recordQc'])->name('dyeing.orders.qc');
    Route::get('/dyeing/recipes', [DyeingController::class, 'recipes'])->name('dyeing.recipes.index');
    Route::post('/dyeing/recipes', [DyeingController::class, 'storeRecipe'])->name('dyeing.recipes.store');
    Route::get('/dyeing/colors', [DyeingController::class, 'colors'])->name('dyeing.colors.index');
    Route::post('/dyeing/colors', [DyeingController::class, 'storeColor'])->name('dyeing.colors.store');
    Route::post('/dyeing/shades', [DyeingController::class, 'storeShade'])->name('dyeing.shades.store');

    // 06. TRANSPORT & LOGISTICS
    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
    Route::post('/transport/vehicles', [TransportController::class, 'storeVehicle'])->name('transport.vehicles.store');
    Route::post('/transport/trips', [TransportController::class, 'storeTrip'])->name('transport.trips.store');
    Route::match(['put', 'patch'], '/transport/trips/{trip}/status', [TransportController::class, 'updateTripStatus'])->name('transport.trips.status');
    Route::post('/transport/gate-passes', [TransportController::class, 'storeGatePass'])->name('transport.gatePasses.store');
    Route::post('/transport/gate_passes', [TransportController::class, 'storeGatePass'])->name('transport.gate_passes.store');
    Route::resource('challans', DeliveryChallanController::class)->only(['index', 'create', 'store', 'show']);

    // 07. SALES & DISTRIBUTION
    Route::post('/sales/{sale}/payment', [SaleController::class, 'addPayment'])->name('sales.payment');
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('customers', CustomerController::class);
    Route::get('/customers/{customer}/ledger', [\App\Http\Controllers\LedgerController::class, 'customer'])->name('customers.ledger');
    Route::post('/customers/{customer}/payment', [CustomerController::class, 'recordPayment'])->name('customers.payment');
    Route::resource('quotations', QuotationController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/quotations/{quotation}/convert', [QuotationController::class, 'convertToSale'])->name('quotations.convert');
    Route::resource('returns', ReturnController::class)->only(['index', 'create', 'store', 'show']);

    // 08. ACCOUNTS & FINANCE
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::post('/accounts/transfer', [AccountController::class, 'transfer'])->name('accounts.transfer');
    Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'destroy']);
    Route::get('/journals', [JournalController::class, 'index'])->name('journals.index');
    Route::post('/journals', [JournalController::class, 'store'])->name('journals.store');
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');

    // 09. ENGINEERING & ADMIN
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance/machines', [MaintenanceController::class, 'storeMachine'])->name('maintenance.machines.store');
    Route::post('/maintenance/logs', [MaintenanceController::class, 'storeLog'])->name('maintenance.logs.store');
    Route::post('/maintenance/logs/{log}/complete', [MaintenanceController::class, 'completeLog'])->name('maintenance.logs.complete');
    Route::get('/it-assets', [ItAssetController::class, 'index'])->name('it_assets.index');
    Route::post('/it-assets', [ItAssetController::class, 'store'])->name('it_assets.store');
    Route::post('/it-assets/{asset}/status', [ItAssetController::class, 'updateStatus'])->name('it_assets.status');
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::post('/employees/payroll', [EmployeeController::class, 'generatePayroll'])->name('employees.payroll');
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::patch('/services/{ticket}/status', [ServiceController::class, 'updateStatus'])->name('services.status');
    Route::resource('projects', ProjectController::class)->only(['index', 'store', 'show']);
    Route::post('/projects/{project}/cost', [ProjectController::class, 'addCost'])->name('projects.cost');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/printable', [ReportController::class, 'printable'])->name('reports.printable');

    // Print Thermal Slip (58mm / 80mm) & Branded A4 PDF Documents
    Route::get('/print/thermal-slip/{type}/{id}', [BarcodeLabelController::class, 'thermalSlip'])->name('print.thermal-slip');
    Route::get('/documents/{type}/{id}', \App\Http\Controllers\DocumentPrintController::class)->name('documents.a4');

    // 10. SYSTEM ADMINISTRATION (ADMIN CONTROL CENTER)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::get('/users/{user}/permissions', [AdminController::class, 'userPermissions'])->name('users.permissions');
        Route::post('/users/{user}/permissions', [AdminController::class, 'saveUserPermissions'])->name('users.permissions.save');

        Route::get('/departments', [AdminController::class, 'departments'])->name('departments.index');
        Route::post('/departments', [AdminController::class, 'storeDepartment'])->name('departments.store');
        Route::put('/departments/{department}', [AdminController::class, 'updateDepartment'])->name('departments.update');

        Route::get('/roles', [AdminController::class, 'roles'])->name('roles.index');
        Route::post('/roles', [AdminController::class, 'storeRole'])->name('roles.store');
        Route::get('/roles/{role}/matrix', [AdminController::class, 'roleMatrix'])->name('roles.matrix');
        Route::post('/roles/{role}/matrix', [AdminController::class, 'updateRoleMatrix'])->name('roles.matrix.update');

        Route::get('/tasks', [AdminController::class, 'tasks'])->name('tasks.index');
        Route::post('/tasks', [AdminController::class, 'storeTask'])->name('tasks.store');
        Route::post('/tasks/{task}/status', [AdminController::class, 'updateTaskStatus'])->name('tasks.status');

        Route::get('/workflows', [AdminController::class, 'workflows'])->name('workflows.index');
        Route::post('/workflows', [AdminController::class, 'storeWorkflow'])->name('workflows.store');

        Route::get('/security', [AdminController::class, 'securityLogs'])->name('security.index');
        Route::get('/audit', \App\Http\Controllers\AuditLogController::class)->name('audit.index');

        // Backup & Restore Center
        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups/create', [BackupController::class, 'create'])->name('backups.create');
        Route::get('/backups/download-latest', [BackupController::class, 'downloadLatest'])->name('backups.download-latest');
        Route::get('/backups/{id}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::post('/backups/upload', [BackupController::class, 'upload'])->name('backups.upload');
        Route::post('/backups/restore', [BackupController::class, 'restore'])->name('backups.restore');
        Route::post('/backups/{id}/verify', [BackupController::class, 'verify'])->name('backups.verify');
        Route::delete('/backups/{id}', [BackupController::class, 'destroy'])->name('backups.destroy');
        Route::post('/backups/settings', [BackupController::class, 'saveSettings'])->name('backups.settings');

        // Dynamic Item Master, Categories, Collections & Custom Fields
        Route::get('/items', [ItemMasterController::class, 'index'])->name('items.index');
        Route::get('/items/create', [ItemMasterController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemMasterController::class, 'store'])->name('items.store');

        Route::get('/categories', [ItemMasterController::class, 'categories'])->name('categories.index');
        Route::post('/categories', [ItemMasterController::class, 'storeCategory'])->name('categories.store');

        Route::get('/collections', [ItemMasterController::class, 'collections'])->name('collections.index');
        Route::post('/collections', [ItemMasterController::class, 'storeCollection'])->name('collections.store');

        Route::get('/custom-fields', [ItemMasterController::class, 'customFields'])->name('custom-fields.index');
        Route::post('/custom-fields', [ItemMasterController::class, 'storeCustomField'])->name('custom-fields.store');
    });

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/settings/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::post('/settings/users/{id}', [SettingController::class, 'updateUser'])->name('settings.users.update');
});
