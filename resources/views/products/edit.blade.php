<x-app-layout>
    <x-slot name="title">Edit Product</x-slot>
    <x-slot name="headerTitle">Modify Product #{{ $product->sku }}</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Catalog</span>
            </a>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Edit Catalog Product</h3>
                <p class="text-xs text-slate-500">Update pricing, SKU and inventory threshold triggers.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ $product->name }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#3B82F6] bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SKU Code *</label>
                    <input type="text" name="sku" value="{{ $product->sku }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#3B82F6] bg-slate-50 uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Barcode (UPC / EAN)</label>
                    <input type="text" name="barcode" value="{{ $product->barcode }}"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#3B82F6] bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Brand</label>
                    <select name="brand_id" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        <option value="">No Brand</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Cost Price ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ $product->cost_price }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Selling Price ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ $product->selling_price }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 font-bold text-[#635BFF]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Wholesale Price ({{ $org['currency_symbol'] ?? '৳' }})</label>
                    <input type="number" step="0.01" name="wholesale_price" value="{{ $product->wholesale_price }}"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Measurement Unit</label>
                    <input type="text" name="unit" value="{{ $product->unit }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Reorder Level Alert *</label>
                    <input type="number" name="reorder_level" value="{{ $product->reorder_level }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 text-rose-600 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Minimum Stock Limit</label>
                    <input type="number" name="min_stock" value="{{ $product->min_stock }}"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50">{{ $product->description }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <button type="button" onclick="if(confirm('Archive this product?')) document.getElementById('deleteForm').submit();"
                        class="text-xs text-rose-600 font-bold hover:underline">Archive Product</button>
                <div class="flex items-center gap-3">
                    <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#3B82F6] text-white text-xs font-bold hover:bg-blue-600 transition shadow-md shadow-blue-500/30 flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Save Changes</span>
                    </button>
                </div>
            </div>
        </form>

        <form id="deleteForm" action="{{ route('products.destroy', $product->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-app-layout>
