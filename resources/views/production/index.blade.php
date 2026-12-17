<x-app-layout>
    <x-slot name="title">Production & Manufacturing - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Factory Production Orders & Batch Management</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Work Orders</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_orders'] }} <span class="text-xs font-bold text-slate-400">Batches</span></h3>
            <span class="text-[10px] text-slate-500">Scheduled manufacturing runs</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Floor Active</span>
            <h3 class="text-xl font-black text-amber-600 mt-1">{{ $metrics['active_in_production'] }}</h3>
            <span class="text-[10px] text-amber-600 font-semibold">Currently on factory floor</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Completed Batches</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $metrics['completed_orders'] }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Passed QC & stocked into FG</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Work Order</span>
                <p class="text-xs text-slate-500 mt-0.5">Initialize batch run</p>
            </div>
            <a href="{{ route('production.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Create Order</span>
            </a>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] mb-6">
        <form method="GET" action="{{ route('production.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Work Order #, Finished Good SKU..."
                           class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
                </div>
                <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-slate-50 text-slate-700">
                    <option value="">All Production Stages</option>
                    <option value="planned" {{ request('status') === 'planned' ? 'selected' : '' }}>Planned (Draft)</option>
                    <option value="material_issued" {{ request('status') === 'material_issued' ? 'selected' : '' }}>Material Issued</option>
                    <option value="in_production" {{ request('status') === 'in_production' ? 'selected' : '' }}>In Production</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed (Stocked)</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('boms.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Manage BOMs</span>
                </a>
                <a href="{{ route('production.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>New Work Order</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Order #</th>
                        <th class="py-3 px-4">Finished Product</th>
                        <th class="py-3 px-4">BOM Spec</th>
                        <th class="py-3 px-4 text-center">Target Qty</th>
                        <th class="py-3 px-4 text-center">Produced</th>
                        <th class="py-3 px-4">RM Store &rarr; Target FG Store</th>
                        <th class="py-3 px-4 text-center">Stage</th>
                        <th class="py-3 px-4">Start Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2] text-slate-700">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/60 transition group">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('production.show', $order->id) }}" class="hover:underline">
                                    {{ $order->order_no }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $order->product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $order->product->sku }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $order->bom?->name ?? 'Standard' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $order->bom?->bom_no }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900">
                                {{ number_format($order->target_quantity) }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-600">
                                {{ number_format($order->produced_quantity) }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-[11px] font-semibold text-slate-700">{{ $order->rmWarehouse?->name ?? 'RM Store' }}</div>
                                <div class="text-[10px] text-slate-400">&rarr; {{ $order->warehouse?->name ?? 'FG Warehouse' }}</div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($order->status === 'completed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Completed
                                    </span>
                                @elseif($order->status === 'in_production')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> In Production
                                    </span>
                                @elseif($order->status === 'material_issued')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Material Issued
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Planned
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($order->planned_start_date)->format('M d, Y') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('production.show', $order->id) }}" class="px-3 py-1.5 rounded-xl bg-indigo-50 text-[#635BFF] hover:bg-indigo-100 font-bold text-xs transition inline-flex items-center gap-1">
                                    <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                                    <span>Manage</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">
                                <i data-lucide="factory" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p class="text-sm font-semibold">No manufacturing work orders scheduled.</p>
                                <p class="text-xs text-slate-400 mt-1">Initialize production batches to requisition raw materials from eStore and manufacture finished goods.</p>
                                <a href="{{ route('production.create') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Create Work Order</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-[#E5EAF2]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>