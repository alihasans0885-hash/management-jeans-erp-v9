<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        $selectedWarehouseId = $request->warehouse;

        $query = Product::with(['category', 'brand', 'inventories.warehouse'])
            ->select('products.*')
            ->selectSub(function ($q) use ($selectedWarehouseId) {
                $sub = $q->from('inventories')->whereColumn('inventories.product_id', 'products.id');
                if ($selectedWarehouseId) {
                    $sub->where('warehouse_id', $selectedWarehouseId);
                }
                $sub->selectRaw('COALESCE(SUM(quantity), 0)');
            }, 'total_stock');

        if ($request->filter === 'low_stock') {
            $query->whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(15)->withQueryString();
        $warehouseValuations = $this->inventoryService->getWarehouseValuation();

        return view('inventory.index', compact('products', 'warehouses', 'warehouseValuations', 'selectedWarehouseId'));
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|numeric',
            'type' => 'required|in:adjustment_add,adjustment_sub',
            'notes' => 'required|string',
        ]);

        $qty = abs((float) $validated['quantity']);
        if ($validated['type'] === 'adjustment_sub') {
            $qty = -$qty;
        }

        $this->inventoryService->adjustStock(
            $validated['product_id'],
            $validated['warehouse_id'],
            $qty,
            'adjustment',
            'ADJ-' . date('Ymd') . '-' . rand(1000, 9999),
            $validated['notes']
        );

        return back()->with('success', 'Stock adjustment recorded successfully.');
    }
}
