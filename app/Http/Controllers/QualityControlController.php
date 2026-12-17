<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\QualityInspection;
use Illuminate\Http\Request;

class QualityControlController extends Controller
{
    public function index(Request $request)
    {
        $query = QualityInspection::with(['productionOrder.product', 'inspector'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $inspections = $query->paginate(15)->withQueryString();
        $productionOrders = ProductionOrder::with('product')->whereIn('status', ['in_production', 'material_issued', 'completed'])->get();

        $metrics = [
            'total_inspections' => QualityInspection::count(),
            'passed_inspections' => QualityInspection::where('status', 'passed')->count(),
            'failed_rejected' => QualityInspection::where('status', 'failed')->count(),
            'total_inspected_qty' => QualityInspection::sum('inspected_quantity'),
        ];

        return view('qc.index', compact('inspections', 'productionOrders', 'metrics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'production_order_id' => 'required|exists:production_orders,id',
            'inspected_quantity' => 'required|numeric|min:1',
            'passed_quantity' => 'required|numeric|min:0',
            'rejected_quantity' => 'nullable|numeric|min:0',
            'status' => 'required|in:passed,failed,conditional',
            'remarks' => 'nullable|string',
        ]);

        $inspectionNo = 'QC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        QualityInspection::create([
            'production_order_id' => $validated['production_order_id'],
            'inspection_no' => $inspectionNo,
            'inspected_quantity' => $validated['inspected_quantity'],
            'passed_quantity' => $validated['passed_quantity'],
            'rejected_quantity' => $validated['rejected_quantity'] ?? 0,
            'inspector_id' => auth()->id(),
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? 'Standard criteria verification.',
        ]);

        return back()->with('success', "Quality Inspection #{$inspectionNo} recorded.");
    }

    public function certificate(QualityInspection $inspection)
    {
        $inspection->load(['productionOrder.product', 'productionOrder.bom', 'inspector']);
        return view('qc.certificate', compact('inspection'));
    }
}
