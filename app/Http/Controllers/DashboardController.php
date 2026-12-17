<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StoreRequisition;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        // 1. Total Stock Value & Inventory Metrics
        $totalStockValue = (float) DB::table('inventories')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->selectRaw('COALESCE(SUM(inventories.quantity * products.cost_price), 0) as val')
            ->value('val');

        $totalProductsCount = Product::count();
        $totalInventoryUnits = (float) Inventory::sum('quantity');

        // 2. Total Sales & Growth Metrics
        $totalSales = (float) Sale::sum('total_amount');
        $salesCount = Sale::count();

        $currentMonthSales = (float) Sale::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('total_amount');

        $lastMonthSales = (float) Sale::whereMonth('date', now()->subMonth()->month)
            ->whereYear('date', now()->subMonth()->year)
            ->sum('total_amount');

        $salesGrowth = 0.0;
        if ($lastMonthSales > 0) {
            $salesGrowth = round((($currentMonthSales - $lastMonthSales) / $lastMonthSales) * 100, 1);
        } elseif ($currentMonthSales > 0) {
            $salesGrowth = 100.0;
        }

        // 3. Purchase Metrics & Today's Purchases
        $pendingPurchasesCount = Purchase::whereIn('status', ['pending', 'ordered'])->count();
        $pendingPurchasesAmount = (float) Purchase::whereIn('status', ['pending', 'ordered'])->sum('total_amount');
        $pendingSupplierPayments = (float) Purchase::where('payment_status', '!=', 'paid')->sum('due_amount');
        $todayPurchasesAmount = (float) Purchase::whereDate('date', now()->toDateString())->sum('total_amount');

        // 4. Requisitions & Production Metrics
        $pendingRequisitionsCount = StoreRequisition::whereIn('status', ['submitted', 'pending_approval'])->count();
        $todayProductionUnits = (float) ProductionOrder::whereDate('created_at', now()->toDateString())->sum('produced_quantity');
        $activeProductionOrdersCount = ProductionOrder::whereIn('status', ['in_production', 'material_issued'])->count();
        $totalProductionOrdersCount = ProductionOrder::count();

        // 5. Low Stock & Critical Stock Alerts
        $lowStockQuery = Product::with(['category', 'inventories.warehouse'])
            ->select('products.*')
            ->selectSub(function ($query) {
                $query->from('inventories')
                    ->whereColumn('inventories.product_id', 'products.id')
                    ->selectRaw('COALESCE(SUM(quantity), 0)');
            }, 'total_stock')
            ->whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level');

        $lowStockItems = (clone $lowStockQuery)->orderBy('total_stock', 'asc')->get();
        $lowStockCount = $lowStockItems->count();
        $criticalStockCount = $lowStockItems->filter(fn($p) => $p->total_stock <= ($p->reorder_level / 2))->count();

        // 6. Stock by Warehouse Breakdown
        $warehouses = $this->inventoryService->getWarehouseValuation();

        // 7. Stock by Category Breakdown (Single SQL aggregation for 1M+ row scale)
        $categoriesStock = DB::table('categories')
            ->leftJoin('products', 'products.category_id', '=', 'categories.id')
            ->leftJoin('inventories', 'inventories.product_id', '=', 'products.id')
            ->selectRaw('categories.id, categories.name, COUNT(DISTINCT products.id) as product_count, COALESCE(SUM(inventories.quantity * products.cost_price), 0) as stock_valuation')
            ->groupBy('categories.id', 'categories.name')
            ->havingRaw('COALESCE(SUM(inventories.quantity * products.cost_price), 0) > 0 OR COUNT(DISTINCT products.id) > 0')
            ->get();

        $categoryTotalVal = $categoriesStock->sum('stock_valuation');
        $categoriesStock->transform(function ($c) use ($categoryTotalVal) {
            $c->percentage = $categoryTotalVal > 0 ? round(($c->stock_valuation / $categoryTotalVal) * 100, 1) : 0;
            return $c;
        });

        // 8. Monthly Sales & Purchases Analytics (Past 12 Months)
        $chartMonths = [];
        $salesChartData = [];
        $purchasesChartData = [];
        $inventoryTrendData = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthKey = $date->format('M Y');
            $chartMonths[] = $monthKey;

            $monthSales = (float) Sale::whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('total_amount');

            $monthPurchases = (float) Purchase::whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('total_amount');

            $salesChartData[] = $monthSales;
            $purchasesChartData[] = $monthPurchases;

            // Live inventory valuation: current real stock valuation for the active period, 0 for inactive history
            $inventoryTrendData[] = ($i === 0) ? $totalStockValue : 0.0;
        }

        // 9. Department-wise Requisition Material Consumption
        $departmentConsumption = StoreRequisition::select('department', DB::raw('count(*) as total_reqs'))
            ->groupBy('department')
            ->get();

        // 10. Production Target vs Actual Comparison (Last 6 Orders)
        $recentProductionComparison = ProductionOrder::with('product')
            ->latest()
            ->limit(6)
            ->get();

        // 11. Tables Data: Approvals, Orders, Stock Movements
        $pendingApprovals = ApprovalRequest::with('requester')
            ->where('status', 'pending')
            ->latest()
            ->limit(6)
            ->get();

        $recentSales = Sale::with(['customer', 'warehouse'])
            ->latest('date')
            ->limit(6)
            ->get();

        $recentPurchases = Purchase::with(['supplier', 'warehouse'])
            ->latest('date')
            ->limit(6)
            ->get();

        $stockHistory = InventoryTransaction::with(['product', 'warehouse'])
            ->latest('created_at')
            ->limit(7)
            ->get();

        // Denim production flow: [label, count, note, route]
        $pipeline = [
            ['Fabric rolls', \App\Models\FabricRoll::count(), 'in register', 'fabric-rolls.index'],
            ['Production', \App\Models\ProductionOrder::where('status', '!=', 'completed')->count(), 'open orders', 'production.index'],
            ['Washing', \App\Models\WashOrder::count(), 'wash orders', 'washing.dashboard'],
            ['Dyeing', \App\Models\DyeOrder::count(), 'dye orders', 'dyeing.dashboard'],
            ['Quality check', \App\Models\QualityInspection::count(), 'inspections', 'qc.index'],
            ['Delivery', \App\Models\DeliveryChallan::count(), 'challans', 'challans.index'],
        ];
        $target = (float) \App\Models\ProductionOrder::sum('target_quantity');
        $inspected = (float) \App\Models\QualityInspection::sum('inspected_quantity');
        $efficiency = $target > 0 ? round(\App\Models\ProductionOrder::sum('produced_quantity') / $target * 100, 1) : null;
        $rejectRate = $inspected > 0 ? round(\App\Models\QualityInspection::sum('rejected_quantity') / $inspected * 100, 1) : null;

        // Department summaries
        $money = fn ($v) => ($request->user()?->organization?->currency_symbol ?? '৳') . ' ' . number_format((float) $v);
        $departments = [
            'Store' => \App\Models\StoreRequisition::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status')
                ->mapWithKeys(fn ($n, $status) => [ucfirst(str_replace('_', ' ', $status)) . ' requisitions' => number_format($n)])->all(),
            'Purchase' => [
                'Total purchased' => $money(\App\Models\Purchase::sum('total_amount')),
                'Paid to suppliers' => $money(\App\Models\Purchase::sum('paid_amount')),
                'Supplier due' => $money(\App\Models\Purchase::sum('due_amount')),
            ],
            'Sales' => [
                'Total sales' => $money(\App\Models\Sale::sum('total_amount')),
                'Collected' => $money(\App\Models\Sale::sum('paid_amount')),
                'Customer due' => $money(\App\Models\Sale::sum('due_amount')),
            ],
            'Accounts' => [
                'Receivable less payable' => $money(\App\Models\Sale::sum('due_amount') - \App\Models\Purchase::sum('due_amount')),
                'Expenses this month' => $money(\App\Models\Expense::whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount')),
                'Expenses all time' => $money(\App\Models\Expense::sum('amount')),
            ],
        ];

        return view('dashboard.index', compact(
            'departments',
            'pipeline',
            'efficiency',
            'rejectRate',
            'totalStockValue',
            'totalProductsCount',
            'totalInventoryUnits',
            'totalSales',
            'salesCount',
            'salesGrowth',
            'currentMonthSales',
            'pendingPurchasesCount',
            'pendingPurchasesAmount',
            'pendingSupplierPayments',
            'todayPurchasesAmount',
            'pendingRequisitionsCount',
            'todayProductionUnits',
            'activeProductionOrdersCount',
            'totalProductionOrdersCount',
            'lowStockCount',
            'criticalStockCount',
            'lowStockItems',
            'warehouses',
            'categoriesStock',
            'categoryTotalVal',
            'chartMonths',
            'salesChartData',
            'purchasesChartData',
            'inventoryTrendData',
            'departmentConsumption',
            'recentProductionComparison',
            'pendingApprovals',
            'recentSales',
            'recentPurchases',
            'stockHistory'
        ));
    }

    public function livePulse(): \Illuminate\Http\JsonResponse
    {
        $payload = \Illuminate\Support\Facades\Cache::remember('erp_live_pulse', 5, function () {
            $totalSales = (float) Sale::sum('total_amount');
            $totalStockValue = (float) DB::table('inventories')
                ->join('products', 'inventories.product_id', '=', 'products.id')
                ->selectRaw('COALESCE(SUM(inventories.quantity * products.cost_price), 0) as val')
                ->value('val');
            $pendingPurchasesCount = Purchase::whereIn('status', ['pending', 'ordered'])->count();
            $pendingSupplierPayments = (float) Purchase::where('payment_status', '!=', 'paid')->sum('due_amount');

            // Live cross-department activity stream
            $feed = collect();

            foreach (StoreRequisition::with('requester')->latest()->limit(4)->get() as $r) {
                $feed->push([
                    'dept' => 'Store / ' . $r->department,
                    'color' => 'blue',
                    'actor' => $r->requester?->name ?? 'Staff',
                    'title' => "Requisition {$r->requisition_no}",
                    'detail' => str_replace('_', ' ', ucfirst($r->status)),
                    'time' => $r->updated_at?->diffForHumans() ?? 'just now',
                    'ts' => $r->updated_at?->timestamp ?? 0,
                    'url' => route('requisitions.show', $r),
                ]);
            }

            foreach (ProductionOrder::with('product')->latest()->limit(4)->get() as $po) {
                $feed->push([
                    'dept' => 'Production',
                    'color' => 'indigo',
                    'actor' => 'Floor Supervisor',
                    'title' => "Order {$po->order_no}",
                    'detail' => ($po->product?->name ?? 'Batch') . " ({$po->produced_quantity}/{$po->target_quantity})",
                    'time' => $po->updated_at?->diffForHumans() ?? 'just now',
                    'ts' => $po->updated_at?->timestamp ?? 0,
                    'url' => route('production.show', $po),
                ]);
            }

            foreach (Purchase::with(['supplier', 'user'])->latest()->limit(3)->get() as $p) {
                $feed->push([
                    'dept' => 'Purchase',
                    'color' => 'amber',
                    'actor' => $p->user?->name ?? 'Procurement',
                    'title' => "PO {$p->purchase_no}",
                    'detail' => ($p->supplier?->name ?? 'Supplier') . ' • ' . ucfirst($p->status),
                    'time' => $p->updated_at?->diffForHumans() ?? 'just now',
                    'ts' => $p->updated_at?->timestamp ?? 0,
                    'url' => route('purchases.show', $p),
                ]);
            }

            foreach (Sale::with(['customer', 'user'])->latest()->limit(3)->get() as $s) {
                $feed->push([
                    'dept' => 'Sales',
                    'color' => 'emerald',
                    'actor' => $s->user?->name ?? 'Sales Staff',
                    'title' => "Invoice {$s->invoice_no}",
                    'detail' => ($s->customer?->name ?? 'Buyer') . ' • ' . ucfirst($s->payment_status),
                    'time' => $s->updated_at?->diffForHumans() ?? 'just now',
                    'ts' => $s->updated_at?->timestamp ?? 0,
                    'url' => route('sales.show', $s),
                ]);
            }

            foreach (\App\Models\Expense::latest()->limit(2)->get() as $e) {
                $feed->push([
                    'dept' => 'Accounts',
                    'color' => 'rose',
                    'actor' => 'Accounts',
                    'title' => "Expense: {$e->title}",
                    'detail' => $e->expense_category,
                    'time' => $e->updated_at?->diffForHumans() ?? 'just now',
                    'ts' => $e->updated_at?->timestamp ?? 0,
                    'url' => route('expenses.index'),
                ]);
            }

            foreach (\App\Models\ActivityLog::with('user')->latest()->limit(10)->get() as $log) {
                $act = (string) $log->action;
                $deptLabel = 'Admin';
                if (preg_match('/^(Store|Warehouse|Purchase|Production|Sales|Accounts|It|Hr|Admin|Management):/i', $act, $m)) {
                    $d = strtolower($m[1]);
                    $deptLabel = match ($d) {
                        'it' => 'IT',
                        'hr' => 'HR',
                        'management' => 'Admin',
                        default => ucfirst($d),
                    };
                }
                $feed->push([
                    'dept' => $deptLabel,
                    'color' => 'slate',
                    'actor' => $log->user?->name ?? 'System',
                    'title' => $act,
                    'detail' => (string) $log->description,
                    'time' => ($log->created_at?->format('H:i:s') ?? '') . ' • ' . ($log->created_at?->diffForHumans() ?? 'just now'),
                    'ts' => $log->created_at?->timestamp ?? 0,
                    'url' => route('admin.audit.index'),
                ]);
            }

            return [
                'totalSales' => number_format($totalSales),
                'totalStockValue' => number_format($totalStockValue),
                'pendingPurchasesCount' => number_format($pendingPurchasesCount),
                'pendingSupplierPayments' => number_format($pendingSupplierPayments),
                'liveFeed' => $feed->sortByDesc('ts')->take(18)->values(),
                'updatedAt' => now()->format('H:i:s'),
            ];
        });

        return response()->json($payload);
    }
}
