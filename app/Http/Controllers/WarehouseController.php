<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index()
    {
        $warehouses = $this->inventoryService->getWarehouseValuation();
        $branches = Branch::all();
        return view('warehouses.index', compact('warehouses', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:warehouses,code',
            'branch_id' => 'nullable|exists:branches,id',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        $defaultBranch = Branch::first();

        Warehouse::create([
            'organization_id' => $defaultBranch?->organization_id ?? 1,
            'branch_id' => $validated['branch_id'] ?? $defaultBranch?->id,
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'is_default' => $request->boolean('is_default'),
            'is_active' => true,
        ]);

        return back()->with('success', "Warehouse {$validated['name']} registered.");
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            Warehouse::where('id', '!=', $warehouse->id)->update(['is_default' => false]);
        }

        $warehouse->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', "Warehouse {$warehouse->name} updated.");
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->is_default) {
            return back()->with('error', 'Cannot delete the default warehouse.');
        }

        $warehouse->delete();
        return back()->with('success', 'Warehouse deleted.');
    }
}
