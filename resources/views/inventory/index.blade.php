<x-app-layout>
    <x-slot name="title">Stock & Inventory Valuation - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Industrial Inventory & Warehouse Valuation Matrix</x-slot>

    <!-- Valuation Breakdown Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @foreach ($warehouseValuations as $wh)
            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] hover:border-[#3478F6]/30 transition group">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                            <i data-lucide="warehouse" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-bold text-[#1B2B45] group-hover:text-[#3478F6] transition">{{ $wh->name }}</span>
                    </div>
                    @if ($wh->is_default)
                        <span class="text-[9px] font-bold bg-blue-50 text-[#3478F6] border border-blue-200 px-2 py-0.5 rounded-full uppercase tracking-wider">Primary Store</span>
                    @endif
                </div>
                <div class="flex items-baseline justify-between mt-3 pt-2.5 border-t border-[#E5EAF1]">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#738198] tracking-wider block">Total Asset Value</span>
                        <span class="text-xl font-black text-[#1B2B45]"><span x-text="currencySymbol">$</span>{{ number_format($wh->total_valuation, 2) }}</span>
                    </div>
                    <span class="text-xs font-bold text-[#738198] bg-[#F4F7FB] px-2 py-1 rounded-md border border-[#E5EAF1]">{{ number_format($wh->total_units) }} units</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-xl p-4 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6" x-data="{ adjustModal: false }">
        <form method="GET" action="{{ route('inventory.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search SKU, raw material, finished good..."
                           class="w-full pl-8 pr-3.5 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                </div>
                <select name="warehouse" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Warehouses</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" {{ request('warehouse') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                    @endforeach
                </select>
                <select name="filter" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Inventory Levels</option>
                    <option value="low_stock" {{ request('filter') === 'low_stock' ? 'selected' : '' }}>Low Stock Alerts</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('transfers.create') }}" class="px-3.5 py-1.5 rounded-lg border border-[#E5EAF1] bg-white text-xs font-bold text-[#1B2B45] hover:bg-[#F4F7FB] transition flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="arrow-left-right" class="w-3.5 h-3.5 text-[#3478F6]"></i>
                    <span>Transfer Stock</span>
                </a>
                <button type="button" @click="adjustModal = true" class="px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                    <span>Stock Adjustment</span>
                </button>
            </div>
        </form>

        <!-- STOCK ADJUSTMENT MODAL -->
        <div x-show="adjustModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl border border-[#E5EAF1]" @click.away="adjustModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-[#E5EAF1] mb-4">
                    <h3 class="text-sm font-bold text-[#1B2B45] flex items-center gap-2">
                        <i data-lucide="sliders" class="w-4 h-4 text-[#3478F6]"></i>
                        <span>Manual Stock Adjustment</span>
                    </h3>
                    <button type="button" @click="adjustModal = false" class="text-[#738198] hover:text-[#1B2B45]"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form action="{{ route('inventory.adjust') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Target Product</label>
                        <select name="product_id" required class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-[#1B2B45]">
                            @foreach ($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-[#1B2B45] mb-1">Target Warehouse</label>
                            <select name="warehouse_id" required class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-[#1B2B45]">
                                @foreach ($warehouses as $wh)
                                    <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-[#1B2B45] mb-1">Adjustment Type</label>
                            <select name="type" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-[#1B2B45] font-bold">
                                <option value="adjustment_add" class="text-emerald-600">+ Increase Stock</option>
                                <option value="adjustment_sub" class="text-rose-600">- Decrease Stock (Loss/Damaged)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Quantity Adjustment</label>
                        <input type="number" step="1" min="1" name="quantity" required placeholder="Units count"
                               class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-[#1B2B45] font-bold text-sm">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Reason / Audit Notes *</label>
                        <textarea name="notes" rows="2" required placeholder="Cycle count variance, damaged transit, warranty return..."
                                  class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-[#1B2B45]"></textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="adjustModal = false" class="px-4 py-2 rounded-lg border border-[#E5EAF1] text-[#738198] font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#3478F6] text-white font-bold hover:bg-blue-600 transition shadow-xs">Confirm Adjustment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Inventory Data Table -->
    <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-[#F4F7FB]/70 text-[#738198] text-[11px] font-bold uppercase tracking-wider border-b border-[#E5EAF1]">
                    <tr>
                        <th class="py-3 px-4">Product Name</th>
                        <th class="py-3 px-4">SKU Code</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4 text-right">Cost Price</th>
                        <th class="py-3 px-4 text-center">Available Stock</th>
                        <th class="py-3 px-4 text-center">Reorder Level</th>
                        <th class="py-3 px-4 text-right">Asset Valuation</th>
                        <th class="py-3 px-4 text-center">Health Status</th>
                        <th class="py-3 px-4 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                    @forelse ($products as $p)
                        @php
                            $stock = $p->total_stock;
                            $valuation = $stock * $p->cost_price;
                            $isLow = $stock <= $p->reorder_level;
                            $isCritical = $stock <= ($p->reorder_level / 2);
                        @endphp
                        <tr class="hover:bg-[#F4F7FB]/50 transition group">
                            <td class="py-3 px-4 font-bold text-[#1B2B45]">
                                <a href="{{ route('products.edit', $p->id) }}" class="group-hover:text-[#3478F6] transition">{{ $p->name }}</a>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-[#738198]">{{ $p->sku }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-[#F4F7FB] text-[#1B2B45] border border-[#E5EAF1]">
                                    {{ $p->category->name ?? 'General' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right text-[#738198]"><span x-text="currencySymbol">$</span>{{ number_format($p->cost_price, 2) }}</td>
                            <td class="py-3 px-4 text-center font-bold text-[#1B2B45]">
                                {{ (int)$stock }} {{ $p->unit }}
                            </td>
                            <td class="py-3 px-4 text-center text-[#738198] font-mono">{{ $p->reorder_level }}</td>
                            <td class="py-3 px-4 text-right font-black text-[#1B2B45]"><span x-text="currencySymbol">$</span>{{ number_format($valuation, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($isCritical)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-[#E5484D] border border-rose-200">Critical</span>
                                @elseif($isLow)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-[#E7A33E] border border-amber-200">Low Stock</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20">Optimal</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('purchases.create', ['product_id' => $p->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-[#3478F6] hover:bg-[#3478F6] hover:text-white text-[10px] font-bold transition shadow-2xs border border-blue-200">
                                    <i data-lucide="shopping-cart" class="w-3 h-3"></i>
                                    <span>PO Reorder</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-[#738198]">
                                <i data-lucide="package" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                <p class="text-sm font-bold text-[#1B2B45]">No inventory items found.</p>
                                <p class="text-xs text-[#738198] mt-1 mb-3">Add items to catalog or record an initial GRN receiving entry.</p>
                                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition shadow-xs">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Create Item</span>
                                </a>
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
