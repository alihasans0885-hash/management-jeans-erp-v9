<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\MaintenanceLog;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $machines = Machine::withCount('logs')->latest()->get();
        $logs = MaintenanceLog::with(['machine', 'reporter', 'technician', 'spareProduct'])->latest()->paginate(15);
        $spareParts = Product::whereIn('product_type', ['spare_part', 'raw_material'])->where('is_active', true)->get();
        if ($spareParts->isEmpty()) {
            $spareParts = Product::all();
        }

        $metrics = [
            'total_machines' => $machines->count(),
            'operational_machines' => $machines->where('status', 'operational')->count(),
            'under_maintenance' => $machines->whereIn('status', ['under_maintenance', 'breakdown'])->count(),
            'total_repair_cost' => MaintenanceLog::sum('total_cost'),
        ];

        return view('maintenance.index', compact('machines', 'logs', 'spareParts', 'metrics'));
    }

    public function storeMachine(Request $request)
    {
        $validated = $request->validate([
            'machine_code' => 'required|string|unique:machines,machine_code',
            'name' => 'required|string',
            'model' => 'nullable|string',
            'serial_no' => 'nullable|string',
            'department' => 'required|string',
            'location' => 'nullable|string',
            'criticality' => 'required|in:low,medium,high,critical',
            'next_maintenance_due' => 'nullable|date',
            'specifications' => 'nullable|string',
        ]);

        Machine::create(array_merge($validated, ['status' => 'operational']));

        return back()->with('success', "Machine [{$validated['machine_code']}] {$validated['name']} registered.");
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'maintenance_type' => 'required|in:preventive,breakdown,corrective',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'technician_id' => 'nullable|exists:users,id',
            'spare_product_id' => 'nullable|exists:products,id',
            'spare_quantity' => 'nullable|numeric|min:0',
            'labor_cost' => 'nullable|numeric|min:0',
            'scheduled_date' => 'nullable|date',
        ]);

        return DB::transaction(function () use ($validated) {
            $machine = Machine::findOrFail($validated['machine_id']);
            $logNo = 'MNT-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));

            $spareCost = 0;
            $spareQty = (float) ($validated['spare_quantity'] ?? 0);
            if (!empty($validated['spare_product_id']) && $spareQty > 0) {
                $spareProduct = Product::find($validated['spare_product_id']);
                $spareCost = $spareQty * (float) ($spareProduct?->cost_price ?? 0);

                // Deduct spare parts stock
                $wh = \App\Models\Warehouse::where('is_default', true)->first() ?? \App\Models\Warehouse::first();
                if ($wh) {
                    $this->inventoryService->adjustStock(
                        $spareProduct->id,
                        $wh->id,
                        -$spareQty,
                        'maintenance_spare_consumption',
                        $logNo,
                        "Spare consumed for {$machine->name} ({$logNo})",
                        $spareProduct->cost_price
                    );
                }
            }

            $labor = (float) ($validated['labor_cost'] ?? 0);
            $totalCost = $spareCost + $labor;

            MaintenanceLog::create([
                'machine_id' => $machine->id,
                'log_no' => $logNo,
                'maintenance_type' => $validated['maintenance_type'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'reported_by' => auth()->id(),
                'technician_id' => $validated['technician_id'] ?? auth()->id(),
                'spare_product_id' => $validated['spare_product_id'] ?? null,
                'spare_quantity' => $spareQty,
                'spare_cost' => $spareCost,
                'labor_cost' => $labor,
                'total_cost' => $totalCost,
                'status' => 'in_progress',
                'scheduled_date' => $validated['scheduled_date'] ?? now()->toDateString(),
            ]);

            $machine->status = $validated['maintenance_type'] === 'breakdown' ? 'breakdown' : 'under_maintenance';
            $machine->save();

            return back()->with('success', "Maintenance Log #{$logNo} scheduled. Machine status updated to {$machine->status}.");
        });
    }

    public function completeLog(Request $request, MaintenanceLog $log)
    {
        $validated = $request->validate([
            'action_taken' => 'required|string',
        ]);

        $log->status = 'completed';
        $log->completed_at = now();
        $log->action_taken = $validated['action_taken'];
        $log->save();

        if ($log->machine) {
            $log->machine->status = 'operational';
            $log->machine->last_maintenance_date = now()->toDateString();
            $log->machine->next_maintenance_due = now()->addMonths(3)->toDateString();
            $log->machine->save();
        }

        return back()->with('success', "Maintenance #{$log->log_no} completed. Machine is now Operational.");
    }
}
