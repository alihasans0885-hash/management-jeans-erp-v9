<x-app-layout>
    <x-slot name="title">Add New Product</x-slot>
    <x-slot name="headerTitle">Add New Product to Catalog</x-slot>
    @php $cur = $org['currency_symbol'] ?? '৳'; @endphp

    <div class="max-w-4xl mx-auto" x-data="{
        sku: @js(old('sku', '')),
        barcode: @js(old('barcode', '')),
        autoSku() {
            const rand = Math.floor(1000 + Math.random() * 9000);
            this.sku = 'JNS-' + rand;
        },
        autoBarcode() {
            this.barcode = '890' + Math.floor(100000000 + Math.random() * 899999999);
            this.$nextTick(() => this.renderQr());
        },
        renderQr() {
            const box = document.getElementById('prod-qr-preview');
            if (box && window.QRCode) {
                box.innerHTML = '';
                const code = this.barcode || this.sku || 'JMCL-ITEM';
                new QRCode(box, { text: code, width: 56, height: 56, correctLevel: QRCode.CorrectLevel.M });
            }
        }
    }" x-init="$nextTick(() => renderQr())">
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Catalog</span>
            </a>
        </div>

        <form action="{{ route('products.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#172A4A]">1. Product &amp; Jeans Specification</h3>
                    <p class="text-xs text-slate-500">Define SKU, auto-generated QR/Barcode, pricing, denim specs, and opening stock.</p>
                </div>
                <div class="flex items-center gap-2 bg-[#F4F7FB] px-3 py-2 rounded-xl border border-[#DEE4EE]">
                    <div id="prod-qr-preview" class="bg-white p-1 rounded border border-slate-200"></div>
                    <div class="text-[11px]">
                        <span class="block font-bold text-[#172A4A]">Auto QR Preview</span>
                        <span class="font-mono text-[#254B85]" x-text="barcode || sku || 'Auto-generated'"></span>
                    </div>
                </div>
            </div>

            <!-- Name & SKU -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Product / Material Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. 12.5 oz Ring Spun Stretch Denim"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#254B85] bg-slate-50">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700">SKU Code *</label>
                        <button type="button" @click="autoSku()" class="text-[11px] font-bold text-[#254B85] hover:underline">Auto-Generate</button>
                    </div>
                    <input type="text" name="sku" x-model="sku" @input="renderQr()" required placeholder="e.g. FAB-DNM-125"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#254B85] bg-slate-50 uppercase">
                </div>
            </div>

            <!-- Barcode, Category & Brand -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700">Barcode / QR Code</label>
                        <button type="button" @click="autoBarcode()" class="text-[11px] font-bold text-[#D9902F] hover:underline">Generate</button>
                    </div>
                    <input type="text" name="barcode" x-model="barcode" @input="renderQr()" placeholder="Leave blank to auto-generate"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#254B85] bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Brand</label>
                    <select name="brand_id" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        <option value="">No Brand</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id') == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Jeans Manufacturing Attributes -->
            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold text-[#172A4A] uppercase tracking-wider mb-3">2. Garment &amp; Fabric Attributes</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Item Type</label>
                        <select name="product_type" class="w-full py-2 px-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50">
                            <option value="raw_material" @selected(old('product_type') === 'raw_material')>Raw Material / Fabric</option>
                            <option value="accessory" @selected(old('product_type') === 'accessory')>Trims &amp; Accessory</option>
                            <option value="finished_good" @selected(old('product_type') === 'finished_good')>Finished Jeans</option>
                            <option value="chemical" @selected(old('product_type') === 'chemical')>Washing Chemical</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Color / Shade</label>
                        <input type="text" name="color" value="{{ old('color') }}" placeholder="e.g. Deep Indigo"
                               class="w-full py-2 px-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Size / Width</label>
                        <input type="text" name="size" value="{{ old('size') }}" placeholder="e.g. 32 / 58 in"
                               class="w-full py-2 px-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">GSM / Weight</label>
                        <input type="text" name="gsm" value="{{ old('gsm') }}" placeholder="e.g. 380 GSM"
                               class="w-full py-2 px-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50">
                    </div>
                </div>
            </div>

            <!-- Pricing Details -->
            <div class="pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold text-[#172A4A] uppercase tracking-wider mb-3">3. Pricing &amp; Inventory Thresholds</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Buying / Cost Price ({{ $cur }}) *</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price') }}" required placeholder="0.00"
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Selling Price ({{ $cur }}) *</label>
                        <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price') }}" required placeholder="0.00"
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-bold text-[#254B85] bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Wholesale Price ({{ $cur }})</label>
                        <input type="number" step="0.01" name="wholesale_price" value="{{ old('wholesale_price') }}" placeholder="0.00"
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Measurement Unit *</label>
                        <select name="unit" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                            @foreach(['Pcs', 'Yds', 'Meter', 'Kg', 'Box', 'Roll', 'Cone', 'Units'] as $u)
                                <option value="{{ $u }}" @selected(old('unit', 'Pcs') === $u)>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Reorder Level Alert *</label>
                        <input type="number" name="reorder_level" value="{{ old('reorder_level', 10) }}" required
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-bold text-rose-600 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Minimum Stock Limit</label>
                        <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}"
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                    </div>
                </div>
            </div>

            <!-- Opening Stock & Bin Location -->
            <div class="pt-4 border-t border-slate-100 bg-slate-50/70 p-4 rounded-xl border border-slate-200/80 space-y-3">
                <h4 class="text-xs font-bold text-slate-800">4. Opening Stock &amp; Store Location (Optional)</h4>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Initial Warehouse</label>
                        <select name="warehouse_id" class="w-full py-1.5 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                            <option value="">No opening stock</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}" @selected(old('warehouse_id') == $wh->id)>{{ $wh->name }} ({{ $wh->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Opening Quantity</label>
                        <input type="number" step="0.01" name="initial_stock" value="{{ old('initial_stock') }}" min="0" placeholder="0"
                               class="w-full py-1.5 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Rack / Bin</label>
                        <input type="text" name="rack" value="{{ old('rack') }}" placeholder="e.g. R-04 / B-2"
                               class="w-full py-1.5 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition shadow-sm flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Save Product &amp; Generate QR</span>
                </button>
            </div>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</x-app-layout>
