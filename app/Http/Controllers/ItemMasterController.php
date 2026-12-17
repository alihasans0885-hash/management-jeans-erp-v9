<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\CustomFieldDefinition;
use App\Models\CustomFieldValue;
use App\Models\Department;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\ItemCollection;
use App\Models\MeasurementUnit;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ItemMasterController extends Controller
{
    /**
     * Item Master Catalog (Unified Dynamic Items & Accessories)
     */
    public function index(Request $request)
    {
        $query = Product::with(['category.parent', 'department', 'brand', 'supplier', 'collections', 'inventories.warehouse']);

        // Department Filter
        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }

        // Category / Subcategory Filter
        if ($catId = $request->input('category_id')) {
            $query->where(function ($q) use ($catId) {
                $q->where('category_id', $catId)
                  ->orWhereHas('category', fn($cq) => $cq->where('parent_id', $catId));
            });
        }

        // Item Type Filter
        if ($type = $request->input('item_type')) {
            $query->where('item_type', $type);
        }

        // Collection Filter
        if ($collectionId = $request->input('collection_id')) {
            $query->whereHas('collections', fn($cq) => $cq->where('item_collections.id', $collectionId));
        }

        // Search Keyword
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(15)->withQueryString();

        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('name')->get();
        $collections = ItemCollection::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $units = MeasurementUnit::where('is_active', true)->orderBy('name')->get();

        return view('admin.items.index', compact('items', 'departments', 'categories', 'collections', 'brands', 'units'));
    }

    /**
     * Create Item Form
     */
    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('name')->get();
        $subcategories = Category::whereNotNull('parent_id')->orderBy('name')->get();
        $collections = ItemCollection::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $units = MeasurementUnit::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $customFields = CustomFieldDefinition::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.items.create', compact(
            'departments', 'categories', 'subcategories', 'collections', 'brands',
            'units', 'suppliers', 'warehouses', 'customFields'
        ));
    }

    /**
     * Store Item with Auto-SKU, Barcode & Optional Opening Stock
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'category_id' => 'required|exists:categories,id',
            'item_type' => 'required|string|max:50',
            'brand_id' => 'nullable|exists:brands,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:20',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'storage_rack' => 'nullable|string|max:50',
            'storage_shelf' => 'nullable|string|max:50',
            'storage_bin' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'stock_tracking_type' => 'required|string',
            'opening_warehouse_id' => 'nullable|exists:warehouses,id',
            'opening_quantity' => 'nullable|numeric|min:0',
            'collection_ids' => 'nullable|array',
            'collection_ids.*' => 'exists:item_collections,id',
            'custom_fields' => 'nullable|array',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $dept = Department::find($validated['department_id']);
            $cat = Category::find($validated['category_id']);

            // 1. Generate Configurable Unique SKU / Item Code
            $deptPrefix = $dept ? strtoupper(substr($dept->code, 0, 4)) : 'GEN';
            $catPrefix = $cat && $cat->code ? strtoupper($cat->code) : strtoupper(substr($cat->name ?? 'ITM', 0, 3));
            $nextId = (Product::max('id') ?? 0) + 1;
            $generatedSku = "{$deptPrefix}-{$catPrefix}-" . str_pad($nextId, 5, '0', STR_PAD_LEFT);

            // 2. Generate EAN-13 compatible or industrial code 128 barcode
            $generatedBarcode = '890' . date('y') . str_pad($nextId, 7, '0', STR_PAD_LEFT);

            $product = Product::create([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
                'sku' => $request->filled('custom_sku') ? $request->input('custom_sku') : $generatedSku,
                'barcode' => $request->filled('custom_barcode') ? $request->input('custom_barcode') : $generatedBarcode,
                'department_id' => $validated['department_id'],
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'item_type' => $validated['item_type'],
                'unit' => $validated['unit'],
                'cost_price' => $validated['cost_price'],
                'selling_price' => $validated['selling_price'] ?? $validated['cost_price'],
                'min_stock' => $validated['min_stock'] ?? 5,
                'reorder_level' => $validated['reorder_level'] ?? 10,
                'storage_rack' => $validated['storage_rack'] ?? null,
                'storage_shelf' => $validated['storage_shelf'] ?? null,
                'storage_bin' => $validated['storage_bin'] ?? null,
                'description' => $validated['description'] ?? null,
                'specification' => $validated['specification'] ?? null,
                'stock_tracking_type' => $validated['stock_tracking_type'],
                'is_active' => true,
            ]);

            // 3. Attach Manual & Rule-based Collections
            $collectionIds = $validated['collection_ids'] ?? [];
            
            // Check automated rule criteria across collections
            $autoCollections = ItemCollection::whereNotNull('rule_criteria')->get();
            foreach ($autoCollections as $col) {
                $rule = $col->rule_criteria;
                $matches = true;
                if (isset($rule['item_type']) && $product->item_type !== $rule['item_type']) {
                    $matches = false;
                }
                if (isset($rule['department_code']) && $col->department_id && $product->department_id !== $col->department_id) {
                    $matches = false;
                }
                if ($matches && !in_array($col->id, $collectionIds)) {
                    $collectionIds[] = $col->id;
                }
            }
            if (!empty($collectionIds)) {
                $product->collections()->sync($collectionIds);
            }

            // 4. Save Custom Dynamic Fields
            if (!empty($validated['custom_fields'])) {
                foreach ($validated['custom_fields'] as $fieldDefId => $fieldVal) {
                    if ($fieldVal !== null && $fieldVal !== '') {
                        CustomFieldValue::updateOrCreate(
                            ['product_id' => $product->id, 'custom_field_definition_id' => $fieldDefId],
                            ['value' => is_array($fieldVal) ? json_encode($fieldVal) : (string) $fieldVal]
                        );
                    }
                }
            }

            // 5. Authorized Opening Stock Transaction (strictly through inventory ledger)
            if (!empty($validated['opening_warehouse_id']) && !empty($validated['opening_quantity']) && $validated['opening_quantity'] > 0) {
                $whId = $validated['opening_warehouse_id'];
                $qty = (float) $validated['opening_quantity'];

                $inv = Inventory::firstOrCreate(
                    ['warehouse_id' => $whId, 'product_id' => $product->id],
                    ['quantity' => 0]
                );
                $oldQty = $inv->quantity;
                $inv->increment('quantity', $qty);

                InventoryTransaction::create([
                    'warehouse_id' => $whId,
                    'product_id' => $product->id,
                    'user_id' => auth()->id() ?? 1,
                    'transaction_type' => 'adjustment',
                    'quantity' => $qty,
                    'unit_cost' => $product->cost_price,
                    'reference_type' => 'opening_balance',
                    'reference_id' => $product->id,
                    'reference_no' => 'OB-' . $product->sku,
                    'notes' => 'Initial authorized opening balance on item master registration',
                ]);
            }
        });

        return redirect()->route('admin.items.index')->with('success', 'New Item successfully registered into Item Master and distributed across modules.');
    }

    /**
     * Categories Management
     */
    public function categories()
    {
        $categories = Category::with(['department', 'parent', 'children', 'products'])
            ->withCount('products', 'children')
            ->orderBy('name')
            ->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $units = MeasurementUnit::where('is_active', true)->orderBy('name')->get();

        return view('admin.categories.index', compact('categories', 'departments', 'units'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:30|unique:categories,code',
            'department_id' => 'required|exists:departments,id',
            'parent_id' => 'nullable|exists:categories,id',
            'item_type' => 'required|string|max:50',
            'default_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'track_stock' => 'boolean',
            'track_roll' => 'boolean',
            'track_batch' => 'boolean',
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(3),
            'code' => strtoupper($validated['code']),
            'department_id' => $validated['department_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'item_type' => $validated['item_type'],
            'default_unit' => $validated['default_unit'],
            'description' => $validated['description'] ?? null,
            'track_stock' => $request->boolean('track_stock', true),
            'track_roll' => $request->boolean('track_roll', false),
            'track_batch' => $request->boolean('track_batch', false),
            'is_active' => true,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'New Category / Subcategory created successfully!');
    }

    /**
     * Collections Management
     */
    public function collections()
    {
        $collections = ItemCollection::with(['department'])->withCount('products')->orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.collections.index', compact('collections', 'departments'));
    }

    public function storeCollection(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:20',
            'icon' => 'nullable|string|max:50',
            'rule_item_type' => 'nullable|string',
        ]);

        $ruleCriteria = null;
        if (!empty($validated['rule_item_type'])) {
            $ruleCriteria = ['item_type' => $validated['rule_item_type']];
        }

        ItemCollection::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(3),
            'department_id' => $validated['department_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? '#3478F6',
            'icon' => $validated['icon'] ?? 'layers',
            'rule_criteria' => $ruleCriteria,
            'is_active' => true,
        ]);

        return redirect()->route('admin.collections.index')->with('success', 'Collection registered successfully!');
    }

    /**
     * Custom Field Builder Management
     */
    public function customFields()
    {
        $fields = CustomFieldDefinition::with(['department', 'category'])->orderBy('sort_order')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('admin.custom-fields.index', compact('fields', 'departments', 'categories'));
    }

    public function storeCustomField(Request $request)
    {
        $validated = $request->validate([
            'field_name' => 'required|string|max:100',
            'field_key' => 'required|string|max:100|unique:custom_field_definitions,field_key',
            'field_type' => 'required|string|in:text,number,decimal,select,multi_select,date,boolean,color',
            'department_id' => 'nullable|exists:departments,id',
            'category_id' => 'nullable|exists:categories,id',
            'options_csv' => 'nullable|string',
            'placeholder' => 'nullable|string',
            'is_required' => 'boolean',
        ]);

        $options = null;
        if (in_array($validated['field_type'], ['select', 'multi_select']) && !empty($validated['options_csv'])) {
            $options = array_map('trim', explode(',', $validated['options_csv']));
        }

        CustomFieldDefinition::create([
            'field_name' => $validated['field_name'],
            'field_key' => Str::slug($validated['field_key'], '_'),
            'field_type' => $validated['field_type'],
            'department_id' => $validated['department_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'options' => $options,
            'placeholder' => $validated['placeholder'] ?? null,
            'is_required' => $request->boolean('is_required', false),
            'is_active' => true,
        ]);

        return redirect()->route('admin.custom-fields.index')->with('success', 'Custom field definition created!');
    }
}
