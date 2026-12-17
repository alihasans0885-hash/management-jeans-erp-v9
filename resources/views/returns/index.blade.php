<x-app-layout>
    <x-slot name="title">Return Management</x-slot>
    <x-slot name="headerTitle">Customer Returns & Stock Restoration</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Return Merchandise Authorizations (RMA)</h3>
            <p class="text-xs text-slate-500">Process returned products, issue refunds and automatically restore warehouse inventory</p>
        </div>
        <a href="{{ route('returns.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
            <span>Process Return</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Return #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Associated Sale</th>
                        <th class="py-3 px-4 text-right">Refund Amount</th>
                        <th class="py-3 px-4">Return Reason</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($returns as $ret)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('returns.show', $ret->id) }}" class="hover:underline">{{ $ret->return_no }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $ret->date }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $ret->customer->name ?? 'Client' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500">{{ $ret->sale->invoice_no ?? 'Manual Return' }}</td>
                            <td class="py-3 px-4 text-right font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($ret->total_refund_amount, 2) }}</td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $ret->reason }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                    {{ $ret->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('returns.show', $ret->id) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-[#635BFF] hover:bg-purple-50 transition inline-block">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No product returns processed yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($returns->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
