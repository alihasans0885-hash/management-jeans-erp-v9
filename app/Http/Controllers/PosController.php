<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected AccountingService $accountingService
    ) {}

    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $defaultWarehouse = Warehouse::where('is_default', true)->first() ?? $warehouses->first();
        $customers = Customer::where('status', 'active')->orderBy('name')->get();

        $products = Product::with(['category', 'inventories'])
            ->where('is_active', true)
            ->get()
            ->map(function ($p) use ($defaultWarehouse) {
                $whStock = $p->inventories->where('warehouse_id', $defaultWarehouse?->id)->sum('quantity');
                $p->available_stock = (float) $whStock;
                return $p;
            });

        return view('pos.index', compact('categories', 'warehouses', 'defaultWarehouse', 'customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $warehouse = Warehouse::findOrFail($validated['warehouse_id']);
            $customer = Customer::findOrFail($validated['customer_id']);

            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_cost' => $product->cost_price,
                    'unit_price' => $price,
                    'total' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $taxPercent = (float) ($validated['tax_percent'] ?? 5);
            $taxAmount = round(($subtotal - $discount) * ($taxPercent / 100), 2);
            $totalAmount = ($subtotal - $discount) + $taxAmount;

            $paidAmount = (float) $validated['paid_amount'];
            $dueAmount = max(0, $totalAmount - $paidAmount);
            $paymentStatus = ($dueAmount == 0) ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

            $invoiceNo = 'POS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $sale = Sale::create([
                'organization_id' => $warehouse->organization_id,
                'branch_id' => $warehouse->branch_id,
                'warehouse_id' => $warehouse->id,
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'invoice_no' => $invoiceNo,
                'date' => now()->toDateString(),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $taxAmount,
                'shipping_amount' => 0,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'delivery_status' => 'delivered',
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? 'POS Cashier Transaction',
            ]);

            foreach ($itemsData as $itemData) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $itemData['product']->id,
                    'quantity' => $itemData['quantity'],
                    'unit_cost' => $itemData['unit_cost'],
                    'unit_price' => $itemData['unit_price'],
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'total' => $itemData['total'],
                ]);

                // Deduct stock from warehouse
                $this->inventoryService->adjustStock(
                    $itemData['product']->id,
                    $warehouse->id,
                    -$itemData['quantity'],
                    'sale',
                    $invoiceNo,
                    "POS invoice sale #{$invoiceNo}",
                    $itemData['unit_cost']
                );
            }

            // Record accounting entries
            $this->accountingService->recordSaleAccounting($sale);

            // Update customer balance if there is a due
            if ($dueAmount > 0) {
                $customer->current_balance += $dueAmount;
                $customer->save();
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sale processed successfully!',
                    'sale' => $sale->load(['customer', 'items.product', 'warehouse']),
                ]);
            }

            return redirect()->route('sales.show', $sale->id)
                ->with('success', "Sale #{$sale->invoice_no} completed successfully!");
        });
    }
}
