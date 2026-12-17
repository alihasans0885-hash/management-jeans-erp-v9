<x-app-layout>
    <x-slot name="title">BOM {{ $bom->bom_no }} - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Bill of Materials Specification</x-slot>

    @php
        $matCost = $bom->items->sum('total_cost');
        $batchTotal = $matCost + $bom->labor_cost + $bom->overhead_cost;
        $unitCost = $bom->batch_size > 0 ? $batchTotal / $bom->batch_size : 0;
    @endphp

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-[#635BFF] flex items-center justify-center font-bold text-lg shadow-sm border border-indigo-100">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $bom->name }}</h2>
                    <span class="px-2 py-0.5 rounded-full text-xs font-mono font-bold bg-indigo-50 text-[#635BFF]">v{{ $bom->version }}</span>
                    @if($bom->is_active)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Active Recipe</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 font-mono">BOM Code: {{ $bom->bom_no }} | Finished Good: {{ $bom->product->name }} ({{ $bom->product->sku }})</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('boms.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                All BOMs
            </a>
            <a href="{{ route('production.create') }}?bom_id={{ $bom->id }}" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-2 shadow-sm">
                <i data-lucide="play" class="w-4 h-4"></i>
                <span>Launch Work Order</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Cards for Cost Rollup -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Batch Size</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ number_format($bom->batch_size) }} <span class="text-xs font-bold text-slate-400">{{ $bom->product->unit ?? 'Units' }}</span></h3>
            <span class="text-[10px] text-slate-500">Standard batch output yield</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Direct Raw Materials</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($matCost, 2) }}</h3>
            <span class="text-[10px] text-slate-500">{{ $bom->items->count() }} active ingredients</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Labor & Overhead</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($bom->labor_cost + $bom->overhead_cost, 2) }}</h3>
            <span class="text-[10px] text-slate-500">Labor: ${{ number_format($bom->labor_cost,2) }} | Ovh: ${{ number_format($bom->overhead_cost,2) }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Finished Good Unit Cost</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($unitCost, 2) }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Standard production cost per unit</span>
        </div>
    </div>

    <!-- Components Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden mb-6">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <h4 class="text-sm font-bold text-slate-800">Raw Material Formulation Breakdown (Per Batch of {{ number_format($bom->batch_size) }} Units)</h4>
            <span class="text-xs font-bold text-[#635BFF] bg-indigo-50 px-2.5 py-1 rounded-lg">
                Total Material: <span x-text="currencySymbol">$</span>{{ number_format($matCost, 2) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Component Item</th>
                        <th class="py-3 px-4">Type</th>
                        <th class="py-3 px-4 text-center">Standard Qty</th>
                        <th class="py-3 px-4 text-center">Unit</th>
                        <th class="py-3 px-4 text-center">Wastage %</th>
                        <th class="py-3 px-4 text-right">Unit Price</th>
                        <th class="py-3 px-4 text-right">Line Total</th>
                        <th class="py-3 px-4 text-right">% of Material</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2]">
                    @foreach($bom->items as $item)
                        @php
                            $pct = $matCost > 0 ? ($item->total_cost / $matCost) * 100 : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $item->product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $item->product->sku }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 uppercase">
                                    {{ str_replace('_', ' ', $item->product->product_type ?? 'raw_material') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900">
                                {{ number_format($item->quantity, 3) }}
                            </td>
                            <td class="py-3 px-4 text-center text-slate-600 font-medium">
                                {{ $item->unit }}
                            </td>
                            <td class="py-3 px-4 text-center text-slate-500 font-mono">
                                {{ $item->wastage_percent > 0 ? $item->wastage_percent . '%' : '-' }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-medium text-slate-700">
                                <span x-text="currencySymbol">$</span>{{ number_format($item->unit_cost, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                <span x-text="currencySymbol">$</span>{{ number_format($item->total_cost, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="font-bold text-slate-600">{{ number_format($pct, 1) }}%</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Production History executed with this BOM -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <h4 class="text-sm font-bold text-slate-800">Production Work Orders Executed with this BOM</h4>
            <a href="{{ route('production.create') }}?bom_id={{ $bom->id }}" class="text-xs font-bold text-[#635BFF] hover:underline flex items-center gap-1">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Launch New Batch</span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-2.5 px-4">Order #</th>
                        <th class="py-2.5 px-4">Target Qty</th>
                        <th class="py-2.5 px-4">Produced Qty</th>
                        <th class="py-2.5 px-4">Status</th>
                        <th class="py-2.5 px-4">Date</th>
                        <th class="py-2.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2]">
                    @forelse($bom->productionOrders as $po)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-2.5 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('production.show', $po->id) }}" class="hover:underline">{{ $po->order_no }}</a>
                            </td>
                            <td class="py-2.5 px-4 font-bold">{{ number_format($po->target_quantity) }}</td>
                            <td class="py-2.5 px-4 font-bold text-emerald-600">{{ number_format($po->produced_quantity) }}</td>
                            <td class="py-2.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $po->status === 'completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ str_replace('_', ' ', $po->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-4 text-slate-500">{{ $po->created_at->format('M d, Y') }}</td>
                            <td class="py-2.5 px-4 text-right">
                                <a href="{{ route('production.show', $po->id) }}" class="text-[#635BFF] font-bold hover:underline">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">
                                No production work orders run with this formulation yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>