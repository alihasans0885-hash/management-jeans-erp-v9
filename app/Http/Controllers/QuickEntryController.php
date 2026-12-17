<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\StoreRequisition;
use App\Models\StoreRequisitionItem;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuickEntryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Parse a natural quick-text entry like:
     *   "12.5 oz Denim x 250"
     *   "JNS-1001 x 50 -> Cutting"
     *   "Rivets 500"
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => 'required|in:production,store,stock',
            'entry_text' => 'required|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'department' => 'nullable|string|max:100',
        ]);

        $user = $request->user();
        $mode = $validated['mode'];

        if (! $user->isSuperAdmin()) {
            $needed = $mode === 'production' ? 'production.create' : 'store.create';
            abort_unless($user->hasPermissionTo($needed), 403, 'You do not have permission for this quick entry.');
        }

        $raw = trim($validated['entry_text']);
        $department = trim((string) ($validated['department'] ?: 'Cutting'));

        // Extract optional "-> Department"
        if (preg_match('/^(.*?)\s*->\s*([a-zA-Z0-9\s\-_]+)$/', $raw, $m)) {
            $raw = trim($m[1]);
            $department = trim($m[2]);
        }

        // Extract quantity from patterns like "Item x 100", "Item * 100", "Item : 100", "Item +100", or trailing number "Item 100"
        $qty = null;
        $itemQuery = $raw;
        if (preg_match('/^(.*?)\s*(?:x|\*|:|\+)\s*(\d+(?:\.\d+)?)\s*$/i', $raw, $m)) {
            $itemQuery = trim($m[1]);
            $qty = (float) $m[2];
        } elseif (preg_match('/^(.*?)\s+(\d+(?:\.\d+)?)\s*$/', $raw, $m)) {
            $itemQuery = trim($m[1]);
            $qty = (float) $m[2];
        }

        if ($qty === null || $qty <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Please include a valid quantity, e.g. "Denim x 100" or "SKU-001 50".',
            ], 422);
        }

        $product = ! empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : Product::where('sku', $itemQuery)
                ->orWhere('barcode', $itemQuery)
                ->orWhere('name', 'like', "%{$itemQuery}%")
                ->first();

        if (! $product) {
            return response()->json([
                'ok' => false,
                'message' => "No product matched \"{$itemQuery}\". Try selecting from suggestions or enter exact SKU.",
            ], 422);
        }

        $warehouse = Warehouse::where('is_default', true)->first() ?? Warehouse::first();
        if (! $warehouse) {
            return response()->json(['ok' => false, 'message' => 'No warehouse configured.'], 422);
        }

        $result = DB::transaction(function () use ($mode, $product, $qty, $department, $warehouse, $user) {
            if ($mode === 'production') {
                $orderNo = 'PRO-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
                $order = ProductionOrder::create([
                    'organization_id' => $warehouse->organization_id,
                    'branch_id' => $warehouse->branch_id,
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'order_no' => $orderNo,
                    'target_quantity' => $qty,
                    'produced_quantity' => 0,
                    'status' => 'planned',
                    'planned_start_date' => now()->toDateString(),
                    'notes' => 'Created via Quick Text Entry',
                ]);

                return [
                    'reference' => $order->order_no,
                    'label' => "Production Order {$order->order_no}: {$product->name} × {$qty} {$product->unit}",
                    'url' => route('production.show', $order),
                ];
            }

            if ($mode === 'store') {
                $reqNo = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
                $req = StoreRequisition::create([
                    'organization_id' => $warehouse->organization_id,
                    'warehouse_id' => $warehouse->id,
                    'requester_id' => $user->id,
                    'requisition_no' => $reqNo,
                    'department' => $department,
                    'request_date' => now()->toDateString(),
                    'status' => 'submitted',
                    'purpose' => 'Quick Text Issue Request',
                ]);
                StoreRequisitionItem::create([
                    'store_requisition_id' => $req->id,
                    'product_id' => $product->id,
                    'quantity_requested' => $qty,
                    'unit' => $product->unit ?? 'Pcs',
                ]);

                return [
                    'reference' => $req->requisition_no,
                    'label' => "Store Requisition {$req->requisition_no} ({$department}): {$product->name} × {$qty} {$product->unit}",
                    'url' => route('requisitions.show', $req),
                ];
            }

            // mode === 'stock'
            $ref = 'QSTK-' . date('YmdHis');
            $this->inventoryService->adjustStock(
                $product->id,
                $warehouse->id,
                $qty,
                'adjustment',
                $ref,
                'Quick Text Stock Entry',
                (float) $product->cost_price
            );

            return [
                'reference' => $ref,
                'label' => "Stock Added ({$warehouse->name}): {$product->name} +{$qty} {$product->unit}",
                'url' => route('inventory.index', ['search' => $product->sku]),
            ];
        });

        return response()->json([
            'ok' => true,
            'message' => $result['label'],
            'entry' => $result,
        ]);
    }
}
