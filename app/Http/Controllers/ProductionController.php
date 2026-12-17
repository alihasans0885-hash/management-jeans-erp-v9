<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Warehouse;
use App\Services\ProductionService;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function __construct(
        protected ProductionService $productionService
    ) {}

    public function index(Request $request)
    {
        $query = ProductionOrder::with(['product', 'bom', 'warehouse', 'rmWarehouse', 'assignedEngineer'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhereHas('product', fn($pq) => $pq->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_orders' => ProductionOrder::count(),
            'active_in_production' => ProductionOrder::whereIn('status', ['material_issued', 'in_production'])->count(),
            'completed_orders' => ProductionOrder::where('status', 'completed')->count(),
            'total_produced_units' => ProductionOrder::sum('produced_quantity'),
        ];

        return view('production.index', compact('orders', 'metrics'));
    }

    public function create()
    {
        $boms = Bom::with(['product', 'items.product'])->where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $engineers = \App\Models\User::all();

        return view('production.create', compact('boms', 'warehouses', 'engineers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bom_id' => 'required|exists:boms,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'rm_warehouse_id' => 'required|exists:warehouses,id',
            'target_quantity' => 'required|numeric|min:1',
            'planned_start_date' => 'required|date',
            'due_date' => 'nullable|date',
            'assigned_engineer_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $order = $this->productionService->createProductionOrder($validated);

        return redirect()->route('production.show', $order->id)
            ->with('success', "Production Work Order #{$order->order_no} initialized with BOM specifications.");
    }

    public function show(ProductionOrder $production)
    {
        $production->load([
            'product',
            'bom.items.product',
            'warehouse',
            'rmWarehouse',
            'assignedEngineer',
            'materialIssues.product',
            'inspections.inspector'
        ]);

        $warehouses = Warehouse::where('is_active', true)->get();

        return view('production.show', compact('production', 'warehouses'));
    }

    public function issueMaterials(Request $request, ProductionOrder $production)
    {
        $validated = $request->validate([
            'rm_warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $this->productionService->issueMaterials($production, $validated['rm_warehouse_id']);

        return back()->with('success', "Raw materials requisition issued from store to production floor. Work Order #{$production->order_no} is now In Production.");
    }

    public function complete(Request $request, ProductionOrder $production)
    {
        $validated = $request->validate([
            'produced_quantity' => 'required|numeric|min:0.01',
            'scrap_quantity' => 'nullable|numeric|min:0',
            'actual_labor_cost' => 'nullable|numeric|min:0',
            'actual_overhead_cost' => 'nullable|numeric|min:0',
        ]);

        $this->productionService->completeProduction(
            $production,
            (float) $validated['produced_quantity'],
            (float) ($validated['scrap_quantity'] ?? 0),
            isset($validated['actual_labor_cost']) ? (float) $validated['actual_labor_cost'] : null,
            isset($validated['actual_overhead_cost']) ? (float) $validated['actual_overhead_cost'] : null
        );

        return back()->with('success', "Batch completed! {$validated['produced_quantity']} finished goods stocked into {$production->warehouse->name}.");
    }

    public function recordInspection(Request $request, ProductionOrder $production)
    {
        $validated = $request->validate([
            'inspected_quantity' => 'required|numeric|min:1',
            'passed_quantity' => 'required|numeric|min:0',
            'rejected_quantity' => 'nullable|numeric|min:0',
            'status' => 'required|in:passed,failed,conditional',
            'remarks' => 'nullable|string',
        ]);

        $this->productionService->recordInspection($production, $validated);

        return back()->with('success', 'Quality inspection record saved.');
    }

    public function correct(Request $request, ProductionOrder $production)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        abort_if($production->status === 'completed', 422, 'A completed order cannot be changed.');
        $production->forceFill($request->validate([
            'target_quantity' => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
        ]))->save();

        return back()->with('success', 'Order corrected.');
    }

    public function destroy(Request $request, ProductionOrder $production)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        abort_if($production->status !== 'planned', 422, 'Only a planned order can be deleted, because stock has not moved yet.');
        $production->delete();

        return redirect()->route('production.index')->with('success', 'Order deleted.');
    }
}
