<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use App\Models\QualityInspection;
use App\Models\Sale;
use App\Models\StoreRequisition;
use Illuminate\Support\Facades\Http;

class AiSummaryController extends Controller
{
    public function __invoke()
    {
        $salesTotal = (float) Sale::sum('total_amount');
        $customerDue = (float) Sale::sum('due_amount');
        $purchaseTotal = (float) Purchase::sum('total_amount');
        $supplierDue = (float) Purchase::sum('due_amount');
        $expenseTotal = (float) Expense::sum('amount');
        $targetQty = (float) ProductionOrder::sum('target_quantity');
        $outputQty = (float) ProductionOrder::sum('produced_quantity');
        $inspectedQty = (float) QualityInspection::sum('inspected_quantity');
        $rejectedQty = (float) QualityInspection::sum('rejected_quantity');

        $figures = [
            'sales_total' => $salesTotal,
            'customer_due' => $customerDue,
            'purchase_total' => $purchaseTotal,
            'supplier_due' => $supplierDue,
            'expense_total' => $expenseTotal,
            'production_target_qty' => $targetQty,
            'production_output_qty' => $outputQty,
            'inspected_qty' => $inspectedQty,
            'rejected_qty' => $rejectedQty,
        ];

        $key = config('services.anthropic.key');
        if ($key) {
            try {
                $response = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
                    ->timeout(20)
                    ->post('https://api.anthropic.com/v1/messages', [
                        'model' => config('services.anthropic.model', 'claude-3-5-sonnet-latest'),
                        'max_tokens' => 600,
                        'system' => 'You are a business analyst for a jeans manufacturer. Reply in plain English without markdown: a short overview, key risks, and three actions. Use only the figures given. Amounts are in BDT.',
                        'messages' => [['role' => 'user', 'content' => json_encode($figures)]],
                    ])->throw();

                $summary = collect($response->json('content'))->where('type', 'text')->pluck('text')->implode("\n");
                if (trim($summary) !== '') {
                    return response()->json(['summary' => $summary]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Built-in Live ERP Operations Brief (no external API key required)
        $lowStockCount = Product::whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level')->count();
        $pendingReqs = StoreRequisition::whereIn('status', ['pending_approval', 'submitted', 'partially_issued'])->count();
        $pendingPurchases = Purchase::where('status', 'pending')->count();
        $efficiency = $targetQty > 0 ? round(($outputQty / $targetQty) * 100, 1) : 100;
        $rejectionRate = $inspectedQty > 0 ? round(($rejectedQty / $inspectedQty) * 100, 1) : 0;

        $risks = [];
        if ($lowStockCount > 0) {
            $risks[] = "{$lowStockCount} SKU(s) are at or below reorder level.";
        }
        if ($supplierDue > 0) {
            $risks[] = 'BDT ' . number_format($supplierDue) . ' in supplier payables awaiting settlement.';
        }
        if ($customerDue > 0) {
            $risks[] = 'BDT ' . number_format($customerDue) . ' in buyer receivables pending collection.';
        }
        if ($pendingReqs > 0) {
            $risks[] = "{$pendingReqs} store requisition(s) awaiting issue or approval.";
        }
        if (empty($risks)) {
            $risks[] = 'No critical operational bottlenecks detected.';
        }

        $actions = [];
        $actions[] = $lowStockCount > 0
            ? "1. Raise purchase orders for {$lowStockCount} low-stock item(s) to avoid production halts."
            : '1. Maintain current inventory buffer and monitor daily fabric consumption.';
        $actions[] = $pendingReqs > 0
            ? "2. Review and issue {$pendingReqs} pending store requisition(s) for shop-floor lines."
            : '2. Keep cutting & sewing line requisitions synchronized with daily targets.';
        $actions[] = $supplierDue > 0 || $customerDue > 0
            ? '3. Follow up on BDT ' . number_format($customerDue) . ' receivables and schedule BDT ' . number_format($supplierDue) . ' supplier settlements.'
            : '3. Audit monthly expenses (BDT ' . number_format($expenseTotal) . ') against sales margin.';

        $summary = implode("\n", [
            'OVERVIEW: Total sales stand at BDT ' . number_format($salesTotal) . ' against BDT ' . number_format($purchaseTotal) . ' in purchases and BDT ' . number_format($expenseTotal) . ' in expenses. Production efficiency is ' . $efficiency . '% with a ' . $rejectionRate . '% QC rejection rate (' . $pendingPurchases . ' pending POs).',
            'KEY RISKS: ' . implode(' ', $risks),
            'RECOMMENDED ACTIONS: ' . implode(' ', $actions),
        ]);

        return response()->json(['summary' => $summary]);
    }
}
