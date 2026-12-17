@extends('layouts.app')

@section('title', 'Register New Item & Accessory - JMCL ERP')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.items.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Register New Item & Accessory</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Add products, trims, fabrics, chemicals, or machine spares into the central database Item Master.</p>
        </div>
    </div>

    <!-- Registration Form -->
    <form action="{{ route('admin.items.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Section 1: Department & Core Classification -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                1. Department & Taxonomy
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Department *</label>
                    <select name="department_id" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Category *</label>
                    <select name="category_id" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <optgroup label="{{ $cat->name }}">
                            <option value="{{ $cat->id }}">{{ $cat->name }} (Main)</option>
                            @foreach($cat->children as $sub)
                            <option value="{{ $sub->id }}">&nbsp;&nbsp;&bull; {{ $sub->name }}</option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Item Type *</label>
                    <select name="item_type" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="raw_material">Raw Material (Fabric/Interlining)</option>
                        <option value="accessory" selected>Accessory / Trim (Zipper/Button/Rivet)</option>
                        <option value="chemical">Chemical / Washing Auxiliary</option>
                        <option value="spare_part">Machine Spare Part / Bearing</option>
                        <option value="consumable">Consumable / Needle / Chalk</option>
                        <option value="packaging">Packaging Material / Carton / Poly</option>
                        <option value="product">Finished Garment (Jeans)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Item Identification & Specifications -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                2. Item Details & Identifiers
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Item Name *</label>
                    <input type="text" name="name" required placeholder="e.g. #5 Antique Brass Jeans Zipper 16cm YKK" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Item Code / SKU (Leave blank for Auto-SKU)</label>
                    <input type="text" name="custom_sku" placeholder="Auto-generated e.g. STORE-ZIP-00042" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Barcode (Leave blank for Auto-Barcode)</label>
                    <input type="text" name="custom_barcode" placeholder="Auto-generated EAN-13 code" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Measurement Unit *</label>
                    <select name="unit" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($units as $u)
                        <option value="{{ $u->code }}">{{ $u->name }} ({{ $u->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Brand / Manufacturer</label>
                    <select name="brand_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select Brand</option>
                        @foreach($brands as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Unit Cost Price ($) *</label>
                    <input type="number" step="0.0001" name="cost_price" required placeholder="0.00" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Selling Price ($)</label>
                    <input type="number" step="0.0001" name="selling_price" placeholder="0.00" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Stock Tracking Model</label>
                    <select name="stock_tracking_type" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="track_stock">Standard Physical Inventory</option>
                        <option value="roll">Roll Tracking (Fabric Rolls)</option>
                        <option value="batch">Batch / Lot Tracking (Chemicals)</option>
                        <option value="consumable">Consumable Floor Supply</option>
                        <option value="asset">Capitalized Plant Asset</option>
                        <option value="non_stock">Non-Stock Service Item</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Reorder Minimum Threshold</label>
                    <input type="number" name="reorder_level" value="10" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- Section 3: Storage Location & Collections -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                3. Warehouse Location & Item Collections
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Storage Rack</label>
                    <input type="text" name="storage_rack" placeholder="Rack R-04" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Storage Shelf</label>
                    <input type="text" name="storage_shelf" placeholder="Shelf S-02" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Storage Bin</label>
                    <input type="text" name="storage_bin" placeholder="Bin B-18" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Assign to Collections</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-slate-50 border border-slate-200 rounded-lg">
                    @foreach($collections as $col)
                    <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="collection_ids[]" value="{{ $col->id }}" class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $col->color }}"></span>
                        {{ $col->name }}
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Section 4: Optional Opening Stock Registration -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                4. Initial Opening Balance (Optional Ledger Entry)
            </h3>
            <p class="text-xs text-slate-500">If initial stock is specified, an official Opening Balance transaction will be registered in the inventory ledger.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Destination Warehouse</label>
                    <select name="opening_warehouse_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">No opening stock</option>
                        @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Opening Quantity</label>
                    <input type="number" step="0.001" name="opening_quantity" placeholder="0" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.items.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-md transition">
                Register Item in Master Catalog
            </button>
        </div>
    </form>
</div>
@endsection
