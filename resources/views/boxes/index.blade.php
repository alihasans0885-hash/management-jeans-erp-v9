<x-app-layout>
    <x-slot name="title">Box & Carton Management - Jeans ERP</x-slot>
    <x-slot name="headerTitle">Relational Box & Carton Accessories Inventory</x-slot>

    <div x-data="{
        selectedBox: null,
        boxModal: false,
        viewBox(box) {
            this.selectedBox = box;
            this.boxModal = true;
        }
    }">
        <!-- Top KPI Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Boxes / Cartons</span>
                    <h3 class="text-2xl font-black text-[#1B2B45] mt-1">{{ number_format($metrics['total_boxes']) }}</h3>
                    <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Serialized container barcodes</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                    <i data-lucide="box" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Accessories in Boxes</span>
                    <h3 class="text-2xl font-black text-[#16A36A] mt-1">{{ number_format($metrics['total_items_in_boxes']) }}</h3>
                    <span class="text-[11px] text-[#16A36A] font-semibold mt-0.5 inline-block">Packaged trims & accessories</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#16A36A]">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Stored & Sealed</span>
                    <h3 class="text-2xl font-black text-[#3478F6] mt-1">{{ number_format($metrics['stored_boxes']) }}</h3>
                    <span class="text-[11px] text-[#3478F6] font-semibold mt-0.5 inline-block">Ready in store racks</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                    <i data-lucide="package-check" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Issued / Consumed</span>
                    <h3 class="text-2xl font-black text-[#E7A33E] mt-1">{{ number_format($metrics['consumed_boxes']) }}</h3>
                    <span class="text-[11px] text-[#E7A33E] font-semibold mt-0.5 inline-block">Transferred to production floor</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-[#E7A33E]">
                    <i data-lucide="archive" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Filter & Action Bar -->
        <div class="bg-white rounded-xl p-4 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6">
            <form method="GET" action="{{ route('boxes.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto flex-1">
                    <div class="relative flex-1 max-w-sm">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Box Code, Barcode, Name..."
                               class="w-full pl-8 pr-3.5 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                    </div>

                    <select name="type" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                        <option value="">All Box Types</option>
                        <option value="accessory_box" {{ request('type') === 'accessory_box' ? 'selected' : '' }}>Accessory Box</option>
                        <option value="trims_box" {{ request('type') === 'trims_box' ? 'selected' : '' }}>Trims Box</option>
                        <option value="carton" {{ request('type') === 'carton' ? 'selected' : '' }}>Master Carton</option>
                    </select>

                    <select name="warehouse" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                        <option value="">All Warehouses</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}" {{ request('warehouse') == $wh->id ? 'selected' : '' }}>{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('scanner.index') }}" class="px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="scan-barcode" class="w-3.5 h-3.5"></i>
                        <span>Scan Box Barcode</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Boxes Table -->
        <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F4F7FB]/70 border-b border-[#E5EAF1] text-[11px] uppercase tracking-wider text-[#738198] font-bold">
                            <th class="py-3 px-4">Box ID & Barcode</th>
                            <th class="py-3 px-4">Box Name & Container Type</th>
                            <th class="py-3 px-4">Warehouse Location</th>
                            <th class="py-3 px-4 text-center">Items Content Count</th>
                            <th class="py-3 px-4 text-center">Total Quantity</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                        @forelse($boxes as $box)
                            @php
                                $boxData = [
                                    'id' => $box->id,
                                    'code' => $box->box_code,
                                    'barcode' => $box->barcode,
                                    'name' => $box->box_name,
                                    'type' => ucwords(str_replace('_', ' ', $box->box_type)),
                                    'warehouse' => $box->warehouse?->name,
                                    'total_items' => $box->total_items,
                                    'total_quantity' => (float)$box->total_quantity,
                                    'items' => $box->items->map(fn($bi) => [
                                        'name' => $bi->product?->name,
                                        'sku' => $bi->product?->sku,
                                        'quantity' => (float)$bi->quantity,
                                        'unit' => $bi->unit,
                                        'cost' => (float)$bi->unit_cost,
                                    ]),
                                ];
                            @endphp
                            <tr class="hover:bg-[#F4F7FB]/50 transition group">
                                <td class="py-3 px-4">
                                    <span class="font-mono font-bold text-[#3478F6]">{{ $box->box_code }}</span>
                                    <span class="block font-mono text-[10px] text-[#738198]">{{ $box->barcode }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-[#1B2B45]">{{ $box->box_name }}</div>
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-[#F4F7FB] text-[#738198] border border-[#E5EAF1] mt-0.5">
                                        {{ str_replace('_', ' ', $box->box_type) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-[#738198] font-medium">
                                    {{ $box->warehouse?->name ?? 'Central Store' }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button type="button" @click='viewBox(@json($boxData))'
                                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#3478F6] border border-blue-200 hover:bg-blue-100 transition">
                                        {{ $box->items->count() }} Distinct Items
                                    </button>
                                </td>
                                <td class="py-3 px-4 text-center font-black text-sm text-[#1B2B45]">
                                    {{ number_format($box->total_quantity) }} <span class="text-[10px] font-bold text-[#738198]">pcs</span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($box->status === 'stored')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20">Stored & Sealed</span>
                                    @elseif($box->status === 'partially_issued')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7A33E]/10 text-[#E7A33E] border border-[#E7A33E]/20">Partially Issued</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-[#738198]">Consumed</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" @click='viewBox(@json($boxData))'
                                                class="px-2.5 py-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#1B2B45] font-bold text-[10px] transition inline-flex items-center gap-1 shadow-2xs">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#3478F6]"></i>
                                            <span>Contents</span>
                                        </button>
                                        <a href="{{ route('barcodes.print', ['target_type' => 'box', 'target_id' => $box->id, 'size' => '70x50', 'copies' => 1]) }}"
                                           target="_blank"
                                           class="p-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#738198] transition shadow-2xs" title="Print Box Barcode">
                                            <i data-lucide="printer" class="w-3.5 h-3.5 text-[#3478F6]"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-[#738198]">
                                    <i data-lucide="box" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                    <p class="text-sm font-bold text-[#1B2B45]">No boxes found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($boxes->hasPages())
                <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/30">
                    {{ $boxes->links() }}
                </div>
            @endif
        </div>

        <!-- RELATIONAL BOX CONTENTS MODAL -->
        <div x-show="boxModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-xl w-full p-6 shadow-2xl border border-[#E5EAF1]" @click.away="boxModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-[#E5EAF1] mb-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#3478F6]">Box Contents Manifest</span>
                        <h3 class="text-base font-black text-[#1B2B45] flex items-center gap-2">
                            <span x-text="selectedBox?.name"></span>
                            <span class="text-xs font-mono text-[#738198]" x-text="'(' + selectedBox?.code + ')'"></span>
                        </h3>
                    </div>
                    <button type="button" @click="boxModal = false" class="text-[#738198] hover:text-[#1B2B45]"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="p-3 rounded-lg bg-[#F4F7FB] border border-[#E5EAF1] flex justify-between items-center text-[#738198]">
                        <span>Container Barcode: <strong class="font-mono text-[#1B2B45]" x-text="selectedBox?.barcode"></strong></span>
                        <span>Total Units: <strong class="text-[#1B2B45]" x-text="selectedBox?.total_quantity + ' pcs'"></strong></span>
                    </div>

                    <div class="border border-[#E5EAF1] rounded-lg overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-[#F4F7FB]/70 text-[10px] uppercase font-bold text-[#738198] border-b border-[#E5EAF1]">
                                <tr>
                                    <th class="py-2.5 px-3">Item / SKU</th>
                                    <th class="py-2.5 px-3 text-center">Unit</th>
                                    <th class="py-2.5 px-3 text-right">Quantity</th>
                                    <th class="py-2.5 px-3 text-right">Unit Cost</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                                <template x-for="item in selectedBox?.items" :key="item.sku">
                                    <tr>
                                        <td class="py-2.5 px-3">
                                            <div class="font-bold text-[#1B2B45]" x-text="item.name"></div>
                                            <div class="font-mono text-[10px] text-[#738198]" x-text="item.sku"></div>
                                        </td>
                                        <td class="py-2.5 px-3 text-center text-[#738198]" x-text="item.unit"></td>
                                        <td class="py-2.5 px-3 text-right font-black text-[#1B2B45]" x-text="item.quantity"></td>
                                        <td class="py-2.5 px-3 text-right font-mono" x-text="'$' + item.cost.toFixed(2)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="boxModal = false" class="px-4 py-2 rounded-lg border border-[#E5EAF1] text-[#738198] font-bold">Close Manifest</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
