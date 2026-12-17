<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Record stock movement and update inventory record.
     */
    public function adjustStock(
        int $productId,
        int $warehouseId,
        float $quantity, // positive to increase, negative to decrease
        string $transactionType,
        string $referenceNo,
        ?string $notes = null,
        float $unitCost = 0
    ): Inventory {
        return DB::transaction(function () use ($productId, $warehouseId, $quantity, $transactionType, $referenceNo, $notes, $unitCost) {
            $inventory = Inventory::firstOrCreate(
                ['product_id' => $productId, 'warehouse_id' => $warehouseId],
                ['quantity' => 0, 'reserved_quantity' => 0, 'alert_quantity' => 10]
            );

            $inventory->quantity += $quantity;
            $inventory->save();

            InventoryTransaction::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'transaction_type' => $transactionType,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'reference_no' => $referenceNo,
                'notes' => $notes,
                'user_id' => auth()->id(),
            ]);

            return $inventory;
        });
    }

    /**
     * Execute a stock transfer between warehouses.
     */
    public function transferStock(
        int $fromWarehouseId,
        int $toWarehouseId,
        array $items, // [['product_id' => 1, 'quantity' => 5], ...]
        ?string $notes = null
    ): StockTransfer {
        return DB::transaction(function () use ($fromWarehouseId, $toWarehouseId, $items, $notes) {
            $trackingNo = 'TRF-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $transfer = StockTransfer::create([
                'tracking_no' => $trackingNo,
                'from_warehouse_id' => $fromWarehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'status' => 'completed',
                'transfer_date' => now()->toDateString(),
                'notes' => $notes,
                'initiated_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);

                // Deduct from origin
                $this->adjustStock(
                    $item['product_id'],
                    $fromWarehouseId,
                    -$item['quantity'],
                    'transfer_out',
                    $trackingNo,
                    "Stock transfer to warehouse #{$toWarehouseId}"
                );

                // Add to destination
                $this->adjustStock(
                    $item['product_id'],
                    $toWarehouseId,
                    $item['quantity'],
                    'transfer_in',
                    $trackingNo,
                    "Stock transfer from warehouse #{$fromWarehouseId}"
                );
            }

            return $transfer;
        });
    }

    /**
     * Get low stock items based on reorder level.
     */
    public function getLowStockProducts(int $limit = 10)
    {
        return Product::with(['category', 'inventories.warehouse'])
            ->select('products.*')
            ->selectSub(function ($query) {
                $query->from('inventories')
                    ->whereColumn('inventories.product_id', 'products.id')
                    ->selectRaw('COALESCE(SUM(quantity), 0)');
            }, 'total_stock')
            ->whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level')
            ->orderBy('total_stock', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get stock valuation grouped by warehouse.
     */
    public function getWarehouseValuation()
    {
        return Warehouse::withCount('inventories')
            ->get()
            ->map(function ($warehouse) {
                $stockData = DB::table('inventories')
                    ->join('products', 'inventories.product_id', '=', 'products.id')
                    ->where('inventories.warehouse_id', $warehouse->id)
                    ->selectRaw('
                        COALESCE(SUM(inventories.quantity), 0) as total_units,
                        COALESCE(SUM(inventories.quantity * products.cost_price), 0) as total_valuation,
                        COUNT(DISTINCT inventories.product_id) as total_products
                    ')
                    ->first();

                $warehouse->total_units = (float) ($stockData->total_units ?? 0);
                $warehouse->total_valuation = (float) ($stockData->total_valuation ?? 0);
                $warehouse->total_products = (int) ($stockData->total_products ?? 0);

                return $warehouse;
            });
    }
}
