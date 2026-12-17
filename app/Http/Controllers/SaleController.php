<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected AccountingService $accountingService
    ) {}

    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'warehouse', 'user'])->latest('date');

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $sales = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_sales' => Sale::sum('total_amount'),
            'total_paid' => Sale::sum('paid_amount'),
            'total_due' => Sale::sum('due_amount'),
            'invoices_count' => Sale::count(),
        ];

        return view('sales.index', compact('sales', 'metrics'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'warehouse', 'branch', 'user', 'items.product', 'deliveryChallan']);
        return view('sales.show', compact('sale'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();

        return view('sales.create', compact('customers', 'warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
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
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $total = ($subtotal - $discount) + $tax;
            $paid = (float) $validated['paid_amount'];
            $due = max(0, $total - $paid);
            $status = ($due == 0) ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

            $invoiceNo = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $sale = Sale::create([
                'organization_id' => $warehouse->organization_id,
                'branch_id' => $warehouse->branch_id,
                'warehouse_id' => $warehouse->id,
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'invoice_no' => $invoiceNo,
                'date' => $validated['date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'shipping_amount' => 0,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $status,
                'delivery_status' => 'delivered',
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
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

                $this->inventoryService->adjustStock(
                    $itemData['product']->id,
                    $warehouse->id,
                    -$itemData['quantity'],
                    'sale',
                    $invoiceNo,
                    "Commercial sales invoice #{$invoiceNo}",
                    $itemData['unit_cost']
                );
            }

            $this->accountingService->recordSaleAccounting($sale);

            if ($due > 0) {
                $customer->current_balance += $due;
                $customer->save();
            }

            return redirect()->route('sales.show', $sale->id)
                ->with('success', "Invoice #{$sale->invoice_no} generated successfully.");
        });
    }

    public function addPayment(Request $request, \App\Models\Sale $sale, \App\Services\PaymentService $payments)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,cheque,mobile_banking',
            'payment_date' => 'required|date',
            'transaction_reference' => 'nullable|string|max:100',
        ]);
        $payments->record($sale, $data);

        return back()->with('success', 'Payment saved.');
    }
}
