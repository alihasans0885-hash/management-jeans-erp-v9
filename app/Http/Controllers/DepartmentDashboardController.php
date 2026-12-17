<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Employee, Expense, FabricRoll, Inventory, ItAsset, MaintenanceLog, Product, ProductionOrder, Project, Purchase, QualityInspection, Sale, ServiceTicket, StoreRequisition, Supplier};
use Illuminate\Http\Request;

class DepartmentDashboardController extends Controller
{
    public const NAMES = ['store' => 'Store', 'purchase' => 'Purchase', 'production' => 'Production', 'sales' => 'Sales', 'accounts' => 'Accounts', 'it' => 'IT', 'hr' => 'HR'];

    public function __invoke(Request $request, string $department)
    {
        abort_unless(isset(self::NAMES[$department]), 404);

        $period = $request->query('period', 'all');
        $search = trim((string) $request->query('search', ''));
        $since = match ($period) {
            'month' => now()->startOfMonth()->toDateString(),
            '3m' => now()->subMonths(3)->startOfMonth()->toDateString(),
            '6m' => now()->subMonths(6)->startOfMonth()->toDateString(),
            default => null,
        };

        $n = fn ($v) => number_format((float) $v);
        $monthly = function (string $model, string $column) {
            $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

            return [$months->map->format('M Y'), $months->map(fn ($m) => (float) $model::whereBetween('date', [$m->toDateString(), $m->copy()->endOfMonth()->toDateString()])->sum($column))];
        };
        $byStatus = function (string $model) {
            $rows = $model::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            return [$rows->keys()->map(fn ($s) => ucfirst(str_replace('_', ' ', $s))), $rows->values()];
        };
        $owing = fn (string $model) => $model::where('current_balance', '>', 0)->orderByDesc('current_balance')->limit(10)->get()
            ->mapWithKeys(fn ($p) => [$p->name => '৳' . $n($p->current_balance)]);

        [$kpis, $chartTitle, $chart, $listTitle, $list] = match ($department) {
            'store' => [
                [
                    'Units in stock' => $n(Inventory::sum('quantity')),
                    'Products' => $n(Product::count()),
                    'Fabric rolls' => $n(FabricRoll::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->count()),
                    'Requisitions' => $n(StoreRequisition::when($since, fn ($q) => $q->whereDate('request_date', '>=', $since))->count()),
                ],
                'Requisitions by status',
                $byStatus(StoreRequisition::class),
                'Latest requisitions',
                StoreRequisition::when($since, fn ($q) => $q->whereDate('request_date', '>=', $since))
                    ->latest()->limit(10)->get()
                    ->mapWithKeys(fn ($r) => [$r->requisition_no . ' (' . $r->department . ')' => ucfirst(str_replace('_', ' ', $r->status))]),
            ],
            'purchase' => [
                [
                    'Total purchased' => '৳' . $n(Purchase::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('total_amount')),
                    'Paid' => '৳' . $n(Purchase::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('paid_amount')),
                    'Due' => '৳' . $n(Purchase::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('due_amount')),
                    'Suppliers' => $n(Supplier::count()),
                ],
                'Purchases, last 6 months',
                $monthly(Purchase::class, 'total_amount'),
                'Highest supplier balances',
                $owing(Supplier::class),
            ],
            'sales' => [
                [
                    'Total sales' => '৳' . $n(Sale::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('total_amount')),
                    'Collected' => '৳' . $n(Sale::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('paid_amount')),
                    'Due' => '৳' . $n(Sale::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('due_amount')),
                    'Buyers' => $n(Customer::count()),
                ],
                'Sales, last 6 months',
                $monthly(Sale::class, 'total_amount'),
                'Highest buyer balances',
                $owing(Customer::class),
            ],
            'accounts' => [
                [
                    'Receivable' => '৳' . $n(Sale::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('due_amount')),
                    'Payable' => '৳' . $n(Purchase::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('due_amount')),
                    'Expenses this month' => '৳' . $n(Expense::whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount')),
                    'Period expenses' => '৳' . $n(Expense::when($since, fn ($q) => $q->whereDate('date', '>=', $since))->sum('amount')),
                ],
                'Expenses, last 6 months',
                $monthly(Expense::class, 'amount'),
                'Buyers who owe the most',
                $owing(Customer::class),
            ],
            'production' => [
                [
                    'Orders' => $n(ProductionOrder::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->count()),
                    'Target quantity' => $n(ProductionOrder::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->sum('target_quantity')),
                    'Produced' => $n(ProductionOrder::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->sum('produced_quantity')),
                    'Rejected in QC' => $n(QualityInspection::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->sum('rejected_quantity')),
                ],
                'Orders by status',
                $byStatus(ProductionOrder::class),
                'Latest orders',
                ProductionOrder::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))
                    ->latest()->limit(10)->get()
                    ->mapWithKeys(fn ($o) => [$o->order_no => ucfirst(str_replace('_', ' ', $o->status))]),
            ],
            'it' => [
                [
                    'IT assets' => $n(ItAsset::count()),
                    'Maintenance logs' => $n(MaintenanceLog::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->count()),
                    'IT support tickets' => $n(ServiceTicket::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->count()),
                    'IT requisitions' => $n(StoreRequisition::where('department', 'like', '%IT%')->count()),
                ],
                'IT assets by status',
                $byStatus(ItAsset::class),
                'Latest IT assets',
                ItAsset::latest()->limit(10)->get()->mapWithKeys(fn ($a) => [($a->asset_tag ?? $a->name) => ucfirst(str_replace('_', ' ', (string) $a->status))]),
            ],
            'hr' => [
                [
                    'Employees' => $n(Employee::count()),
                    'Service tickets' => $n(ServiceTicket::when($since, fn ($q) => $q->whereDate('created_at', '>=', $since))->count()),
                    'Projects' => $n(Project::count()),
                ],
                'Service tickets by status',
                $byStatus(ServiceTicket::class),
                'Recent employees',
                Employee::latest()->limit(10)->get()->mapWithKeys(fn ($e) => [$e->name => $e->designation ?? 'Staff']),
            ],
        };

        return view('dashboard.department', [
            'name' => self::NAMES[$department],
            'departmentKey' => $department,
            'period' => $period,
            'search' => $search,
        ] + compact('kpis', 'chartTitle', 'chart', 'listTitle', 'list'));
    }
}
