<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'inventories.warehouse'])->latest();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::all();
        $brands = Brand::all();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();

        return view('products.create', compact('categories', 'brands', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'barcode' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'unit' => 'required|string',
            'min_stock' => 'nullable|integer',
            'max_stock' => 'nullable|integer',
            'reorder_level' => 'required|integer',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'initial_stock' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'product_type' => 'nullable|string',
            'subcategory' => 'nullable|string',
            'specification' => 'nullable|string',
            'color' => 'nullable|string',
            'size' => 'nullable|string',
            'material' => 'nullable|string',
            'gsm' => 'nullable|string',
            'width' => 'nullable|string',
            'alternate_unit' => 'nullable|string',
            'conversion_rate' => 'nullable|numeric',
            'rack' => 'nullable|string',
            'shelf' => 'nullable|string',
            'bin' => 'nullable|string',
            'batch_number' => 'nullable|string',
            'lot_number' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $barcode = ($validated['barcode'] ?? null) ?: '890' . rand(100000000, 999999999);

            $product = Product::create([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'sku' => strtoupper($validated['sku']),
                'barcode' => $barcode,
                'qr_code' => 'QR-' . $barcode,
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'product_type' => $validated['product_type'] ?? 'raw_material',
                'subcategory' => $validated['subcategory'] ?? null,
                'specification' => $validated['specification'] ?? null,
                'color' => $validated['color'] ?? null,
                'size' => $validated['size'] ?? null,
                'material' => $validated['material'] ?? null,
                'gsm' => $validated['gsm'] ?? null,
                'width' => $validated['width'] ?? null,
                'alternate_unit' => $validated['alternate_unit'] ?? null,
                'conversion_rate' => $validated['conversion_rate'] ?? 1,
                'rack' => $validated['rack'] ?? null,
                'shelf' => $validated['shelf'] ?? null,
                'bin' => $validated['bin'] ?? null,
                'batch_number' => $validated['batch_number'] ?? null,
                'lot_number' => $validated['lot_number'] ?? null,
                'cost_price' => $validated['cost_price'],
                'selling_price' => $validated['selling_price'],
                'wholesale_price' => $validated['wholesale_price'] ?? $validated['selling_price'],
                'unit' => $validated['unit'],
                'min_stock' => $validated['min_stock'] ?? 5,
                'max_stock' => $validated['max_stock'] ?? 100,
                'reorder_level' => $validated['reorder_level'],
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);

            // Save unit conversion if alternate unit provided
            if (!empty($product->alternate_unit) && $product->conversion_rate > 1) {
                \App\Models\UnitConversion::create([
                    'product_id' => $product->id,
                    'from_unit' => strtoupper($product->alternate_unit),
                    'to_unit' => strtoupper($product->unit),
                    'conversion_multiplier' => $product->conversion_rate,
                    'notes' => "1 {$product->alternate_unit} = {$product->conversion_rate} {$product->unit}",
                ]);
            }

            // If initial stock is given, allocate to the specified warehouse
            if (!empty($validated['warehouse_id']) && !empty($validated['initial_stock'])) {
                $this->inventoryService->adjustStock(
                    $product->id,
                    $validated['warehouse_id'],
                    $validated['initial_stock'],
                    'purchase',
                    'INIT-' . $product->sku,
                    'Initial opening stock balance',
                    $product->cost_price
                );
            }

            return redirect()->route('products.index')
                ->with('success', "Jeans Manufacturing Item {$product->name} (SKU: {$product->sku}) registered with barcode {$barcode}.");
        });
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $warehouses = Warehouse::all();
        $product->load('inventories');

        return view('products.edit', compact('product', 'categories', 'brands', 'warehouses'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => "required|string|unique:products,sku,{$product->id}",
            'barcode' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'unit' => 'required|string',
            'min_stock' => 'nullable|integer',
            'max_stock' => 'nullable|integer',
            'reorder_level' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', "Product {$product->name} updated successfully.");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product archived from active catalog.');
    }
}
