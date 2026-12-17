<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockTransferController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index()
    {
        $transfers = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'initiator', 'items.product'])
            ->latest()
            ->paginate(15);

        return view('transfers.index', compact('transfers'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        return view('transfers.create', compact('warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,id|different:to_warehouse_id',
            'to_warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
        ]);

        $this->inventoryService->transferStock(
            $validated['from_warehouse_id'],
            $validated['to_warehouse_id'],
            [[
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'],
            ]],
            $validated['notes']
        );

        return redirect()->route('transfers.index')
            ->with('success', 'Inter-warehouse stock transfer dispatched and recorded.');
    }

    public function show(StockTransfer $transfer)
    {
        return redirect()->route('transfers.index');
    }
}
