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

        $lowStockCount = Product::whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level')->count();
        $pendingReqs = StoreRequisition::whereIn('status', ['pending_approval', 'submitted', 'partially_issued'])->count();
        $pendingPurchases = Purchase::where('status', 'pending')->count();
        $efficiency = $targetQty > 0 ? round(($outputQty / $targetQty) * 100, 1) : 100;
        $rejectionRate = $inspectedQty > 0 ? round(($rejectedQty / $inspectedQty) * 100, 1) : 0;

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

        $overview = 'Total sales stand at ৳' . number_format($salesTotal)
            . ' against ৳' . number_format($purchaseTotal)
            . ' in purchases and ৳' . number_format($expenseTotal)
            . ' in operating expenses. Production efficiency is ' . $efficiency
            . '% with a ' . $rejectionRate . '% QC rejection rate.';

        $risks = [];
        if ($lowStockCount > 0) {
            $risks[] = "{$lowStockCount} SKU(s) at or below reorder threshold.";
        }
        if ($supplierDue > 0) {
            $risks[] = '৳' . number_format($supplierDue) . ' in supplier payables awaiting settlement.';
        }
        if ($customerDue > 0) {
            $risks[] = '৳' . number_format($customerDue) . ' in buyer receivables pending collection.';
        }
        if ($pendingReqs > 0) {
            $risks[] = "{$pendingReqs} store requisition(s) awaiting issue or approval.";
        }
        if (empty($risks)) {
            $risks[] = 'No critical operational bottlenecks detected.';
        }

        $actions = [
            $lowStockCount > 0
                ? "Raise purchase orders for {$lowStockCount} low-stock item(s) to prevent line stoppages."
                : 'Maintain current inventory buffer and monitor daily fabric consumption.',
            $pendingReqs > 0
                ? "Review and issue {$pendingReqs} pending store requisition(s) for shop-floor lines."
                : 'Keep cutting & sewing line requisitions synchronized with daily targets.',
            ($supplierDue > 0 || $customerDue > 0)
                ? 'Follow up on ৳' . number_format($customerDue) . ' receivables and schedule ৳' . number_format($supplierDue) . ' payables.'
                : 'Audit monthly expenses (৳' . number_format($expenseTotal) . ') against sales margin.',
        ];

        $source = 'Live ERP Intelligence';
        $aiText = null;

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

                $text = trim(collect($response->json('content'))->where('type', 'text')->pluck('text')->implode("\n"));
                if ($text !== '') {
                    $aiText = $text;
                    $source = 'Claude AI Analyst';
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $plainSummary = $aiText ?? implode("\n", [
            'OVERVIEW: ' . $overview,
            'KEY RISKS: ' . implode(' ', $risks),
            'RECOMMENDED ACTIONS: 1. ' . $actions[0] . ' 2. ' . $actions[1] . ' 3. ' . $actions[2],
        ]);

        return response()->json([
            'summary' => $plainSummary,
            'brief' => [
                'source' => $source,
                'generated_at' => now()->format('h:i:s A'),
                'overview' => $aiText ?? $overview,
                'is_ai' => $aiText !== null,
                'metrics' => [
                    ['label' => 'Sales', 'value' => '৳' . number_format($salesTotal)],
                    ['label' => 'Efficiency', 'value' => $efficiency . '%'],
                    ['label' => 'QC Reject', 'value' => $rejectionRate . '%'],
                    ['label' => 'Low Stock', 'value' => $lowStockCount . ' SKUs'],
                ],
                'risks' => $risks,
                'actions' => $actions,
            ],
        ]);
    }
}
