<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Bom;
use App\Models\Product;
use App\Models\ProductionMaterialIssue;
use App\Models\ProductionOrder;
use App\Models\QualityInspection;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected AccountingService $accountingService
    ) {}

    /**
     * Create a new Production Order from BOM specifications.
     */
    public function createProductionOrder(array $data): ProductionOrder
    {
        return DB::transaction(function () use ($data) {
            $bom = Bom::with('items.product')->findOrFail($data['bom_id']);
            $product = $bom->product;

            $orderNo = 'WO-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));
            $targetQty = (float) $data['target_quantity'];
            $batchRatio = $targetQty / max(1, (float) $bom->batch_size);

            $estimatedMaterialCost = 0;
            foreach ($bom->items as $item) {
                $qtyNeeded = $item->quantity * $batchRatio;
                $lineCost = $qtyNeeded * (float) $item->product->cost_price;
                $estimatedMaterialCost += $lineCost;
            }

            $estimatedLabor = (float) $bom->labor_cost * $batchRatio;
            $estimatedOverhead = (float) $bom->overhead_cost * $batchRatio;
            $totalCost = $estimatedMaterialCost + $estimatedLabor + $estimatedOverhead;

            $order = ProductionOrder::create([
                'organization_id' => $data['organization_id'] ?? 1,
                'branch_id' => $data['branch_id'] ?? 1,
                'order_no' => $orderNo,
                'bom_id' => $bom->id,
                'product_id' => $product->id,
                'warehouse_id' => $data['warehouse_id'], // Target Finished Goods Store
                'rm_warehouse_id' => $data['rm_warehouse_id'] ?? null, // Source Raw Materials Store
                'target_quantity' => $targetQty,
                'produced_quantity' => 0,
                'scrap_quantity' => 0,
                'planned_start_date' => $data['planned_start_date'],
                'due_date' => $data['due_date'] ?? null,
                'status' => 'planned',
                'total_material_cost' => $estimatedMaterialCost,
                'total_labor_cost' => $estimatedLabor,
                'total_overhead_cost' => $estimatedOverhead,
                'total_production_cost' => $totalCost,
                'unit_cost' => $totalCost / max(1, $targetQty),
                'assigned_engineer_id' => $data['assigned_engineer_id'] ?? auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Create Material Issue Requirements
            foreach ($bom->items as $item) {
                $requiredQty = $item->quantity * $batchRatio;
                $cost = (float) $item->product->cost_price;

                ProductionMaterialIssue::create([
                    'production_order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'required_quantity' => $requiredQty,
                    'issued_quantity' => 0,
                    'unit_cost' => $cost,
                    'total_cost' => $requiredQty * $cost,
                    'status' => 'pending',
                ]);
            }

            return $order;
        });
    }

    /**
     * Issue raw materials from RM store to the production floor.
     */
    public function issueMaterials(ProductionOrder $order, int $rmWarehouseId): ProductionOrder
    {
        return DB::transaction(function () use ($order, $rmWarehouseId) {
            $order->load('materialIssues.product');

            foreach ($order->materialIssues as $issue) {
                if ($issue->status === 'issued') {
                    continue;
                }

                $qty = (float) $issue->required_quantity;

                // Deduct from RM Warehouse
                $this->inventoryService->adjustStock(
                    $issue->product_id,
                    $rmWarehouseId,
                    -$qty,
                    'production_issue',
                    $order->order_no,
                    "Material issue for Work Order #{$order->order_no}",
                    $issue->unit_cost
                );

                $issue->issued_quantity = $qty;
                $issue->status = 'issued';
                $issue->issued_at = now();
                $issue->save();
            }

            $order->rm_warehouse_id = $rmWarehouseId;
            $order->status = 'in_production';
            $order->actual_start_date = now()->toDateString();
            $order->save();

            return $order;
        });
    }

    /**
     * Complete production run: adds finished goods to FG warehouse and records manufacturing accounting.
     */
    public function completeProduction(
        ProductionOrder $order,
        float $actualProduced,
        float $scrapQty = 0,
        ?float $actualLabor = null,
        ?float $actualOverhead = null
    ): ProductionOrder {
        return DB::transaction(function () use ($order, $actualProduced, $scrapQty, $actualLabor, $actualOverhead) {
            $order->load(['product', 'warehouse', 'materialIssues']);

            $order->produced_quantity = $actualProduced;
            $order->scrap_quantity = $scrapQty;
            $order->completion_date = now()->toDateString();
            $order->status = 'completed';

            if ($actualLabor !== null) {
                $order->total_labor_cost = $actualLabor;
            }
            if ($actualOverhead !== null) {
                $order->total_overhead_cost = $actualOverhead;
            }

            $totalMaterial = (float) $order->materialIssues->sum('total_cost');
            $totalCost = $totalMaterial + (float) $order->total_labor_cost + (float) $order->total_overhead_cost;
            $order->total_material_cost = $totalMaterial;
            $order->total_production_cost = $totalCost;
            $order->unit_cost = $totalCost / max(1, $actualProduced);
            $order->save();

            // Add finished goods to Finished Goods Warehouse
            $this->inventoryService->adjustStock(
                $order->product_id,
                $order->warehouse_id,
                $actualProduced,
                'production_output',
                $order->order_no,
                "Manufactured batch #{$order->order_no} finished goods",
                $order->unit_cost
            );

            // Record Manufacturing Journal Entry
            $inventoryAssetAcc = Account::where('subtype', 'inventory')->first();
            $cogsOrWipAcc = Account::where('subtype', 'cogs')->first() ?? $inventoryAssetAcc;

            if ($inventoryAssetAcc && $cogsOrWipAcc) {
                $this->accountingService->recordJournalEntry(
                    $order->order_no,
                    "Manufacturing output: {$actualProduced} {$order->product->unit} of {$order->product->name}",
                    [
                        ['account_id' => $inventoryAssetAcc->id, 'debit' => $totalCost, 'credit' => 0, 'description' => "FG Inventory Inbound #{$order->order_no}"],
                        ['account_id' => $cogsOrWipAcc->id, 'debit' => 0, 'credit' => $totalCost, 'description' => "Materials & Overhead capitalized #{$order->order_no}"],
                    ]
                );
            }

            return $order;
        });
    }

    /**
     * Record Quality Control inspection.
     */
    public function recordInspection(ProductionOrder $order, array $data): QualityInspection
    {
        return DB::transaction(function () use ($order, $data) {
            $inspectionNo = 'QC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $inspection = QualityInspection::create([
                'production_order_id' => $order->id,
                'inspection_no' => $inspectionNo,
                'inspected_quantity' => $data['inspected_quantity'],
                'passed_quantity' => $data['passed_quantity'],
                'rejected_quantity' => $data['rejected_quantity'] ?? 0,
                'inspector_id' => auth()->id(),
                'status' => $data['status'] ?? 'passed',
                'remarks' => $data['remarks'] ?? null,
            ]);

            $order->status = 'qc_pending';
            $order->save();

            return $inspection;
        });
    }
}
