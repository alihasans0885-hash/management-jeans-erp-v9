<?php

namespace App\Http\Controllers;

use App\Models\BarcodeScanLog;
use App\Models\Box;
use App\Models\FabricRoll;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BarcodeScannerController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::where('is_active', true)->get();
        $recentLogs = BarcodeScanLog::with('warehouse', 'user')->latest()->limit(10)->get();

        return view('scanner.index', compact('warehouses', 'recentLogs'));
    }

    public function lookup(Request $request)
    {
        $code = trim($request->input('barcode', ''));
        $warehouseId = $request->input('warehouse_id');

        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Empty barcode provided.'], 422);
        }

        // 1. Check Fabric Roll
        $roll = FabricRoll::with('product')
            ->where('barcode', $code)
            ->orWhere('roll_no', $code)
            ->first();

        if ($roll) {
            return response()->json([
                'success' => true,
                'entity_type' => 'fabric_roll',
                'id' => $roll->id,
                'product_id' => $roll->product_id,
                'code' => $roll->roll_no,
                'barcode' => $roll->barcode,
                'name' => "{$roll->fabric_name} (Roll #{$roll->roll_no})",
                'shade' => $roll->shade,
                'lot_number' => $roll->lot_number,
                'batch_number' => $roll->batch_number,
                'color' => $roll->color,
                'gsm' => $roll->gsm,
                'width' => $roll->width,
                'unit' => 'Yard',
                'quantity' => (float)$roll->remaining_length,
                'original_length' => (float)$roll->original_length,
                'cost_price' => $roll->product?->cost_price ?? 0,
                'status' => $roll->status,
                'warehouse_id' => $roll->warehouse_id,
                'details' => "Shade: {$roll->shade} | Lot: {$roll->lot_number} | Bal: {$roll->remaining_length} Yds",
            ]);
        }

        // 2. Check Box / Carton
        $box = Box::with(['items.product', 'warehouse'])
            ->where('barcode', $code)
            ->orWhere('box_code', $code)
            ->first();

        if ($box) {
            $contents = $box->items->map(function ($bi) {
                return [
                    'product_id' => $bi->product_id,
                    'sku' => $bi->product?->sku,
                    'name' => $bi->product?->name,
                    'quantity' => (float)$bi->quantity,
                    'unit' => $bi->unit,
                    'unit_cost' => (float)$bi->unit_cost,
                ];
            });

            return response()->json([
                'success' => true,
                'entity_type' => 'box',
                'id' => $box->id,
                'code' => $box->box_code,
                'barcode' => $box->barcode,
                'name' => "{$box->box_name} ({$box->box_code})",
                'box_type' => ucwords(str_replace('_', ' ', $box->box_type)),
                'status' => $box->status,
                'total_items' => $box->total_items,
                'total_quantity' => (float)$box->total_quantity,
                'warehouse_id' => $box->warehouse_id,
                'contents' => $contents,
                'details' => "Contains {$box->total_items} items (Total: {$box->total_quantity} pcs)",
            ]);
        }

        // 3. Check Standard Product Master
        $product = Product::with(['category'])
            ->where('barcode', $code)
            ->orWhere('sku', $code)
            ->orWhere('qr_code', $code)
            ->first();

        if ($product) {
            $stock = 0;
            if ($warehouseId) {
                $stock = (float) Inventory::where('product_id', $product->id)
                    ->where('warehouse_id', $warehouseId)
                    ->value('quantity') ?? 0;
            } else {
                $stock = (float) $product->total_stock;
            }

            return response()->json([
                'success' => true,
                'entity_type' => 'product',
                'id' => $product->id,
                'product_id' => $product->id,
                'code' => $product->sku,
                'barcode' => $product->barcode,
                'name' => $product->name,
                'category' => $product->category?->name,
                'subcategory' => $product->subcategory,
                'color' => $product->color,
                'size' => $product->size,
                'material' => $product->material,
                'gsm' => $product->gsm,
                'unit' => $product->unit,
                'cost_price' => (float)$product->cost_price,
                'selling_price' => (float)$product->selling_price,
                'available_stock' => $stock,
                'quantity' => 1,
                'details' => "SKU: {$product->sku} | Stock in Store: {$stock} {$product->unit}",
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "Unrecognized Barcode [{$code}]. Record not found in Item Master, Fabric Rolls, or Boxes.",
        ], 404);
    }

    public function commit(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:receive,issue,transfer,count,bom_issue,return',
            'warehouse_id' => 'required|exists:warehouses,id',
            'target_warehouse_id' => 'nullable|exists:warehouses,id',
            'reference_no' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.entity_type' => 'required|in:product,fabric_roll,box',
            'items.*.entity_id' => 'required',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.barcode' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $whId = $validated['warehouse_id'];
            $targetWhId = $validated['target_warehouse_id'] ?? null;
            $mode = $validated['mode'];
            $refNo = $validated['reference_no'] ?: strtoupper($mode) . '-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
            $sessionId = Str::uuid()->toString();

            $processedCount = 0;

            foreach ($validated['items'] as $itemData) {
                $qty = (float) $itemData['quantity'];
                $barcode = $itemData['barcode'] ?? '';

                if ($itemData['entity_type'] === 'product') {
                    $product = Product::findOrFail($itemData['entity_id']);
                    $this->processProductStockMovement($product, $whId, $targetWhId, $mode, $qty, $refNo, $validated['notes'] ?? null);

                    BarcodeScanLog::create([
                        'scan_session_id' => $sessionId,
                        'barcode' => $barcode ?: $product->barcode,
                        'scanned_entity_type' => 'product',
                        'scanned_entity_id' => $product->id,
                        'mode' => $mode,
                        'warehouse_id' => $whId,
                        'quantity' => $qty,
                        'user_id' => auth()->id(),
                        'reference_no' => $refNo,
                        'is_posted' => true,
                    ]);
                    $processedCount++;
                } elseif ($itemData['entity_type'] === 'fabric_roll') {
                    $roll = FabricRoll::with('product')->findOrFail($itemData['entity_id']);

                    // Adjust roll balance if issue or return
                    if ($mode === 'issue' || $mode === 'bom_issue') {
                        if ($qty > $roll->remaining_length) {
                            throw new \Exception("Cannot issue {$qty} Yards from Roll #{$roll->roll_no}. Only {$roll->remaining_length} Yards remaining.");
                        }
                        $roll->remaining_length -= $qty;
                        $roll->status = ($roll->remaining_length <= 0) ? 'consumed' : 'partially_used';
                        $roll->save();
                    } elseif ($mode === 'return') {
                        $roll->remaining_length += $qty;
                        $roll->status = 'available';
                        $roll->save();
                    }

                    if ($roll->product) {
                        $this->processProductStockMovement($roll->product, $whId, $targetWhId, $mode, $qty, $refNo, "Fabric Roll #{$roll->roll_no} - Shade: {$roll->shade}");
                    }

                    BarcodeScanLog::create([
                        'scan_session_id' => $sessionId,
                        'barcode' => $barcode ?: $roll->barcode,
                        'scanned_entity_type' => 'fabric_roll',
                        'scanned_entity_id' => $roll->id,
                        'mode' => $mode,
                        'warehouse_id' => $whId,
                        'quantity' => $qty,
                        'user_id' => auth()->id(),
                        'reference_no' => $refNo,
                        'is_posted' => true,
                    ]);
                    $processedCount++;
                } elseif ($itemData['entity_type'] === 'box') {
                    $box = Box::with('items.product')->findOrFail($itemData['entity_id']);

                    // Process all items contained in the box!
                    foreach ($box->items as $boxItem) {
                        if ($boxItem->product) {
                            $itemQty = (float) $boxItem->quantity;
                            $this->processProductStockMovement($boxItem->product, $whId, $targetWhId, $mode, $itemQty, $refNo, "Box #{$box->box_code} ({$box->box_name})");
                        }
                    }

                    if ($mode === 'issue' || $mode === 'bom_issue') {
                        $box->status = 'consumed';
                        $box->save();
                    } elseif ($mode === 'transfer' && $targetWhId) {
                        $box->warehouse_id = $targetWhId;
                        $box->save();
                    }

                    BarcodeScanLog::create([
                        'scan_session_id' => $sessionId,
                        'barcode' => $barcode ?: $box->barcode,
                        'scanned_entity_type' => 'box',
                        'scanned_entity_id' => $box->id,
                        'mode' => $mode,
                        'warehouse_id' => $whId,
                        'quantity' => $box->total_quantity,
                        'user_id' => auth()->id(),
                        'reference_no' => $refNo,
                        'is_posted' => true,
                    ]);
                    $processedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully posted {$processedCount} scan entries under Transaction Reference #{$refNo}.",
                'reference_no' => $refNo,
            ]);
        });
    }

    private function processProductStockMovement(Product $product, int $whId, ?int $targetWhId, string $mode, float $qty, string $refNo, ?string $notes)
    {
        $inv = Inventory::firstOrCreate(
            ['product_id' => $product->id, 'warehouse_id' => $whId],
            ['quantity' => 0, 'alert_quantity' => $product->reorder_level]
        );

        if ($mode === 'receive' || $mode === 'return') {
            $inv->quantity += $qty;
            $inv->save();

            InventoryTransaction::create([
                'product_id' => $product->id,
                'warehouse_id' => $whId,
                'transaction_type' => ($mode === 'receive') ? 'purchase' : 'return',
                'quantity' => $qty,
                'unit_cost' => $product->cost_price,
                'reference_no' => $refNo,
                'notes' => $notes ?: 'Barcode Scan Receiving',
                'user_id' => auth()->id(),
            ]);
        } elseif ($mode === 'issue' || $mode === 'bom_issue') {
            $inv->quantity -= $qty;
            $inv->save();

            InventoryTransaction::create([
                'product_id' => $product->id,
                'warehouse_id' => $whId,
                'transaction_type' => 'material_issue',
                'quantity' => -$qty,
                'unit_cost' => $product->cost_price,
                'reference_no' => $refNo,
                'notes' => $notes ?: 'Barcode Scan Material Issue',
                'user_id' => auth()->id(),
            ]);
        } elseif ($mode === 'transfer') {
            if (!$targetWhId) {
                throw new \Exception("Destination warehouse required for stock transfer.");
            }
            if ($inv->quantity < $qty) {
                throw new \Exception("Insufficient stock for [{$product->name}] in source warehouse.");
            }
            // Deduct source
            $inv->quantity -= $qty;
            $inv->save();

            InventoryTransaction::create([
                'product_id' => $product->id,
                'warehouse_id' => $whId,
                'transaction_type' => 'transfer_out',
                'quantity' => -$qty,
                'unit_cost' => $product->cost_price,
                'reference_no' => $refNo,
                'notes' => "Transfer Out to Warehouse #{$targetWhId}",
                'user_id' => auth()->id(),
            ]);

            // Add destination
            $targetInv = Inventory::firstOrCreate(
                ['product_id' => $product->id, 'warehouse_id' => $targetWhId],
                ['quantity' => 0, 'alert_quantity' => $product->reorder_level]
            );
            $targetInv->quantity += $qty;
            $targetInv->save();

            InventoryTransaction::create([
                'product_id' => $product->id,
                'warehouse_id' => $targetWhId,
                'transaction_type' => 'transfer_in',
                'quantity' => $qty,
                'unit_cost' => $product->cost_price,
                'reference_no' => $refNo,
                'notes' => "Transfer In from Warehouse #{$whId}",
                'user_id' => auth()->id(),
            ]);
        }
    }
}
