<x-app-layout>
    <x-slot name="title">Jeans Item Master & Accessories - JMCL ERP</x-slot>
    <x-slot name="headerTitle">Jeans Manufacturing Item Master & Accessories Catalog</x-slot>

    <!-- Top Action Bar -->
    <div class="bg-white rounded-xl p-4 shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] border border-[#E5EAF1] mb-6">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Jeans Item, SKU, Barcode, Shade..."
                           class="w-full pl-8 pr-3.5 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                </div>

                <select name="category" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Categories (14 Groups)</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('scanner.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB] hover:bg-white text-xs font-bold text-[#1B2B45] transition flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="scan-barcode" class="w-3.5 h-3.5 text-[#3478F6]"></i>
                    <span>Scanner Hub</span>
                </a>
                <a href="{{ route('barcodes.labels') }}" class="px-3.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-white text-xs font-bold text-[#1B2B45] hover:bg-[#F4F7FB] transition flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-[#16A36A]"></i>
                    <span>Label Studio</span>
                </a>
                <a href="{{ route('products.import') }}" class="px-3.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-white text-xs font-bold text-[#254B85] hover:bg-[#F4F7FB] transition flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                    <span>Bulk CSV Import</span>
                </a>
                <a href="{{ route('products.create') }}" class="px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Item</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Products Data Table -->
    <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-[#F4F7FB]/70 text-[#738198] text-[11px] font-bold uppercase tracking-wider border-b border-[#E5EAF1]">
                    <tr>
                        <th class="py-3 px-4">Item Name & SKU</th>
                        <th class="py-3 px-4">Category & Subcategory</th>
                        <th class="py-3 px-4">Jeans Specifications</th>
                        <th class="py-3 px-4">Storage Bin</th>
                        <th class="py-3 px-4 text-right">Cost Price</th>
                        <th class="py-3 px-4 text-right">Selling Price</th>
                        <th class="py-3 px-4 text-center">Available Stock</th>
                        <th class="py-3 px-4 text-center">Reorder Limit</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                    @forelse ($products as $p)
                        @php
                            $stock = $p->total_stock;
                            $isLow = $stock <= $p->reorder_level;
                            $isCritical = $stock <= ($p->reorder_level / 2);
                        @endphp
                        <tr class="hover:bg-[#F4F7FB]/50 transition group">
                            <td class="py-3 px-4">
                                <a href="{{ route('products.edit', $p->id) }}" class="font-bold text-[#1B2B45] group-hover:text-[#3478F6] transition block">
                                    {{ $p->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-0.5 font-mono text-[10px] text-[#738198]">
                                    <span class="font-bold text-[#3478F6]">{{ $p->sku }}</span>
                                    @if ($p->barcode)
                                        <span>&bull; {{ $p->barcode }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#F4F7FB] text-[#1B2B45] border border-[#E5EAF1]">
                                    {{ $p->category->name ?? 'General' }}
                                </span>
                                @if($p->subcategory)
                                    <span class="block text-[10px] text-[#738198] mt-0.5">{{ $p->subcategory }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-[11px] text-[#1B2B45] font-semibold">{{ $p->color ?? 'Standard' }} {{ $p->size ? '• ' . $p->size : '' }}</div>
                                <div class="text-[10px] text-[#738198]">{{ $p->gsm ?? '' }} {{ $p->width ? '• ' . $p->width : '' }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono text-[10px] text-[#738198]">
                                @if($p->rack || $p->shelf || $p->bin)
                                    <div>{{ $p->rack ?? '' }} {{ $p->shelf ? '• ' . $p->shelf : '' }}</div>
                                    <div>{{ $p->bin ?? '' }}</div>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right text-[#738198] font-mono"><span x-text="currencySymbol">$</span>{{ number_format($p->cost_price, 2) }}</td>
                            <td class="py-3 px-4 text-right font-black text-[#1B2B45] font-mono"><span x-text="currencySymbol">$</span>{{ number_format($p->selling_price, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                    {{ $isCritical ? 'bg-rose-50 text-[#E5484D] border border-rose-200' : ($isLow ? 'bg-amber-50 text-[#E7A33E] border border-amber-200' : 'bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20') }}">
                                    {{ (int)$stock }} {{ $p->unit }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-[#738198] font-mono">{{ $p->reorder_level }}</td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('barcodes.print', ['target_type' => 'product', 'target_id' => $p->id, 'size' => '50x30', 'copies' => 1]) }}"
                                       target="_blank" title="Print Barcode Label"
                                       class="p-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#738198] hover:text-[#3478F6] transition shadow-2xs">
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <a href="{{ route('purchases.create', ['product_id' => $p->id]) }}" title="Reorder PO"
                                       class="p-1 rounded-lg border border-[#E5EAF1] hover:bg-amber-50 text-[#E7A33E] transition shadow-2xs">
                                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $p->id) }}" title="Edit Item"
                                       class="p-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45] transition shadow-2xs">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-[#738198]">
                                <i data-lucide="layers" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                <p class="text-sm font-bold text-[#1B2B45]">No jeans manufacturing items found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/30">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
