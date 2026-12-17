<?php

namespace App\Http\Controllers;

use App\Models\DyeOrder;
use App\Models\DyeRecipe;
use App\Models\DyeProcess;
use App\Models\DyeRecipeStep;
use App\Models\ColorMaster;
use App\Models\ShadeMaster;
use App\Models\WashDyeConsumption;
use App\Models\WashDyeQc;
use App\Models\Product;
use App\Models\Machine;
use App\Models\Warehouse;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DyeingController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    // Dyeing Dashboard
    public function dashboard()
    {
        $metrics = [
            'total_orders' => DyeOrder::count(),
            'today_orders' => DyeOrder::whereDate('planned_date', today())->count(),
            'in_progress' => DyeOrder::where('status', 'in_progress')->count(),
            'completed' => DyeOrder::where('status', 'completed')->count(),
            'shade_pending' => DyeOrder::where('status', 'shade_pending')->count(),
            'redye_count' => DyeOrder::where('status', 'redye')->count(),
            'total_garments' => (float) DyeOrder::sum('garment_quantity'),
            'total_dye_cost' => (float) DyeOrder::sum('total_dye_cost'),
        ];

        $recentOrders = DyeOrder::with(['recipe.process', 'color', 'shade', 'machine', 'operator', 'qc'])->latest()->take(10)->get();
        $colors = ColorMaster::with('shades')->where('is_active', true)->get();
        $machines = Machine::where('department', 'dyeing')->get();

        return view('dyeing.dashboard', compact('metrics', 'recentOrders', 'colors', 'machines'));
    }

    // Orders Index
    public function index(Request $request)
    {
        $query = DyeOrder::with(['recipe.process', 'color', 'shade', 'machine', 'operator', 'qc'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('color_id')) {
            $query->where('color_id', $request->color_id);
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
        $recipes = DyeRecipe::where('status', 'approved')->get();
        $colors = ColorMaster::where('is_active', true)->get();
        $shades = ShadeMaster::where('is_active', true)->get();
        $machines = Machine::where('department', 'dyeing')->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        $users = User::all();

        return view('dyeing.orders.index', compact('orders', 'recipes', 'colors', 'shades', 'machines', 'warehouses', 'users'));
    }

    // Store Dye Order
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'batch_no' => 'required|string|max:100',
            'dye_recipe_id' => 'required|exists:dye_recipes,id',
            'color_id' => 'required|exists:color_master,id',
            'shade_id' => 'nullable|exists:shade_master,id',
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
            $count = DyeOrder::count() + 1;
            $orderNo = 'DYE-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $order = DyeOrder::create(array_merge($validated, [
                'order_no' => $orderNo,
                'status' => 'planned',
                'supervisor_id' => $validated['supervisor_id'] ?? auth()->id(),
            ]));

            // Pre-calculate planned dye and chemical consumption based on recipe
            $recipe = DyeRecipe::with('steps.dyeProduct')->findOrFail($validated['dye_recipe_id']);
            $batchWeight = (float) $validated['garment_weight_kg'];

            foreach ($recipe->steps as $step) {
                if ($step->product_id && $step->dyeProduct) {
                    $plannedQty = ($batchWeight * (float) $step->chemical_dose_gl) / 100; // owg %
                    $cost = (float) $step->dyeProduct->cost_price;

                    WashDyeConsumption::create([
                        'module_type' => 'dye',
                        'dye_order_id' => $order->id,
                        'product_id' => $step->product_id,
                        'warehouse_id' => $validated['warehouse_id'],
                        'planned_quantity' => max(0.05, round($plannedQty, 4)),
                        'issued_quantity' => 0,
                        'consumed_quantity' => 0,
                        'returned_quantity' => 0,
                        'unit_cost' => $cost,
                        'total_cost' => 0,
                        'status' => 'reserved',
                    ]);
                }
            }

            return redirect()->route('dyeing.orders.show', $order->id)
                ->with('success', "Dyeing Batch Order #{$orderNo} initialized with automated dye reservation.");
        });
    }

    // Show Dye Order
    public function showOrder($id)
    {
        $order = DyeOrder::with(['recipe.steps.dyeProduct', 'color', 'shade', 'machine', 'operator', 'supervisor', 'consumptions.product', 'qc.inspector'])->findOrFail($id);
        return view('dyeing.orders.show', compact('order'));
    }

    // Start Dyeing Process & Issue Dyes
    public function startOrder(Request $request, $id)
    {
        $order = DyeOrder::with('consumptions.product')->findOrFail($id);

        if ($order->status !== 'planned') {
            return back()->with('error', 'Only planned dyeing orders can be started.');
        }

        return DB::transaction(function () use ($order) {
            $totalCost = 0;

            foreach ($order->consumptions as $consumption) {
                $product = $consumption->product;
                $issueQty = $consumption->planned_quantity;

                // Deduct central Inventory stock
                $this->inventoryService->adjustStock(
                    $product->id,
                    $consumption->warehouse_id,
                    -$issueQty,
                    'dye_issue',
                    $order->order_no,
                    "Dye issue for Dyeing Order #{$order->order_no} (Color: {$order->color?->name})",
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
                'total_dye_cost' => $totalCost,
                'cost_per_garment' => $order->garment_quantity > 0 ? ($totalCost / $order->garment_quantity) : 0,
            ]);

            return back()->with('success', "Dyeing Process started: Dyestuff issued from Store Inventory. Total material valuation: $" . number_format($totalCost, 2));
        });
    }

    // Complete Process & Submit for Shade Approval
    public function completeOrder(Request $request, $id)
    {
        $order = DyeOrder::findOrFail($id);

        if ($order->status !== 'in_progress') {
            return back()->with('error', 'Only in-progress dye orders can be completed.');
        }

        $order->update([
            'status' => 'shade_pending',
            'end_time' => now(),
        ]);

        return back()->with('success', "Dyeing cycle complete for Order #{$order->order_no}. Submitted for Shade Approval & Color Matching inspection.");
    }

    // Record Dye QC / Shade Approval
    public function recordQc(Request $request, $id)
    {
        $order = DyeOrder::findOrFail($id);

        $validated = $request->validate([
            'inspection_date' => 'required|date',
            'inspected_quantity' => 'required|numeric|min:1',
            'passed_quantity' => 'required|numeric|min:0',
            'rejected_quantity' => 'required|numeric|min:0',
            'rewash_redye_quantity' => 'required|numeric|min:0',
            'shade_match_rating' => 'required|string',
            'status' => 'required|in:passed,failed,redye',
            'defect_description' => 'nullable|string',
            'action_taken' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $order) {
            WashDyeQc::updateOrCreate(
                ['module_type' => 'dye', 'dye_order_id' => $order->id],
                array_merge($validated, ['inspector_id' => auth()->id()])
            );

            $orderStatus = match ($validated['status']) {
                'passed' => 'completed',
                'redye' => 'redye',
                'failed' => 'qc_failed',
            };

            $order->update(['status' => $orderStatus]);

            return back()->with('success', "Dyeing Shade & QC inspection recorded: {$validated['status']}!");
        });
    }

    // Recipe Master
    public function recipes()
    {
        $recipes = DyeRecipe::with(['process', 'color', 'shade', 'steps.dyeProduct', 'creator'])->latest()->paginate(15);
        $processes = DyeProcess::where('is_active', true)->get();
        $colors = ColorMaster::where('is_active', true)->get();
        $shades = ShadeMaster::where('is_active', true)->get();
        $machines = Machine::where('department', 'dyeing')->get();
        $dyes = Product::whereHas('category', function ($q) {
            $q->where('slug', 'washing-dyeing-chemicals');
        })->orWhere('unit', 'KG')->get();

        return view('dyeing.recipes.index', compact('recipes', 'processes', 'colors', 'shades', 'machines', 'dyes'));
    }

    // Store Dye Recipe
    public function storeRecipe(Request $request)
    {
        $validated = $request->validate([
            'recipe_name' => 'required|string|max:255',
            'dye_process_id' => 'required|exists:dye_processes,id',
            'color_id' => 'required|exists:color_master,id',
            'shade_id' => 'nullable|exists:shade_master,id',
            'buyer' => 'nullable|string',
            'style' => 'nullable|string',
            'standard_batch_weight_kg' => 'required|numeric|min:1',
            'liquor_ratio' => 'required|numeric|min:1',
            'machine_id' => 'nullable|exists:machines,id',
            'technical_notes' => 'nullable|string',
            'steps' => 'required|array|min:1',
            'steps.*.step_name' => 'required|string',
            'steps.*.product_id' => 'nullable|exists:products,id',
            'steps.*.chemical_dose_gl' => 'required|numeric|min:0',
            'steps.*.temperature_celsius' => 'nullable|numeric',
            'steps.*.duration_minutes' => 'nullable|numeric',
            'steps.*.ph_level' => 'nullable|numeric',
        ]);

        return DB::transaction(function () use ($validated) {
            $count = DyeRecipe::count() + 1;
            $recipeCode = 'RCP-DYE-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $recipe = DyeRecipe::create([
                'recipe_name' => $validated['recipe_name'],
                'recipe_code' => $recipeCode,
                'dye_process_id' => $validated['dye_process_id'],
                'color_id' => $validated['color_id'],
                'shade_id' => $validated['shade_id'] ?? null,
                'buyer' => $validated['buyer'] ?? null,
                'style' => $validated['style'] ?? null,
                'standard_batch_weight_kg' => $validated['standard_batch_weight_kg'],
                'liquor_ratio' => $validated['liquor_ratio'],
                'machine_id' => $validated['machine_id'] ?? null,
                'version' => 1,
                'status' => 'approved',
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
                'technical_notes' => $validated['technical_notes'] ?? null,
            ]);

            foreach ($validated['steps'] as $idx => $step) {
                DyeRecipeStep::create([
                    'dye_recipe_id' => $recipe->id,
                    'step_number' => $idx + 1,
                    'step_name' => $step['step_name'],
                    'product_id' => $step['product_id'] ?? null,
                    'chemical_dose_gl' => $step['chemical_dose_gl'],
                    'dose_type' => 'owg_percent',
                    'water_volume_liters' => 800,
                    'temperature_celsius' => $step['temperature_celsius'] ?? 60,
                    'duration_minutes' => $step['duration_minutes'] ?? 30,
                    'ph_level' => $step['ph_level'] ?? null,
                ]);
            }

            return redirect()->route('dyeing.recipes.index')->with('success', "Dyeing Formulation Recipe #{$recipeCode} created!");
        });
    }

    // Color & Shade Master
    public function colors()
    {
        $colors = ColorMaster::with('shades')->where('is_active', true)->get();
        return view('dyeing.colors.index', compact('colors'));
    }

    public function storeColor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:color_master,code',
            'hex_code' => 'nullable|string',
            'pantone_ref' => 'nullable|string',
            'buyer' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        ColorMaster::create(array_merge($validated, ['is_active' => true]));
        return back()->with('success', "Color Standard {$validated['name']} registered.");
    }

    public function storeShade(Request $request)
    {
        $validated = $request->validate([
            'color_id' => 'required|exists:color_master,id',
            'shade_name' => 'required|string',
            'shade_code' => 'required|string|unique:shade_master,shade_code',
            'lab_dip_no' => 'nullable|string',
            'buyer' => 'nullable|string',
            'dye_type' => 'nullable|string',
        ]);

        ShadeMaster::create(array_merge($validated, [
            'approval_status' => 'approved',
            'is_active' => true,
        ]));

        return back()->with('success', "Shade Standard {$validated['shade_name']} added.");
    }
}
