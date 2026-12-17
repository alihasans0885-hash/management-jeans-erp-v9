<x-app-layout>
    <x-slot name="title">Bill of Materials (BOM) Recipes - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Bill of Materials (BOM) & Product Formulations</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Formulations</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $boms->total() }} <span class="text-xs font-bold text-slate-400">BOMs</span></h3>
            <span class="text-[10px] text-slate-500">Standard manufacturing recipes</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Formulations</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $boms->where('is_active', true)->count() }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Approved for production floor</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Finished Products</span>
            <h3 class="text-xl font-black text-[#635BFF] mt-1">{{ $finishedGoods->count() }} <span class="text-xs font-bold text-slate-400">SKUs</span></h3>
            <span class="text-[10px] text-slate-500">Configured with Bill of Materials</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Formulation</span>
                <p class="text-xs text-slate-500 mt-0.5">Define raw materials & costs</p>
            </div>
            <a href="{{ route('boms.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Create BOM</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-[#E5EAF2] flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#635BFF] flex items-center justify-center font-bold">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800">Master Formulation Directory</h4>
                    <p class="text-xs text-slate-400">Standard batch recipes, material ratios & cost rollups</p>
                </div>
            </div>
            <a href="{{ route('boms.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New Formulation</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">BOM Code</th>
                        <th class="py-3 px-4">Finished Product</th>
                        <th class="py-3 px-4">Recipe Title / Version</th>
                        <th class="py-3 px-4 text-center">Batch Size</th>
                        <th class="py-3 px-4 text-center">Raw Items</th>
                        <th class="py-3 px-4 text-right">Est. Batch Cost</th>
                        <th class="py-3 px-4 text-right">Unit Cost</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2] text-slate-700">
                    @forelse($boms as $bom)
                        @php
                            $matCost = $bom->items->sum('total_cost');
                            $batchTotal = $matCost + $bom->labor_cost + $bom->overhead_cost;
                            $unitCost = $bom->batch_size > 0 ? $batchTotal / $bom->batch_size : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition group">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('boms.show', $bom->id) }}" class="hover:underline">
                                    {{ $bom->bom_no }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $bom->product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $bom->product->sku }} | Category: {{ $bom->product->category?->name ?? 'Finished Goods' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $bom->name }}</div>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600 font-mono">v{{ $bom->version }}</span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900">
                                {{ number_format($bom->batch_size) }} <span class="text-[10px] font-normal text-slate-400">{{ $bom->product->unit ?? 'Units' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-[#635BFF]">
                                    {{ $bom->items->count() }} Components
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">
                                <span x-text="currencySymbol">$</span>{{ number_format($batchTotal, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-600">
                                <span x-text="currencySymbol">$</span>{{ number_format($unitCost, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($bom->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('boms.show', $bom->id) }}" class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 transition" title="View Formulation">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <a href="{{ route('production.create') }}?bom_id={{ $bom->id }}" class="px-2 py-1 rounded-lg bg-indigo-50 text-[#635BFF] hover:bg-indigo-100 font-bold text-[10px] transition flex items-center gap-1" title="Launch Production Work Order">
                                        <i data-lucide="play" class="w-3 h-3"></i>
                                        <span>Produce</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">
                                <i data-lucide="layers" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p class="text-sm font-semibold">No Bill of Materials (BOM) recipes defined yet.</p>
                                <p class="text-xs text-slate-400 mt-1">Create product formulations to manage manufacturing raw materials and batch costs.</p>
                                <a href="{{ route('boms.create') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Create First BOM</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($boms->hasPages())
            <div class="p-4 border-t border-[#E5EAF2]">
                {{ $boms->links() }}
            </div>
        @endif
    </div>
</x-app-layout>