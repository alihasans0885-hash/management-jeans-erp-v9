<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->toDateString();

        $totalSales = Sale::whereBetween('date', [$startDate, $endDate])->sum('total_amount');
        $totalPurchases = Purchase::whereBetween('date', [$startDate, $endDate])->sum('total_amount');
        $totalExpenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');

        $stockValuation = (float) DB::table('inventories')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->selectRaw('COALESCE(SUM(inventories.quantity * products.cost_price), 0) as val')
            ->value('val');

        return view('reports.index', compact('startDate', 'endDate', 'totalSales', 'totalPurchases', 'totalExpenses', 'stockValuation'));
    }

    public function financial()
    {
        $accounts = Account::orderBy('code')->get();

        // 1. Trial Balance calculation
        $trialBalance = $accounts->map(function ($acc) {
            $isDebitNormal = in_array($acc->type, ['asset', 'expense']);
            $bal = (float) $acc->current_balance;

            $debit = 0;
            $credit = 0;

            if ($isDebitNormal) {
                if ($bal >= 0) {
                    $debit = $bal;
                } else {
                    $credit = abs($bal);
                }
            } else {
                if ($bal >= 0) {
                    $credit = $bal;
                } else {
                    $debit = abs($bal);
                }
            }

            return [
                'code' => $acc->code,
                'name' => $acc->name,
                'type' => $acc->type,
                'debit' => $debit,
                'credit' => $credit,
            ];
        });

        $totalDebit = $trialBalance->sum('debit');
        $totalCredit = $trialBalance->sum('credit');

        // 2. Profit & Loss calculation
        $salesRevenue = (float) Account::where('type', 'income')->sum('current_balance');
        $cogs = (float) Account::where('subtype', 'cogs')->sum('current_balance');
        $grossProfit = $salesRevenue - $cogs;
        $operatingExpenses = (float) Account::where('type', 'expense')->where('subtype', '!=', 'cogs')->sum('current_balance');
        $netProfit = $grossProfit - $operatingExpenses;

        // 3. Balance Sheet calculation
        $totalAssets = (float) Account::where('type', 'asset')->sum('current_balance');
        $totalLiabilities = (float) Account::where('type', 'liability')->sum('current_balance');
        $totalEquity = (float) Account::where('type', 'equity')->sum('current_balance') + $netProfit;

        return view('reports.financial', compact(
            'trialBalance',
            'totalDebit',
            'totalCredit',
            'salesRevenue',
            'cogs',
            'grossProfit',
            'operatingExpenses',
            'netProfit',
            'totalAssets',
            'totalLiabilities',
            'totalEquity'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->query('type', 'sales');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"inomanage_{$type}_report.csv\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($type) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel rendering of currency symbols and Unicode
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'sales') {
                fputcsv($handle, ['Invoice No', 'Date', 'Customer', 'Subtotal', 'Tax', 'Total', 'Paid', 'Due', 'Payment Status']);
                foreach (Sale::with('customer')->cursor() as $s) {
                    fputcsv($handle, [$s->invoice_no, $s->date, $s->customer->name ?? '', $s->subtotal, $s->tax_amount, $s->total_amount, $s->paid_amount, $s->due_amount, $s->payment_status]);
                }
            } elseif ($type === 'purchases') {
                fputcsv($handle, ['PO No', 'Invoice No', 'Date', 'Supplier', 'Total', 'Paid', 'Due', 'Status', 'Payment Status']);
                foreach (Purchase::with('supplier')->cursor() as $p) {
                    fputcsv($handle, [$p->purchase_no, $p->invoice_no, $p->date, $p->supplier->name ?? '', $p->total_amount, $p->paid_amount, $p->due_amount, $p->status, $p->payment_status]);
                }
            } elseif ($type === 'inventory') {
                fputcsv($handle, ['Product SKU', 'Product Name', 'Category', 'Unit Cost', 'Selling Price', 'Total Stock', 'Valuation']);
                foreach (Product::with('category')->cursor() as $p) {
                    $stock = $p->total_stock;
                    fputcsv($handle, [$p->sku, $p->name, $p->category->name ?? '', $p->cost_price, $p->selling_price, $stock, $stock * $p->cost_price]);
                }
            } elseif ($type === 'rolls') {
                fputcsv($handle, ['Roll No', 'Barcode', 'Fabric Name', 'Type', 'Color', 'Shade', 'Lot No', 'Batch No', 'Weight (KG)', 'Original (Yds)', 'Remaining (Yds)', 'Status']);
                foreach (\App\Models\FabricRoll::cursor() as $r) {
                    fputcsv($handle, [$r->roll_no, $r->barcode, $r->fabric_name, $r->fabric_type, $r->color, $r->shade, $r->lot_number, $r->batch_number, $r->roll_weight, $r->original_length, $r->remaining_length, $r->status]);
                }
            } elseif ($type === 'boxes') {
                fputcsv($handle, ['Box Code', 'Barcode', 'Box Name', 'Container Type', 'Warehouse', 'Status', 'Total Distinct Items', 'Total Units']);
                foreach (\App\Models\Box::with('warehouse')->cursor() as $b) {
                    fputcsv($handle, [$b->box_code, $b->barcode, $b->box_name, $b->box_type, $b->warehouse?->name ?? 'Store', $b->status, $b->total_items, $b->total_quantity]);
                }
            } elseif ($type === 'production') {
                fputcsv($handle, ['Order No', 'Product', 'Target Qty', 'Produced Qty', 'Scrap Qty', 'Status', 'Material Cost', 'Total Cost']);
                foreach (\App\Models\ProductionOrder::with('product')->cursor() as $po) {
                    fputcsv($handle, [$po->order_no, $po->product?->name ?? '', $po->target_quantity, $po->produced_quantity, $po->scrap_quantity, $po->status, $po->total_material_cost, $po->total_production_cost]);
                }
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printable(Request $request)
    {
        $reportType = $request->input('type', 'stock_valuation');
        $orientation = $request->input('orientation', 'portrait'); // portrait or landscape
        $org = \App\Models\Organization::first();

        $title = 'INVENTORY VALUATION & AUDIT REPORT';
        $rows = [];
        $columns = [];
        $summary = [];

        if ($reportType === 'stock_valuation') {
            $title = 'JEANS MANUFACTURING INVENTORY VALUATION REPORT';
            $columns = ['SKU Code', 'Item Name / Trims', 'Category', 'Unit Cost', 'In Stock', 'Unit', 'Asset Valuation'];
            $products = Product::with('category')->get();
            $totVal = 0;
            $totQty = 0;
            foreach ($products as $p) {
                $stock = (float) $p->total_stock;
                $val = $stock * (float)$p->cost_price;
                $totVal += $val;
                $totQty += $stock;
                $rows[] = [
                    $p->sku,
                    $p->name,
                    $p->category?->name ?? 'General',
                    '$' . number_format($p->cost_price, 2),
                    number_format($stock),
                    $p->unit,
                    '$' . number_format($val, 2),
                ];
            }
            $summary = [
                'Total Stocked Units' => number_format($totQty),
                'Total Asset Valuation' => '$' . number_format($totVal, 2),
            ];
        } elseif ($reportType === 'fabric_rolls') {
            $title = 'DENIM FABRIC ROLLS & SHADE AUDIT REPORT';
            $columns = ['Roll ID', 'Barcode', 'Fabric Name', 'Shade & Cast', 'Lot / Batch', 'Original (Yds)', 'Remaining (Yds)', 'Status'];
            $rolls = \App\Models\FabricRoll::all();
            $totRem = 0;
            foreach ($rolls as $r) {
                $totRem += (float) $r->remaining_length;
                $rows[] = [
                    $r->roll_no,
                    $r->barcode,
                    $r->fabric_name,
                    $r->shade,
                    "Lot: {$r->lot_number}",
                    number_format($r->original_length, 1),
                    number_format($r->remaining_length, 1),
                    ucfirst(str_replace('_', ' ', $r->status)),
                ];
            }
            $summary = [
                'Total Rolls' => count($rolls),
                'Total Active Yardage' => number_format($totRem, 1) . ' Yards',
            ];
        } elseif ($reportType === 'boxes') {
            $title = 'BOX & CARTON ACCESSORIES TRACKING REPORT';
            $columns = ['Box Code', 'Barcode', 'Box Name', 'Type', 'Total Items', 'Quantity Units', 'Status'];
            $boxes = \App\Models\Box::all();
            $totUnits = 0;
            foreach ($boxes as $b) {
                $totUnits += (float)$b->total_quantity;
                $rows[] = [
                    $b->box_code,
                    $b->barcode,
                    $b->box_name,
                    ucwords(str_replace('_', ' ', $b->box_type)),
                    $b->total_items . ' items',
                    number_format($b->total_quantity) . ' pcs',
                    ucfirst($b->status),
                ];
            }
            $summary = [
                'Total Container Boxes' => count($boxes),
                'Total Packaged Accessories' => number_format($totUnits) . ' Pcs',
            ];
        }

        return view('reports.printable', compact('org', 'title', 'columns', 'rows', 'summary', 'orientation', 'reportType'));
    }
}
