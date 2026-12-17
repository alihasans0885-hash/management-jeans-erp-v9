<x-app-layout>
    <x-slot name="title">Requisition {{ $requisition->requisition_no }} - JMCL ERP</x-slot>
    <x-slot name="headerTitle">Store Requisition &amp; Material Issue</x-slot>

    @php
        $isPending = in_array($requisition->status, ['pending_approval', 'submitted'], true);
        $canIssue = in_array($requisition->status, ['approved', 'partially_issued'], true);
        $formAction = $isPending
            ? route('requisitions.approve', $requisition->id)
            : ($canIssue ? route('requisitions.issue', $requisition->id) : '#');
    @endphp

    <form method="POST" action="{{ $formAction }}">
        @csrf

        <!-- Header & Action Bar -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#EFF6FF] text-[#1E40AF] flex items-center justify-center border border-[#BFDBFE]">
                    <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-xl font-bold text-[#0F172A]">{{ $requisition->requisition_no }}</h2>
                        @if($requisition->status === 'issued')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Issued Complete</span>
                        @elseif($requisition->status === 'partially_issued')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Partially Issued (Pending Balance)</span>
                        @elseif($requisition->status === 'approved')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">Approved for Issue</span>
                        @elseif($requisition->status === 'rejected')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">Rejected / On Hold</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Pending Approval</span>
                        @endif
                    </div>
                    <p class="text-xs text-[#64748B] mt-0.5">
                        Department: <strong>{{ $requisition->department }}</strong> &bull;
                        Store: <strong>{{ $requisition->warehouse?->name }}</strong> &bull;
                        Requester: <strong>{{ $requisition->requester?->name }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('requisitions.index') }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">Back</a>
                <a href="{{ route('requisitions.slip', $requisition->id) }}" target="_blank" class="px-3 py-2 rounded-lg border border-[#E2E8F0] bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Print Slip</span>
                </a>

                @if($isPending)
                    <button type="submit" class="erp-btn-indigo px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Approve Requisition</span>
                    </button>
                @endif

                @if($canIssue)
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition flex items-center gap-1.5">
                        <i data-lucide="package-minus" class="w-4 h-4"></i>
                        <span>Issue Entered Quantities</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Requisition Items Table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden mb-6">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-[#0F172A]">Requisition Items &amp; Store Issue Entry</h4>
                    <p class="text-xs text-[#64748B]">
                        @if($isPending)
                            Review requested quantities, adjust approved quantities if needed, and approve or hold.
                        @elseif($canIssue)
                            Enter the exact quantity to issue now. Issuing less than approved keeps the remaining balance pending.
                        @else
                            Material issue summary against {{ $requisition->warehouse?->name }}.
                        @endif
                    </p>
                </div>
                <span class="text-xs font-semibold text-[#1E40AF] bg-[#EFF6FF] px-2.5 py-1 rounded-lg">
                    {{ $requisition->items->count() }} Line Items
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr>
                            <th class="py-3 px-4">Item Name &amp; SKU</th>
                            <th class="py-3 px-4 text-center">Requested</th>
                            <th class="py-3 px-4 text-center">Approved</th>
                            <th class="py-3 px-4 text-center">Issued So Far</th>
                            @if($canIssue)
                                <th class="py-3 px-4 text-center">Remaining</th>
                                <th class="py-3 px-4 text-center">Issue Qty Now</th>
                            @endif
                            <th class="py-3 px-4 text-center">Available in Store</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach($requisition->items as $item)
                            @php
                                $availableStock = (float) ($item->product?->inventories()->where('warehouse_id', $requisition->warehouse_id)->value('quantity') ?? 0);
                                $approvedTarget = (float) ($item->approved_quantity > 0 ? $item->approved_quantity : $item->requested_quantity);
                                $remaining = max(0, $approvedTarget - (float) $item->issued_quantity);
                                $hasStock = $availableStock >= $remaining;
                            @endphp
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-[#0F172A]">{{ $item->product?->name ?? 'Item' }}</div>
                                    <div class="text-[11px] text-[#64748B] font-mono">{{ $item->product?->sku ?? '—' }} &bull; {{ $item->unit }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-semibold text-[#0F172A]">
                                    {{ number_format($item->requested_quantity, 2) }}
                                </td>
                                <td class="py-3 px-4 text-center font-semibold text-[#1E40AF]">
                                    @if($isPending)
                                        <input type="number" step="0.01" min="0" name="approved_quantities[{{ $item->id }}]" value="{{ $approvedTarget }}"
                                               class="w-24 py-1 px-2 text-center font-mono rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                                    @else
                                        {{ number_format($approvedTarget, 2) }}
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center font-semibold text-emerald-600">
                                    {{ number_format($item->issued_quantity, 2) }}
                                </td>
                                @if($canIssue)
                                    <td class="py-3 px-4 text-center font-semibold text-amber-700">
                                        {{ number_format($remaining, 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <input type="number" step="0.01" min="0" max="{{ $remaining }}" name="issue_quantities[{{ $item->id }}]" value="{{ $remaining }}"
                                               class="w-24 py-1 px-2 text-center font-mono font-bold rounded-lg border border-emerald-300 bg-emerald-50/40 text-[#0F172A]">
                                    </td>
                                @endif
                                <td class="py-3 px-4 text-center">
                                    @if($hasStock)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                            {{ number_format($availableStock, 2) }} In Stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700">
                                            {{ number_format($availableStock, 2) }} Low Stock
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>

    @if($isPending)
        <form method="POST" action="{{ route('requisitions.reject', $requisition->id) }}" class="bg-white rounded-xl border border-[#E2E8F0] p-4 flex flex-wrap items-center justify-between gap-3">
            @csrf
            <div class="flex-1 min-w-[240px]">
                <input type="text" name="reason" placeholder="Optional reason to reject or place on hold..." class="w-full py-1.5 px-3 text-xs rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                Reject / Place on Hold
            </button>
        </form>
    @endif
</x-app-layout>
