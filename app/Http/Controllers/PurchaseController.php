<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\SupplierQuotation;
use App\Models\SupplierQuotationItem;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected AccountingService $accountingService
    ) {}

    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'warehouse', 'user'])->latest('date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('purchase_no', 'like', "%{$search}%")
                  ->orWhere('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $purchases = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_purchases' => Purchase::sum('total_amount'),
            'total_paid' => Purchase::sum('paid_amount'),
            'total_due' => Purchase::sum('due_amount'),
            'pending_count' => Purchase::where('status', 'pending')->count(),
        ];

        return view('purchases.index', compact('purchases', 'metrics'));
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'branch', 'user', 'items.product']);
        return view('purchases.show', compact('purchase'));
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $preselectedProductId = $request->query('product_id');

        return view('purchases.create', compact('suppliers', 'warehouses', 'products', 'preselectedProductId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'invoice_no' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'status' => 'required|in:received,pending,ordered',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $warehouse = Warehouse::findOrFail($validated['warehouse_id']);
            $supplier = Supplier::findOrFail($validated['supplier_id']);

            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (float) $item['quantity'];
                $cost = (float) $item['unit_cost'];
                $lineTotal = $qty * $cost;
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_cost' => $cost,
                    'total' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $total = ($subtotal - $discount) + $tax;
            $paid = (float) $validated['paid_amount'];
            $due = max(0, $total - $paid);
            $paymentStatus = ($due == 0) ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

            $purchaseNo = 'PO-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $purchase = Purchase::create([
                'organization_id' => $warehouse->organization_id,
                'branch_id' => $warehouse->branch_id,
                'warehouse_id' => $warehouse->id,
                'supplier_id' => $supplier->id,
                'user_id' => auth()->id(),
                'purchase_no' => $purchaseNo,
                'invoice_no' => $validated['invoice_no'] ?? null,
                'date' => $validated['date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'status' => $validated['status'],
                'payment_status' => $paymentStatus,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $itemData['product']->id,
                    'quantity' => $itemData['quantity'],
                    'unit_cost' => $itemData['unit_cost'],
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'total' => $itemData['total'],
                    'received_quantity' => ($validated['status'] === 'received') ? $itemData['quantity'] : 0,
                ]);

                // If goods are received, add directly to inventory
                if ($validated['status'] === 'received') {
                    $this->inventoryService->adjustStock(
                        $itemData['product']->id,
                        $warehouse->id,
                        $itemData['quantity'],
                        'purchase',
                        $purchaseNo,
                        "Inbound purchase order #{$purchaseNo}",
                        $itemData['unit_cost']
                    );
                }
            }

            $this->accountingService->recordPurchaseAccounting($purchase);

            if ($due > 0) {
                $supplier->current_balance += $due;
                $supplier->save();
            }

            return redirect()->route('purchases.show', $purchase->id)
                ->with('success', "Purchase Order #{$purchase->purchase_no} recorded successfully.");
        });
    }

    public function receiveStock(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return back()->with('info', 'This purchase order has already been received.');
        }

        DB::transaction(function () use ($purchase) {
            foreach ($purchase->items as $item) {
                $this->inventoryService->adjustStock(
                    $item->product_id,
                    $purchase->warehouse_id,
                    $item->quantity,
                    'purchase',
                    $purchase->purchase_no,
                    "Stock inbound received from PO #{$purchase->purchase_no}",
                    $item->unit_cost
                );
                $item->received_quantity = $item->quantity;
                $item->save();
            }

            $purchase->status = 'received';
            $purchase->save();
        });

        return back()->with('success', "Inventory received and warehouse stock updated for PO #{$purchase->purchase_no}.");
    }

    public function returnPurchase(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'reason' => 'required|string',
        ]);

        return DB::transaction(function () use ($validated, $purchase) {
            $totalRefund = 0;
            $supplier = $purchase->supplier;

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (float) $item['quantity'];
                $unitCost = $product->cost_price;
                $lineTotal = $qty * $unitCost;
                $totalRefund += $lineTotal;

                // Deduct stock from warehouse
                $this->inventoryService->adjustStock(
                    $product->id,
                    $purchase->warehouse_id,
                    -$qty,
                    'purchase_return',
                    $purchase->purchase_no,
                    "Vendor return for PO #{$purchase->purchase_no}: {$validated['reason']}",
                    $unitCost
                );
            }

            // Adjust supplier payable balance
            if ($supplier) {
                $supplier->current_balance = max(0, $supplier->current_balance - $totalRefund);
                $supplier->save();
            }

            return back()->with('success', "Vendor return processed: stock deducted and supplier balance adjusted by $" . number_format($totalRefund, 2));
        });
    }

    public function quotations(Request $request)
    {
        $query = SupplierQuotation::with(['supplier', 'items.product', 'creator'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $quotations = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('purchases.quotations', compact('quotations', 'suppliers', 'products'));
    }

    public function storeQuotation(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'quote_date' => 'required|date',
            'valid_until' => 'nullable|date',
            'currency' => 'nullable|string|max:10',
            'terms_and_conditions' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.specifications' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $count = SupplierQuotation::count() + 1;
            $rfqNo = 'RFQ-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $quotation = SupplierQuotation::create([
                'rfq_number' => $rfqNo,
                'supplier_id' => $validated['supplier_id'],
                'quote_date' => $validated['quote_date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'total_amount' => $totalAmount,
                'currency' => $validated['currency'] ?? 'BDT',
                'status' => 'pending',
                'terms_and_conditions' => $validated['terms_and_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                SupplierQuotationItem::create([
                    'supplier_quotation_id' => $quotation->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                    'specifications' => $item['specifications'] ?? null,
                ]);
            }

            return redirect()->route('purchases.quotations')->with('success', "Supplier RFQ #{$rfqNo} recorded successfully!");
        });
    }

    public function convertQuotationToPo($id)
    {
        $quotation = SupplierQuotation::with('items.product')->findOrFail($id);

        if ($quotation->status === 'converted_to_po') {
            return back()->with('error', 'This quotation has already been converted to a purchase order.');
        }

        return DB::transaction(function () use ($quotation) {
            $count = Purchase::count() + 1;
            $purchaseNo = 'PO-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            $primaryWarehouse = Warehouse::where('is_active', true)->first() ?? Warehouse::first();

            $purchase = Purchase::create([
                'purchase_no' => $purchaseNo,
                'supplier_id' => $quotation->supplier_id,
                'warehouse_id' => $primaryWarehouse?->id ?? 1,
                'user_id' => auth()->id(),
                'date' => now()->toDateString(),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'total_amount' => $quotation->total_amount,
                'paid_amount' => 0,
                'due_amount' => $quotation->total_amount,
                'notes' => "Auto-converted from Supplier Quotation / RFQ {$quotation->rfq_number}",
            ]);

            foreach ($quotation->items as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->unit_price,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'total' => $item->total_price,
                    'received_quantity' => 0,
                ]);
            }

            $quotation->update([
                'status' => 'converted_to_po',
                'converted_purchase_id' => $purchase->id,
            ]);

            return redirect()->route('purchases.show', $purchase->id)->with('success', "Quotation successfully converted to Purchase Order #{$purchaseNo}!");
        });
    }

    public function addPayment(Request $request, \App\Models\Purchase $purchase, \App\Services\PaymentService $payments)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,cheque,mobile_banking',
            'payment_date' => 'required|date',
            'transaction_reference' => 'nullable|string|max:100',
        ]);
        $payments->record($purchase, $data);

        return back()->with('success', 'Payment saved.');
    }
}
