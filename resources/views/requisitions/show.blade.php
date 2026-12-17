<x-app-layout>
    <x-slot name="title">Requisition {{ $requisition->requisition_no }} - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Store Requisition Details</x-slot>

    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-[#635BFF] flex items-center justify-center font-bold text-lg shadow-sm border border-indigo-100">
                <i data-lucide="clipboard-check" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $requisition->requisition_no }}</h2>
                    @if($requisition->status === 'issued')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Issued</span>
                    @elseif($requisition->status === 'approved')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">Approved for Issue</span>
                    @elseif($requisition->status === 'rejected')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">Rejected</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">Pending Approval</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400">Department: {{ $requisition->department }} | Source: {{ $requisition->warehouse?->name }} | Requester: {{ $requisition->requester?->name }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('requisitions.slip', $requisition->id) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                <span>Print Requisition Slip</span>
            </a>

            @if($requisition->status === 'pending_approval' || $requisition->status === 'submitted')
                <form method="POST" action="{{ route('requisitions.approve', $requisition->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Approve Requisition</span>
                    </button>
                </form>
            @endif

            @if($requisition->status === 'approved')
                <form method="POST" action="{{ route('requisitions.issue', $requisition->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="package-minus" class="w-4 h-4"></i>
                        <span>Issue Materials from Store</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Requisition Items Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden mb-6">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Requisition Items & Store Inventory Check</h4>
                <p class="text-xs text-slate-400">Current available physical inventory in {{ $requisition->warehouse?->name }}</p>
            </div>
            <span class="text-xs font-bold text-[#635BFF] bg-indigo-50 px-2.5 py-1 rounded-lg">
                {{ $requisition->items->count() }} Line Items
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Item Name & SKU</th>
                        <th class="py-3 px-4 text-center">Requested Qty</th>
                        <th class="py-3 px-4 text-center">Approved Qty</th>
                        <th class="py-3 px-4 text-center">Issued Qty</th>
                        <th class="py-3 px-4 text-center">Unit</th>
                        <th class="py-3 px-4 text-center">Available in Store</th>
                        <th class="py-3 px-4">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2]">
                    @foreach($requisition->items as $item)
                        @php
                            $availableStock = (float) ($item->product->inventories()->where('warehouse_id', $requisition->warehouse_id)->value('quantity') ?? 0);
                            $hasStock = $availableStock >= $item->requested_quantity;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $item->product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $item->product->sku }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900">
                                {{ number_format($item->requested_quantity, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-blue-600">
                                {{ number_format($item->approved_quantity, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-600">
                                {{ number_format($item->issued_quantity, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center text-slate-500">
                                {{ $item->unit }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($hasStock)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                        {{ number_format($availableStock, 2) }} In Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600">
                                        {{ number_format($availableStock, 2) }} Low Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $item->notes ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>