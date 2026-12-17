<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $like = "%{$q}%";
        $results = [];

        foreach (Product::where('name', 'like', $like)->orWhere('sku', 'like', $like)->orWhere('barcode', 'like', $like)->limit(4)->get() as $p) {
            $results[] = [
                'type' => 'Product',
                'title' => $p->name,
                'meta' => "SKU: {$p->sku}" . ($p->barcode ? " • {$p->barcode}" : ''),
                'url' => route('products.index', ['search' => $p->sku]),
            ];
        }

        foreach (Purchase::with('supplier')->where('purchase_no', 'like', $like)->orWhere('invoice_no', 'like', $like)->limit(3)->get() as $po) {
            $results[] = [
                'type' => 'Purchase',
                'title' => $po->purchase_no,
                'meta' => ($po->supplier?->name ?? 'Supplier') . ' • ' . ucfirst($po->status),
                'url' => route('purchases.show', $po),
            ];
        }

        foreach (Sale::with('customer')->where('invoice_no', 'like', $like)->limit(3)->get() as $sale) {
            $results[] = [
                'type' => 'Sale',
                'title' => $sale->invoice_no,
                'meta' => ($sale->customer?->name ?? 'Walk-in') . ' • ' . ucfirst($sale->payment_status),
                'url' => route('sales.show', $sale),
            ];
        }

        foreach (ProductionOrder::with('product')->where('order_no', 'like', $like)->limit(3)->get() as $order) {
            $results[] = [
                'type' => 'Production',
                'title' => $order->order_no,
                'meta' => ($order->product?->name ?? 'Batch') . ' • ' . ucfirst($order->status),
                'url' => route('production.show', $order),
            ];
        }

        foreach (Supplier::where('name', 'like', $like)->orWhere('company_name', 'like', $like)->limit(2)->get() as $s) {
            $results[] = [
                'type' => 'Supplier',
                'title' => $s->name,
                'meta' => $s->company_name ?: $s->phone,
                'url' => route('suppliers.show', $s),
            ];
        }

        foreach (Customer::where('name', 'like', $like)->orWhere('phone', 'like', $like)->limit(2)->get() as $c) {
            $results[] = [
                'type' => 'Buyer',
                'title' => $c->name,
                'meta' => $c->phone ?: $c->email,
                'url' => route('customers.show', $c),
            ];
        }

        return response()->json(['results' => array_slice($results, 0, 12)]);
    }
}
