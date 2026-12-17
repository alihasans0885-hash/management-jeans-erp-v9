<?php

namespace App\Http\Controllers;

use App\Models\FabricRoll;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class FabricRollController extends Controller
{
    public function index(Request $request)
    {
        $query = FabricRoll::with(['product', 'warehouse', 'supplier'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('warehouse')) {
            $query->where('warehouse_id', $request->warehouse);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('roll_no', 'like', "%{$s}%")
                  ->orWhere('barcode', 'like', "%{$s}%")
                  ->orWhere('fabric_name', 'like', "%{$s}%")
                  ->orWhere('shade', 'like', "%{$s}%")
                  ->orWhere('lot_number', 'like', "%{$s}%");
            });
        }

        $rolls = $query->paginate(20)->withQueryString();
        $warehouses = Warehouse::where('is_active', true)->get();

        $metrics = [
            'total_rolls' => FabricRoll::count(),
            'total_yards' => FabricRoll::sum('remaining_length'),
            'available_rolls' => FabricRoll::where('status', 'available')->count(),
            'partially_used' => FabricRoll::where('status', 'partially_used')->count(),
        ];

        return view('fabric_rolls.index', compact('rolls', 'warehouses', 'metrics'));
    }
}
