<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with(['customer', 'creator'])->latest()->paginate(15);
        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $products = Product::where('is_active', true)->get();
        return view('quotations.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'date' => 'required|date',
            'expiry_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $total = ($subtotal - $discount) + $tax;

            $quotation = Quotation::create([
                'customer_id' => $validated['customer_id'],
                'quotation_no' => 'QT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'date' => $validated['date'],
                'expiry_date' => $validated['expiry_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => $validated['notes'],
                'created_by' => auth()->id(),
            ]);

            foreach ($itemsData as $data) {
                QuotationItem::create(array_merge($data, ['quotation_id' => $quotation->id]));
            }

            return redirect()->route('quotations.show', $quotation->id)
                ->with('success', "Quotation #{$quotation->quotation_no} created successfully.");
        });
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['customer', 'creator', 'items.product']);
        return view('quotations.show', compact('quotation'));
    }

    public function convertToSale(Quotation $quotation, InventoryService $inventoryService, AccountingService $accountingService)
    {
        if ($quotation->status === 'converted') {
            return back()->with('info', 'This quotation has already been converted to a sales order.');
        }

        $defaultWarehouse = Warehouse::where('is_default', true)->first() ?? Warehouse::first();

        DB::transaction(function () use ($quotation, $defaultWarehouse, $inventoryService, $accountingService) {
            $invoiceNo = 'INV-QT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $sale = Sale::create([
                'organization_id' => $defaultWarehouse->organization_id,
                'branch_id' => $defaultWarehouse->branch_id,
                'warehouse_id' => $defaultWarehouse->id,
                'customer_id' => $quotation->customer_id,
                'user_id' => auth()->id(),
                'invoice_no' => $invoiceNo,
                'date' => now()->toDateString(),
                'subtotal' => $quotation->subtotal,
                'discount_amount' => $quotation->discount_amount,
                'tax_amount' => $quotation->tax_amount,
                'shipping_amount' => 0,
                'total_amount' => $quotation->total_amount,
                'paid_amount' => 0,
                'due_amount' => $quotation->total_amount,
                'payment_status' => 'unpaid',
                'delivery_status' => 'processing',
                'payment_method' => 'invoice',
                'notes' => "Converted from quotation #{$quotation->quotation_no}",
                'quotation_id' => $quotation->id,
            ]);

            foreach ($quotation->items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->product->cost_price ?? 0,
                    'unit_price' => $item->unit_price,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'total' => $item->total,
                ]);

                $inventoryService->adjustStock(
                    $item->product_id,
                    $defaultWarehouse->id,
                    -$item->quantity,
                    'sale',
                    $invoiceNo,
                    "Converted from quotation #{$quotation->quotation_no}"
                );
            }

            $accountingService->recordSaleAccounting($sale);

            $quotation->status = 'converted';
            $quotation->save();
        });

        return redirect()->route('sales.index')
            ->with('success', "Quotation successfully converted to Sales Invoice.");
    }
}
