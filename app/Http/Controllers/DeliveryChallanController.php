<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryChallan;
use App\Models\DeliveryChallanItem;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryChallanController extends Controller
{
    public function index()
    {
        $challans = DeliveryChallan::with(['customer', 'warehouse', 'sale'])->latest()->paginate(15);
        return view('challans.index', compact('challans'));
    }

    public function create()
    {
        $customers = Customer::all();
        $warehouses = Warehouse::all();
        $sales = Sale::latest()->limit(20)->get();
        $products = Product::all();
        return view('challans.create', compact('customers', 'warehouses', 'sales', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'sale_id' => 'nullable|exists:sales,id',
            'date' => 'required|date',
            'delivery_address' => 'required|string',
            'carrier_name' => 'nullable|string',
            'tracking_no' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        return DB::transaction(function () use ($validated) {
            $challan = DeliveryChallan::create([
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'sale_id' => $validated['sale_id'] ?? null,
                'challan_no' => 'DC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'date' => $validated['date'],
                'delivery_address' => $validated['delivery_address'],
                'carrier_name' => $validated['carrier_name'] ?? 'In-house Fleet',
                'tracking_no' => $validated['tracking_no'] ?? 'TRK-' . rand(100000, 999999),
                'status' => 'dispatched',
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                DeliveryChallanItem::create([
                    'delivery_challan_id' => $challan->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            return redirect()->route('challans.show', $challan->id)
                ->with('success', "Delivery Challan #{$challan->challan_no} generated.");
        });
    }

    public function show(DeliveryChallan $challan)
    {
        $challan->load(['customer', 'warehouse', 'sale', 'items.product']);
        return view('challans.show', compact('challan'));
    }
}
