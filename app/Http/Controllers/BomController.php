<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    public function index()
    {
        $boms = Bom::with(['product', 'items.product'])->latest()->paginate(15);
        $finishedGoods = Product::where('product_type', 'finished_good')->get();

        return view('boms.index', compact('boms', 'finishedGoods'));
    }

    public function create()
    {
        $finishedGoods = Product::where('product_type', 'finished_good')->get();
        if ($finishedGoods->isEmpty()) {
            $finishedGoods = Product::all();
        }
        $rawMaterials = Product::whereIn('product_type', ['raw_material', 'packaging'])->get();
        if ($rawMaterials->isEmpty()) {
            $rawMaterials = Product::all();
        }

        return view('boms.create', compact('finishedGoods', 'rawMaterials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'version' => 'required|string|max:20',
            'batch_size' => 'required|numeric|min:1',
            'labor_cost' => 'nullable|numeric|min:0',
            'overhead_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit' => 'required|string',
            'items.*.wastage_percent' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            $bomNo = 'BOM-EANS-' . strtoupper(substr(uniqid(), -4));

            $bom = Bom::create([
                'product_id' => $validated['product_id'],
                'bom_no' => $bomNo,
                'name' => $validated['name'],
                'version' => $validated['version'],
                'batch_size' => $validated['batch_size'],
                'labor_cost' => $validated['labor_cost'] ?? 0,
                'overhead_cost' => $validated['overhead_cost'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'is_active' => true,
            ]);

            foreach ($validated['items'] as $item) {
                $rawProduct = Product::find($item['product_id']);
                $cost = (float) ($rawProduct?->cost_price ?? 0);
                $qty = (float) $item['quantity'];

                BomItem::create([
                    'bom_id' => $bom->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $qty,
                    'unit' => $item['unit'],
                    'wastage_percent' => $item['wastage_percent'] ?? 0,
                    'unit_cost' => $cost,
                    'total_cost' => $qty * $cost,
                ]);
            }

            return redirect()->route('boms.index')
                ->with('success', "Bill of Materials #{$bom->bom_no} created successfully.");
        });
    }

    public function show(Bom $bom)
    {
        $bom->load(['product', 'items.product', 'productionOrders']);
        return view('boms.show', compact('bom'));
    }

    public function destroy(Bom $bom)
    {
        $bom->delete();
        return redirect()->route('boms.index')->with('success', 'Bill of Materials archived.');
    }
}
