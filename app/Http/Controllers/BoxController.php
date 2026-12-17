<?php

namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class BoxController extends Controller
{
    public function index(Request $request)
    {
        $query = Box::with(['items.product', 'warehouse', 'supplier'])->latest();

        if ($request->filled('type')) {
            $query->where('box_type', $request->type);
        }

        if ($request->filled('warehouse')) {
            $query->where('warehouse_id', $request->warehouse);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('box_code', 'like', "%{$s}%")
                  ->orWhere('barcode', 'like', "%{$s}%")
                  ->orWhere('box_name', 'like', "%{$s}%");
            });
        }

        $boxes = $query->paginate(20)->withQueryString();
        $warehouses = Warehouse::where('is_active', true)->get();

        $metrics = [
            'total_boxes' => Box::count(),
            'total_items_in_boxes' => Box::sum('total_quantity'),
            'stored_boxes' => Box::where('status', 'stored')->count(),
            'consumed_boxes' => Box::where('status', 'consumed')->count(),
        ];

        return view('boxes.index', compact('boxes', 'warehouses', 'metrics'));
    }
}
