<?php

namespace App\Http\Controllers;

use App\Models\WashOrder;
use App\Models\WashRecipe;
use App\Models\WashProcess;
use App\Models\WashRecipeStep;
use App\Models\WashDyeConsumption;
use App\Models\WashDyeQc;
use App\Models\ProductionOrder;
use App\Models\Product;
use App\Models\Machine;
use App\Models\Warehouse;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WashingController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    // Washing Dashboard & Analytics
    public function dashboard(Request $request)
    {
        $metrics = [
            'total_orders' => WashOrder::count(),
            'today_orders' => WashOrder::whereDate('planned_date', today())->count(),
            'in_progress' => WashOrder::where('status', 'in_progress')->count(),
            'completed' => WashOrder::where('status', 'completed')->count(),
            'qc_pending' => WashOrder::where('status', 'qc_pending')->count(),
            'rewash_count' => WashOrder::where('status', 'rewash')->count(),
            'total_garments' => (float) WashOrder::sum('garment_quantity'),
            'total_wash_cost' => (float) WashOrder::sum('total_chemical_cost'),
        ];

        $recentOrders = WashOrder::with(['recipe.process', 'machine', 'operator', 'qc'])->latest()->take(10)->get();
        $processes = WashProcess::where('is_active', true)->withCount('recipes')->get();
        $machines = Machine::where('department', 'washing')->get();

        return view('washing.dashboard', compact('metrics', 'recentOrders', 'processes', 'machines'));
    }

    // Orders Index
    public function index(Request $request)
    {
        $query = WashOrder::with(['recipe.process', 'machine', 'operator', 'qc'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->machine_id);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_no', 'like', "%{$s}%")
                  ->orWhere('batch_no', 'like', "%{$s}%")
                  ->orWhere('style', 'like', "%{$s}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $recipes = WashRecipe::where('status', 'approved')->get();
        $machines = Machine::where('department', 'washing')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $users = User::all();

        return view('washing.orders.index', compact('orders', 'recipes', 'machines', 'warehouses', 'users'));
    }

    // Store Washing Order
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'batch_no' => 'required|string|max:100',
            'wash_recipe_id' => 'required|exists:wash_recipes,id',
            'machine_id' => 'required|exists:machines,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'garment_quantity' => 'required|numeric|min:1',
            'garment_weight_kg' => 'required|numeric|min:1',
            'planned_date' => 'required|date',
            'style' => 'nullable|string',
            'buyer' => 'nullable|string',
            'operator_id' => 'nullable|exists:users,id',
            'supervisor_id' => 'nullable|exists:users,id',
            'remarks' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $count = WashOrder::count() + 1;
            $orderNo = 'WSH-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $order = WashOrder::create(array_merge($validated, [
                'order_no' => $orderNo,
                'status' => 'planned',
                'supervisor_id' => $validated['supervisor_id'] ?? auth()->id(),
            ]));

            // Pre-calculate planned chemical consumption based on recipe steps
            $recipe = WashRecipe::with('steps.chemical')->findOrFail($validated['wash_recipe_id']);
            $batchWeight = (float) $validated['garment_weight_kg'];
            $waterRatio = (float) $recipe->water_ratio;
            $totalWater = $batchWeight * $waterRatio; // in Liters

            foreach ($recipe->steps as $step) {
                if ($step->product_id && $step->chemical) {
                    $plannedQty = 0;
                    if ($step->dose_type === 'g_l') {
                        $plannedQty = ($totalWater * (float) $step->chemical_dose_gl) / 1000; // KG
                    } elseif ($step->dose_type === 'owg_percent') {
                        $plannedQty = ($batchWeight * (float) $step->chemical_dose_gl) / 100; // KG
                    } else {
                        $plannedQty = (float) $step->chemical_dose_gl;
                    }

                    $cost = (float) $step->chemical->cost_price;
                    WashDyeConsumption::create([
                        'module_type' => 'wash',
                        'wash_order_id' => $order->id,
                        'product_id' => $step->product_id,
                        'warehouse_id' => $validated['warehouse_id'],
                        'planned_quantity' => max(0.1, round($plannedQty, 4)),
                        'issued_quantity' => 0,
                        'consumed_quantity' => 0,
                        'returned_quantity' => 0,
                        'unit_cost' => $cost,
                        'total_cost' => 0,
                        'status' => 'reserved',
                    ]);
                }
            }

            return redirect()->route('washing.orders.show', $order->id)
                ->with('success', "Washing Batch Order #{$orderNo} initialized with automated chemical reservation.");
        });
    }

    // Show Order
    public function showOrder($id)
    {
        $order = WashOrder::with(['recipe.steps.chemical', 'machine', 'operator', 'supervisor', 'consumptions.product', 'qc.inspector'])->findOrFail($id);
        return view('washing.orders.show', compact('order'));
    }

    // Start Process & Issue Chemicals from Inventory
    public function startOrder(Request $request, $id)
    {
        $order = WashOrder::with('consumptions.product')->findOrFail($id);

        if ($order->status !== 'planned') {
            return back()->with('error', 'Only planned wash orders can be started.');
        }

        return DB::transaction(function () use ($order) {
            $totalCost = 0;

            foreach ($order->consumptions as $consumption) {
                $product = $consumption->product;
                $issueQty = $consumption->planned_quantity;

                // Deduct stock through central InventoryService
                $this->inventoryService->adjustStock(
                    $product->id,
                    $consumption->warehouse_id,
                    -$issueQty,
                    'wash_issue',
                    $order->order_no,
                    "Chemical issue for Washing Order #{$order->order_no} (Batch: {$order->batch_no})",
                    $consumption->unit_cost
                );

                $consumption->update([
                    'issued_quantity' => $issueQty,
                    'consumed_quantity' => $issueQty,
                    'total_cost' => $issueQty * $consumption->unit_cost,
                    'status' => 'issued',
                ]);

                $totalCost += ($issueQty * $consumption->unit_cost);
            }

            $order->update([
                'status' => 'in_progress',
                'start_time' => now(),
                'total_chemical_cost' => $totalCost,
                'cost_per_garment' => $order->garment_quantity > 0 ? ($totalCost / $order->garment_quantity) : 0,
            ]);

            return back()->with('success', "Washing Process started: chemicals issued from Store Inventory. Total chemical valuation: $" . number_format($totalCost, 2));
        });
    }

    // Complete Process & Submit for QC
    public function completeOrder(Request $request, $id)
    {
        $order = WashOrder::findOrFail($id);

        if ($order->status !== 'in_progress') {
            return back()->with('error', 'Only in-progress wash orders can be completed.');
        }

        $order->update([
            'status' => 'qc_pending',
            'end_time' => now(),
        ]);

        return back()->with('success', "Washing process completed for Order #{$order->order_no}. Submitted for Quality Control inspection.");
    }

    // Record Wash QC Inspection
    public function recordQc(Request $request, $id)
    {
        $order = WashOrder::findOrFail($id);

        $validated = $request->validate([
            'inspection_date' => 'required|date',
            'inspected_quantity' => 'required|numeric|min:1',
            'passed_quantity' => 'required|numeric|min:0',
            'rejected_quantity' => 'required|numeric|min:0',
            'rewash_redye_quantity' => 'required|numeric|min:0',
            'hand_feel_rating' => 'nullable|string',
            'shrinkage_warp_percent' => 'nullable|numeric',
            'shrinkage_weft_percent' => 'nullable|numeric',
            'status' => 'required|in:passed,failed,rewash',
            'defect_description' => 'nullable|string',
            'action_taken' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $order) {
            WashDyeQc::updateOrCreate(
                ['module_type' => 'wash', 'wash_order_id' => $order->id],
                array_merge($validated, ['inspector_id' => auth()->id()])
            );

            $orderStatus = match ($validated['status']) {
                'passed' => 'completed',
                'rewash' => 'rewash',
                'failed' => 'qc_failed',
            };

            $order->update(['status' => $orderStatus]);

            return back()->with('success', "Wash QC inspection recorded: Batch {$validated['status']}!");
        });
    }

    // Recipe Management
    public function recipes()
    {
        $recipes = WashRecipe::with(['process', 'machine', 'steps.chemical', 'creator'])->latest()->paginate(15);
        $processes = WashProcess::where('is_active', true)->get();
        $machines = Machine::where('department', 'washing')->get();
        $chemicals = Product::whereHas('category', function ($q) {
            $q->where('slug', 'washing-dyeing-chemicals');
        })->orWhere('unit', 'KG')->get();

        return view('washing.recipes.index', compact('recipes', 'processes', 'machines', 'chemicals'));
    }

    // Store Recipe
    public function storeRecipe(Request $request)
    {
        $validated = $request->validate([
            'recipe_name' => 'required|string|max:255',
            'wash_type' => 'required|string',
            'wash_process_id' => 'nullable|exists:wash_processes,id',
            'buyer' => 'nullable|string',
            'style' => 'nullable|string',
            'garment_type' => 'nullable|string',
            'standard_batch_weight_kg' => 'required|numeric|min:1',
            'water_ratio' => 'required|numeric|min:1',
            'machine_id' => 'nullable|exists:machines,id',
            'technical_notes' => 'nullable|string',
            'steps' => 'required|array|min:1',
            'steps.*.step_name' => 'required|string',
            'steps.*.product_id' => 'nullable|exists:products,id',
            'steps.*.chemical_dose_gl' => 'required|numeric|min:0',
            'steps.*.dose_type' => 'required|in:g_l,owg_percent,fixed_kg',
            'steps.*.water_volume_liters' => 'nullable|numeric',
            'steps.*.temperature_celsius' => 'nullable|numeric',
            'steps.*.duration_minutes' => 'nullable|numeric',
            'steps.*.ph_level' => 'nullable|numeric',
            'steps.*.drum_rpm' => 'nullable|integer',
        ]);

        return DB::transaction(function () use ($validated) {
            $count = WashRecipe::count() + 1;
            $recipeCode = 'RCP-WSH-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $recipe = WashRecipe::create([
                'recipe_name' => $validated['recipe_name'],
                'recipe_code' => $recipeCode,
                'wash_process_id' => $validated['wash_process_id'] ?? null,
                'wash_type' => $validated['wash_type'],
                'buyer' => $validated['buyer'] ?? null,
                'style' => $validated['style'] ?? null,
                'garment_type' => $validated['garment_type'] ?? 'Denim Pants',
                'standard_batch_weight_kg' => $validated['standard_batch_weight_kg'],
                'water_ratio' => $validated['water_ratio'],
                'machine_id' => $validated['machine_id'] ?? null,
                'version' => 1,
                'status' => 'approved',
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
                'technical_notes' => $validated['technical_notes'] ?? null,
            ]);

            foreach ($validated['steps'] as $idx => $step) {
                WashRecipeStep::create([
                    'wash_recipe_id' => $recipe->id,
                    'step_number' => $idx + 1,
                    'step_name' => $step['step_name'],
                    'product_id' => $step['product_id'] ?? null,
                    'chemical_dose_gl' => $step['chemical_dose_gl'],
                    'dose_type' => $step['dose_type'],
                    'water_volume_liters' => $step['water_volume_liters'] ?? 1000,
                    'temperature_celsius' => $step['temperature_celsius'] ?? 40,
                    'duration_minutes' => $step['duration_minutes'] ?? 20,
                    'ph_level' => $step['ph_level'] ?? null,
                    'drum_rpm' => $step['drum_rpm'] ?? 28,
                ]);
            }

            return redirect()->route('washing.recipes.index')->with('success', "Wash Recipe #{$recipeCode} formulated successfully!");
        });
    }

    // Wash Processes Master
    public function processes()
    {
        $processes = WashProcess::withCount('recipes')->orderBy('sort_order')->get();
        return view('washing.processes.index', compact('processes'));
    }

    public function storeProcess(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:wash_processes,code',
            'category' => 'required|in:wet_process,dry_process,special_finish',
            'standard_duration_minutes' => 'required|numeric',
            'standard_temp_celsius' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        WashProcess::create(array_merge($validated, ['is_active' => true]));
        return back()->with('success', "Wash Process {$validated['name']} registered.");
    }
}
