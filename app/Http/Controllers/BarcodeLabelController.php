<?php

namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\FabricRoll;
use App\Models\Organization;
use App\Models\Product;
use App\Services\BarcodeService;
use Illuminate\Http\Request;

class BarcodeLabelController extends Controller
{
    public function __construct(
        protected BarcodeService $barcodeService
    ) {}

    public function index(Request $request)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $fabricRolls = FabricRoll::latest()->limit(50)->get();
        $boxes = Box::latest()->limit(50)->get();

        return view('barcodes.labels', compact('products', 'fabricRolls', 'boxes'));
    }

    public function print(Request $request)
    {
        $validated = $request->validate([
            'target_type' => 'required|in:product,fabric_roll,box',
            'target_id' => 'required',
            'size' => 'required|in:50x25,50x30,70x50,100x75,custom',
            'copies' => 'required|integer|min:1|max:200',
        ]);

        $org = Organization::first();
        $type = $validated['target_type'];
        $copies = (int) $validated['copies'];
        $size = $validated['size'];
        $format = $request->input('format', 'both');
        if (! in_array($format, ['both', 'qr', 'barcode'], true)) {
            $format = 'both';
        }

        $labelData = [];

        if ($type === 'product') {
            $p = Product::with('category')->findOrFail($validated['target_id']);
            $barcode = $p->barcode ?: $p->sku;
            $labelData = [
                'title' => $p->name,
                'code' => $p->sku,
                'barcode' => $barcode,
                'barcode_svg' => $this->barcodeService->generateCode128Svg($barcode, 45, 2),
                'color' => $p->color,
                'size' => $p->size,
                'material' => $p->material,
                'gsm' => $p->gsm,
                'lot' => $p->lot_number ?: 'N/A',
                'batch' => $p->batch_number ?: 'N/A',
                'unit' => $p->unit,
                'type_label' => 'JEANS ACCESSORY / ITEM',
            ];
        } elseif ($type === 'fabric_roll') {
            $roll = FabricRoll::with('product')->findOrFail($validated['target_id']);
            $labelData = [
                'title' => $roll->fabric_name ?: $roll->product?->name,
                'code' => $roll->roll_no,
                'barcode' => $roll->barcode,
                'barcode_svg' => $this->barcodeService->generateCode128Svg($roll->barcode, 45, 2),
                'color' => $roll->color,
                'size' => "Width: {$roll->width}",
                'material' => $roll->fabric_type,
                'gsm' => $roll->gsm,
                'lot' => "Lot: {$roll->lot_number} | Shade: {$roll->shade}",
                'batch' => $roll->batch_number,
                'unit' => "{$roll->remaining_length} Yds",
                'type_label' => 'FABRIC ROLL BARCODE',
            ];
        } elseif ($type === 'box') {
            $box = Box::with('items.product')->findOrFail($validated['target_id']);
            $labelData = [
                'title' => $box->box_name,
                'code' => $box->box_code,
                'barcode' => $box->barcode,
                'barcode_svg' => $this->barcodeService->generateCode128Svg($box->barcode, 45, 2),
                'color' => 'Sealed Pack',
                'size' => "Items: {$box->total_items}",
                'material' => ucwords(str_replace('_', ' ', $box->box_type)),
                'gsm' => "Total Qty: {$box->total_quantity} pcs",
                'lot' => "Ref: {$box->purchase_reference}",
                'batch' => $box->batch_number,
                'unit' => 'Carton/Box',
                'type_label' => 'BOX / CARTON MASTER LABEL',
            ];
        }

        return view('barcodes.print_preview', compact('org', 'labelData', 'copies', 'size', 'format'));
    }

    public function thermalSlip(Request $request, string $type, $id)
    {
        $org = Organization::first();
        $paperWidth = $request->input('width', '80mm'); // 58mm or 80mm

        $slip = [
            'type_title' => strtoupper($type) . ' SLIP',
            'slip_no' => 'SLIP-' . strtoupper($type) . '-' . $id,
            'date' => now()->format('d/m/Y H:i'),
            'user' => auth()->user()->name ?? 'System',
            'warehouse' => 'Central RM Store',
            'recipient' => 'Factory Floor',
            'items' => [],
            'total_qty' => 0,
            'barcode' => strtoupper($type) . '-' . str_pad($id, 6, '0', STR_PAD_LEFT),
        ];

        if ($type === 'requisition') {
            $req = \App\Models\StoreRequisition::with('items.product', 'warehouse')->find($id);
            if ($req) {
                $slip['type_title'] = 'MATERIAL ISSUE SLIP';
                $slip['slip_no'] = $req->requisition_no;
                $slip['date'] = $req->request_date ? \Carbon\Carbon::parse($req->request_date)->format('d/m/Y') : now()->format('d/m/Y');
                $slip['warehouse'] = $req->warehouse?->name ?? 'Central Store';
                $slip['recipient'] = $req->department;
                $slip['barcode'] = $req->requisition_no;
                $slip['items'] = $req->items->map(fn($i) => [
                    'name' => $i->product?->name,
                    'sku' => $i->product?->sku,
                    'qty' => (float)$i->quantity_requested,
                    'unit' => $i->unit,
                ]);
                $slip['total_qty'] = $slip['items']->sum('qty');
            }
        } elseif ($type === 'purchase' || $type === 'grn') {
            $po = \App\Models\Purchase::with('items.product', 'supplier', 'warehouse')->find($id);
            if ($po) {
                $slip['type_title'] = 'GOODS RECEIVING NOTE (GRN)';
                $slip['slip_no'] = $po->purchase_no;
                $slip['date'] = $po->date ? \Carbon\Carbon::parse($po->date)->format('d/m/Y') : now()->format('d/m/Y');
                $slip['warehouse'] = $po->warehouse?->name ?? 'Store';
                $slip['recipient'] = $po->supplier?->name ?? 'Vendor';
                $slip['barcode'] = $po->purchase_no;
                $slip['items'] = $po->items->map(fn($i) => [
                    'name' => $i->product?->name,
                    'sku' => $i->product?->sku,
                    'qty' => (float)$i->quantity,
                    'unit' => $i->product?->unit ?? 'Pcs',
                ]);
                $slip['total_qty'] = $slip['items']->sum('qty');
            }
        } elseif ($type === 'challan') {
            $ch = \App\Models\DeliveryChallan::with('items.product', 'customer')->find($id);
            if ($ch) {
                $slip['type_title'] = 'DELIVERY CHALLAN SLIP';
                $slip['slip_no'] = $ch->challan_no;
                $slip['date'] = $ch->delivery_date ? \Carbon\Carbon::parse($ch->delivery_date)->format('d/m/Y') : now()->format('d/m/Y');
                $slip['recipient'] = $ch->customer?->name ?? 'Client';
                $slip['barcode'] = $ch->challan_no;
                $slip['items'] = $ch->items->map(fn($i) => [
                    'name' => $i->product?->name,
                    'sku' => $i->product?->sku,
                    'qty' => (float)$i->quantity,
                    'unit' => $i->product?->unit ?? 'Pcs',
                ]);
                $slip['total_qty'] = $slip['items']->sum('qty');
            }
        }

        $slip['barcode_svg'] = $this->barcodeService->generateCode128Svg($slip['barcode'], 35, 2);

        return view('barcodes.thermal_slip', compact('org', 'slip', 'paperWidth'));
    }
}
