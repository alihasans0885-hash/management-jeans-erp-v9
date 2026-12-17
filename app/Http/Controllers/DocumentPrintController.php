<?php

namespace App\Http\Controllers;

use App\Models\DeliveryChallan;
use App\Models\Organization;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;

class DocumentPrintController extends Controller
{
    public function __invoke(Request $request, string $type, int $id)
    {
        $org = Organization::first();
        $cur = $org?->currency_symbol ?? '৳';

        $doc = match ($type) {
            'sale' => $this->fromSale(Sale::with(['customer', 'warehouse', 'items.product'])->findOrFail($id)),
            'purchase' => $this->fromPurchase(Purchase::with(['supplier', 'warehouse', 'items.product'])->findOrFail($id)),
            'challan' => $this->fromChallan(DeliveryChallan::with(['customer', 'warehouse', 'items.product'])->findOrFail($id)),
            default => abort(404, 'Unsupported document type.'),
        };

        return view('documents.a4', compact('org', 'cur', 'doc', 'type'));
    }

    private function fromSale(Sale $sale): array
    {
        return [
            'title' => 'SALES INVOICE',
            'number' => $sale->invoice_no,
            'date' => (string) $sale->date,
            'status' => strtoupper((string) $sale->payment_status),
            'warehouse' => $sale->warehouse?->name ?? 'Central Store',
            'party_label' => 'Bill To (Buyer / Customer)',
            'party_name' => $sale->customer?->name ?? 'Walk-in Customer',
            'party_meta' => array_filter([
                $sale->customer?->company_name,
                $sale->customer?->address,
                $sale->customer?->phone ? 'Phone: ' . $sale->customer->phone : null,
                $sale->customer?->email ? 'Email: ' . $sale->customer->email : null,
            ]),
            'items' => $sale->items->map(fn ($i) => [
                'name' => $i->product?->name ?? 'Item',
                'sku' => $i->product?->sku ?? '—',
                'qty' => (float) $i->quantity,
                'unit' => $i->product?->unit ?? 'Pcs',
                'price' => (float) $i->unit_price,
                'total' => (float) $i->total,
            ])->all(),
            'subtotal' => (float) $sale->subtotal,
            'discount' => (float) $sale->discount_amount,
            'tax' => (float) $sale->tax_amount,
            'total' => (float) $sale->total_amount,
            'paid' => (float) $sale->paid_amount,
            'due' => (float) $sale->due_amount,
            'notes' => $sale->notes,
            'show_money' => true,
        ];
    }

    private function fromPurchase(Purchase $purchase): array
    {
        return [
            'title' => 'PURCHASE ORDER',
            'number' => $purchase->purchase_no,
            'date' => (string) $purchase->date,
            'status' => strtoupper((string) $purchase->status),
            'warehouse' => $purchase->warehouse?->name ?? 'Central Store',
            'party_label' => 'Vendor / Supplier',
            'party_name' => $purchase->supplier?->name ?? 'Supplier',
            'party_meta' => array_filter([
                $purchase->supplier?->company_name,
                $purchase->supplier?->address,
                $purchase->supplier?->phone ? 'Phone: ' . $purchase->supplier->phone : null,
                $purchase->invoice_no ? 'Vendor Ref: ' . $purchase->invoice_no : null,
            ]),
            'items' => $purchase->items->map(fn ($i) => [
                'name' => $i->product?->name ?? 'Item',
                'sku' => $i->product?->sku ?? '—',
                'qty' => (float) $i->quantity,
                'unit' => $i->product?->unit ?? 'Pcs',
                'price' => (float) $i->unit_cost,
                'total' => (float) $i->total,
            ])->all(),
            'subtotal' => (float) $purchase->subtotal,
            'discount' => (float) $purchase->discount_amount,
            'tax' => (float) $purchase->tax_amount,
            'total' => (float) $purchase->total_amount,
            'paid' => (float) $purchase->paid_amount,
            'due' => (float) $purchase->due_amount,
            'notes' => $purchase->notes,
            'show_money' => true,
        ];
    }

    private function fromChallan(DeliveryChallan $challan): array
    {
        return [
            'title' => 'DELIVERY CHALLAN',
            'number' => $challan->challan_no,
            'date' => (string) ($challan->date ?? $challan->delivery_date ?? now()->toDateString()),
            'status' => strtoupper((string) ($challan->status ?? 'DISPATCHED')),
            'warehouse' => $challan->warehouse?->name ?? 'Dispatch Store',
            'party_label' => 'Deliver To',
            'party_name' => $challan->customer?->name ?? 'Buyer',
            'party_meta' => array_filter([
                $challan->delivery_address ? 'Address: ' . $challan->delivery_address : null,
                $challan->customer?->phone ? 'Phone: ' . $challan->customer->phone : null,
                $challan->carrier_name ? 'Carrier: ' . $challan->carrier_name : null,
                $challan->tracking_no ? 'Tracking: ' . $challan->tracking_no : null,
            ]),
            'items' => $challan->items->map(fn ($i) => [
                'name' => $i->product?->name ?? 'Item',
                'sku' => $i->product?->sku ?? '—',
                'qty' => (float) $i->quantity,
                'unit' => $i->product?->unit ?? 'Pcs',
                'price' => 0,
                'total' => 0,
            ])->all(),
            'subtotal' => 0,
            'discount' => 0,
            'tax' => 0,
            'total' => 0,
            'paid' => 0,
            'due' => 0,
            'notes' => $challan->notes ?? null,
            'show_money' => false,
        ];
    }
}
