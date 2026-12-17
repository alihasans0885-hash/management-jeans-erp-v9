<?php

namespace App\Http\Controllers;

use App\Models\ItAsset;
use App\Models\User;
use Illuminate\Http\Request;

class ItAssetController extends Controller
{
    public function index(Request $request)
    {
        $query = ItAsset::with('assignedUser')->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('asset_tag', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $assets = $query->paginate(15)->withQueryString();
        $users = User::all();

        $metrics = [
            'total_assets' => ItAsset::count(),
            'in_use' => ItAsset::where('status', 'in_use')->count(),
            'in_stock' => ItAsset::where('status', 'in_stock')->count(),
            'in_repair' => ItAsset::where('status', 'repair')->count(),
            'total_valuation' => ItAsset::sum('purchase_cost'),
        ];

        return view('it_assets.index', compact('assets', 'users', 'metrics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_tag' => 'required|string|unique:it_assets,asset_tag',
            'name' => 'required|string',
            'category' => 'required|string',
            'brand' => 'nullable|string',
            'model' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'assigned_user_id' => 'nullable|exists:users,id',
            'department' => 'nullable|string',
            'location' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric|min:0',
            'warranty_expiry' => 'nullable|date',
            'specifications' => 'nullable|string',
        ]);

        $status = !empty($validated['assigned_user_id']) ? 'in_use' : 'in_stock';
        ItAsset::create(array_merge($validated, ['status' => $status]));

        return back()->with('success', "IT Asset [{$validated['asset_tag']}] registered successfully.");
    }

    public function updateStatus(Request $request, ItAsset $asset)
    {
        $validated = $request->validate([
            'status' => 'required|in:in_use,in_stock,repair,retired',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        $asset->status = $validated['status'];
        if ($validated['status'] === 'in_stock' || $validated['status'] === 'retired') {
            $asset->assigned_user_id = null;
        } elseif (!empty($validated['assigned_user_id'])) {
            $asset->assigned_user_id = $validated['assigned_user_id'];
        }
        $asset->save();

        return back()->with('success', "Asset {$asset->asset_tag} status updated to {$asset->status}.");
    }
}
