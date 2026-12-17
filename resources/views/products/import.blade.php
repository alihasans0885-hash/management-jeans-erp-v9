<x-app-layout>
    <x-slot name="title">Bulk Import Products &amp; Stock</x-slot>
    <x-slot name="headerTitle">Bulk Product &amp; Opening Stock Import (CSV)</x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Products</span>
            </a>
            <a href="{{ route('products.import.template') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#DEE4EE] text-xs font-bold text-[#254B85] hover:bg-slate-50 shadow-2xs">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Download Sample CSV Template</span>
            </a>
        </div>

        <form action="{{ route('products.import.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#DEE4EE] p-6 sm:p-8 shadow-xs space-y-5">
            @csrf
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-extrabold text-[#172A4A]">Upload CSV File</h3>
                <p class="text-xs text-[#5B6B85] mt-0.5">Import hundreds of fabrics, trims, or finished jeans at once. Existing SKUs are updated automatically; new SKUs get auto-generated QR &amp; barcodes.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Default Category (if blank in CSV) *</label>
                    <select name="default_category_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Target Warehouse for Opening Stock</label>
                    <select name="warehouse_id" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        <option value="">Skip opening stock</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="p-6 border-2 border-dashed border-[#CBD5E1] rounded-2xl bg-[#F8FAFC] text-center space-y-2">
                <i data-lucide="file-spreadsheet" class="w-8 h-8 text-[#254B85] mx-auto"></i>
                <label class="block text-xs font-bold text-[#172A4A]">Select CSV File (.csv / .txt, max 5MB) *</label>
                <input type="file" name="csv_file" accept=".csv,.txt" required class="mx-auto block text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#254B85] file:text-white hover:file:bg-[#1B3A6B]">
            </div>

            <div class="bg-[#F4F7FB] p-4 rounded-xl border border-[#DEE4EE] text-[11px] text-[#5B6B85]">
                <strong class="text-[#172A4A] block mb-1">Supported CSV Columns:</strong>
                <code class="font-mono text-[10px]">name, sku, barcode, category, product_type, color, size, gsm, unit, cost_price, selling_price, reorder_level, opening_stock</code>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#254B85] hover:bg-[#1B3A6B] text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    <span>Run Bulk Import</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
