<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ReturnOrder;
use App\Models\ReturnOrderItem;
use App\Models\Sale;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index()
    {
        $returns = ReturnOrder::with(['customer', 'sale', 'items.product'])->latest()->paginate(15);
        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $customers = Customer::all();
        $sales = Sale::latest()->limit(30)->get();
        $products = Product::all();
        $warehouses = Warehouse::all();
        return view('returns.create', compact('customers', 'sales', 'products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'reason' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            $totalRefund = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $lineTotal = $qty * $price;
                $totalRefund += $lineTotal;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total' => $lineTotal,
                ];
            }

            $returnNo = 'RET-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $returnOrder = ReturnOrder::create([
                'customer_id' => $validated['customer_id'],
                'sale_id' => $validated['sale_id'] ?? null,
                'return_no' => $returnNo,
                'date' => $validated['date'],
                'total_refund_amount' => $totalRefund,
                'payment_status' => 'refunded',
                'status' => 'completed',
                'reason' => $validated['reason'],
                'created_by' => auth()->id(),
            ]);

            foreach ($itemsData as $data) {
                ReturnOrderItem::create(array_merge($data, [
                    'return_id' => $returnOrder->id,
                    'restock_inventory' => true,
                ]));

                // Restock inventory in warehouse
                $this->inventoryService->adjustStock(
                    $data['product_id'],
                    $validated['warehouse_id'],
                    $data['quantity'],
                    'return',
                    $returnNo,
                    "Sales return restock #{$returnNo}"
                );
            }

            return redirect()->route('returns.index')
                ->with('success', "Sales return #{$returnOrder->return_no} processed and inventory restocked.");
        });
    }

    public function show(ReturnOrder $return)
    {
        $return->load(['customer', 'sale', 'items.product']);
        return view('returns.show', compact('return'));
    }
}
