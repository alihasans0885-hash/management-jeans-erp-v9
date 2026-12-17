<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Employee, Expense, FabricRoll, Inventory, ItAsset, MaintenanceLog, Product, ProductionOrder, Project, Purchase, QualityInspection, Sale, ServiceTicket, StoreRequisition, Supplier};

class DepartmentDashboardController extends Controller
{
    public const NAMES = ['store' => 'Store', 'purchase' => 'Purchase', 'production' => 'Production', 'sales' => 'Sales', 'accounts' => 'Accounts', 'it' => 'IT', 'hr' => 'HR'];

    public function __invoke(string $department)
    {
        abort_unless(isset(self::NAMES[$department]), 404);
        $n = fn ($v) => number_format((float) $v);
        $monthly = function (string $model, string $column) {
            $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

            return [$months->map->format('M Y'), $months->map(fn ($m) => (float) $model::whereBetween('date', [$m->toDateString(), $m->copy()->endOfMonth()->toDateString()])->sum($column))];
        };
        $byStatus = function (string $model) {
            $rows = $model::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            return [$rows->keys()->map(fn ($s) => ucfirst(str_replace('_', ' ', $s))), $rows->values()];
        };
        $owing = fn (string $model) => $model::where('current_balance', '>', 0)->orderByDesc('current_balance')->limit(8)->get()
            ->mapWithKeys(fn ($p) => [$p->name => '৳' . $n($p->current_balance)]);

        [$kpis, $chartTitle, $chart, $listTitle, $list] = match ($department) {
            'store' => [['Units in stock' => $n(Inventory::sum('quantity')), 'Products' => $n(Product::count()), 'Fabric rolls' => $n(FabricRoll::count()), 'Requisitions' => $n(StoreRequisition::count())],
                'Requisitions by status', $byStatus(StoreRequisition::class), 'Latest requisitions',
                StoreRequisition::latest()->limit(8)->get()->mapWithKeys(fn ($r) => ['Requisition #' . $r->id => ucfirst($r->status)])],
            'purchase' => [['Total purchased' => '৳' . $n(Purchase::sum('total_amount')), 'Paid' => '৳' . $n(Purchase::sum('paid_amount')), 'Due' => '৳' . $n(Purchase::sum('due_amount')), 'Suppliers' => $n(Supplier::count())],
                'Purchases, last 6 months', $monthly(Purchase::class, 'total_amount'), 'Highest supplier balances', $owing(Supplier::class)],
            'sales' => [['Total sales' => '৳' . $n(Sale::sum('total_amount')), 'Collected' => '৳' . $n(Sale::sum('paid_amount')), 'Due' => '৳' . $n(Sale::sum('due_amount')), 'Buyers' => $n(Customer::count())],
                'Sales, last 6 months', $monthly(Sale::class, 'total_amount'), 'Highest buyer balances', $owing(Customer::class)],
            'accounts' => [['Receivable' => '৳' . $n(Sale::sum('due_amount')), 'Payable' => '৳' . $n(Purchase::sum('due_amount')), 'Expenses this month' => '৳' . $n(Expense::whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount')), 'All expenses' => '৳' . $n(Expense::sum('amount'))],
                'Expenses, last 6 months', $monthly(Expense::class, 'amount'), 'Buyers who owe the most', $owing(Customer::class)],
            'production' => [['Orders' => $n(ProductionOrder::count()), 'Target quantity' => $n(ProductionOrder::sum('target_quantity')), 'Produced' => $n(ProductionOrder::sum('produced_quantity')), 'Rejected in QC' => $n(QualityInspection::sum('rejected_quantity'))],
                'Orders by status', $byStatus(ProductionOrder::class), 'Latest orders',
                ProductionOrder::latest()->limit(8)->get()->mapWithKeys(fn ($o) => [$o->order_no => ucfirst(str_replace('_', ' ', $o->status))])],
            'it' => [
                [
                    'IT assets' => $n(ItAsset::count()),
                    'Maintenance logs' => $n(MaintenanceLog::count()),
                    'IT support tickets' => $n(ServiceTicket::count()),
                    'IT requisitions' => $n(StoreRequisition::where('department', 'like', '%IT%')->count()),
                ],
                'IT assets by status',
                $byStatus(ItAsset::class),
                'Latest IT assets',
                ItAsset::latest()->limit(8)->get()->mapWithKeys(fn ($a) => [($a->asset_tag ?? $a->name) => ucfirst(str_replace('_', ' ', (string) $a->status))]),
            ],
            'hr' => [['Employees' => $n(Employee::count()), 'Service tickets' => $n(ServiceTicket::count()), 'Projects' => $n(Project::count())], null, null, null, []],
        };

        return view('dashboard.department', ['name' => self::NAMES[$department]] + compact('kpis', 'chartTitle', 'chart', 'listTitle', 'list'));
    }
}
