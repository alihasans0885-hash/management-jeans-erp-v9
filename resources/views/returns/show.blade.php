<x-app-layout>
    <x-slot name="title">Return Order #{{ $return->return_no }}</x-slot>
    <x-slot name="headerTitle">Return Order #{{ $return->return_no }}</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('returns.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Returns</span>
        </a>
        <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
            <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
            <span>Print Credit Note</span>
        </button>
    </div>

    <!-- Return Details Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-8 max-w-4xl mx-auto printable-card">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
            <div>
                <span class="text-xl font-bold tracking-tight text-slate-900">Ino<span class="text-[#635BFF]">Manage</span> ERP</span>
                <p class="text-xs text-slate-500 mt-1">Credit Memo & Restock Acknowledgement</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Credit Note #</span>
                <h2 class="text-2xl font-black font-mono text-rose-600 mt-0.5">{{ $return->return_no }}</h2>
                <div class="text-xs text-slate-500 mt-2 space-y-0.5">
                    <p>Date: <strong class="text-slate-800">{{ $return->date }}</strong></p>
                    <p>Status: <strong class="text-emerald-600 uppercase">{{ $return->status }}</strong></p>
                </div>
            </div>
        </div>

        <div class="py-6 border-b border-slate-200 text-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Customer / Reason</span>
            <h4 class="text-sm font-bold text-slate-900">{{ $return->customer->name ?? 'Customer' }}</h4>
            <p class="text-slate-600 mt-1">Reason: <strong class="text-slate-800">{{ $return->reason }}</strong></p>
        </div>

        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-200">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Product Restocked</th>
                        <th class="pb-2 text-center">Returned Qty</th>
                        <th class="pb-2 text-right">Unit Price</th>
                        <th class="pb-2 text-right">Refund Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($return->items as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 font-bold text-slate-900">{{ $item->product->name ?? 'Item' }}</td>
                            <td class="py-3 text-center font-bold text-slate-800">{{ (int)$item->quantity }} {{ $item->product->unit ?? 'Pcs' }}</td>
                            <td class="py-3 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-3 text-right font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 pt-4 flex justify-between items-center text-sm font-black">
            <span>Total Refunded Credit:</span>
            <span class="text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($return->total_refund_amount, 2) }}</span>
        </div>
    </div>
</x-app-layout>
