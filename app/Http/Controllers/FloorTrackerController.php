<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;

class FloorTrackerController extends Controller
{
    public const STAGES = [
        'planned' => '1. Planned / Queue',
        'material_issued' => '2. Cutting & Material Issued',
        'in_production' => '3. Sewing & Assembly',
        'qc_pending' => '4. Washing & QC Check',
        'completed' => '5. Finished & Packed',
    ];

    public function index()
    {
        $orders = ProductionOrder::with(['product', 'warehouse'])
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->limit(40)
            ->get();

        $summary = [
            'total_target' => (float) $orders->sum('target_quantity'),
            'total_produced' => (float) $orders->sum('produced_quantity'),
            'active_lines' => $orders->whereIn('status', ['material_issued', 'in_production', 'qc_pending'])->count(),
            'completed' => $orders->where('status', 'completed')->count(),
        ];

        return view('production.floor-tracker', [
            'orders' => $orders,
            'summary' => $summary,
            'stages' => self::STAGES,
        ]);
    }

    public function updateProgress(Request $request, ProductionOrder $production)
    {
        $validated = $request->validate([
            'produced_quantity' => 'required|numeric|min:0',
            'status' => 'required|in:' . implode(',', array_keys(self::STAGES)),
        ]);

        $production->update([
            'produced_quantity' => $validated['produced_quantity'],
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Floor progress updated for {$production->order_no}.");
    }
}
