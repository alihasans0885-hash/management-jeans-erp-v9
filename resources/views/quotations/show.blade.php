<x-app-layout>
    <x-slot name="title">Quotation #{{ $quotation->quotation_no }}</x-slot>
    <x-slot name="headerTitle">Quotation #{{ $quotation->quotation_no }}</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('quotations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Quotations</span>
        </a>
        <div class="flex items-center gap-2">
            @if ($quotation->status !== 'converted')
                <form action="{{ route('quotations.convert', $quotation->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Convert to Sales Invoice</span>
                    </button>
                </form>
            @endif
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Print Quotation</span>
            </button>
        </div>
    </div>

    <!-- Quotation Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-8 max-w-4xl mx-auto printable-card">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
            <div>
                <span class="text-xl font-bold tracking-tight text-slate-900">Ino<span class="text-[#635BFF]">Manage</span> ERP</span>
                <p class="text-xs text-slate-500 mt-1">Formal Price Proposal & Quotation</p>
                <p class="text-xs text-slate-500">Prepared by: <strong class="text-slate-800">{{ $quotation->creator->name ?? 'Sales Exec' }}</strong></p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Formal Quotation</span>
                <h2 class="text-2xl font-black font-mono text-[#8B5CF6] mt-0.5">{{ $quotation->quotation_no }}</h2>
                <div class="text-xs text-slate-500 mt-2 space-y-0.5">
                    <p>Date: <strong class="text-slate-800">{{ $quotation->date }}</strong></p>
                    <p>Valid Until: <strong class="text-slate-800">{{ $quotation->expiry_date ?? '30 Days from issue' }}</strong></p>
                    <p>Status:
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                            {{ $quotation->status === 'converted' ? 'bg-emerald-100 text-emerald-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $quotation->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="py-6 border-b border-slate-200 text-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Prepared For</span>
            <h4 class="text-sm font-bold text-slate-900">{{ $quotation->customer->name ?? 'Client' }}</h4>
            <p class="text-slate-600">{{ $quotation->customer->company_name ?? '' }}</p>
            <p class="text-slate-500">{{ $quotation->customer->address ?? '' }} • Phone: {{ $quotation->customer->phone ?? 'N/A' }}</p>
        </div>

        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-200">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Product Description</th>
                        <th class="pb-2 text-center">Quantity</th>
                        <th class="pb-2 text-right">Unit Price</th>
                        <th class="pb-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($quotation->items as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 font-bold text-slate-900">{{ $item->product->name ?? 'Product' }}</td>
                            <td class="py-3 text-center font-bold text-slate-800">{{ (int)$item->quantity }} {{ $item->product->unit ?? 'Pcs' }}</td>
                            <td class="py-3 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-3 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 pt-4 flex flex-col sm:flex-row sm:items-start justify-between gap-6 text-xs">
            <div class="max-w-xs">
                <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Terms & Conditions</span>
                <p class="text-slate-500 leading-relaxed">{{ $quotation->notes ?? 'Prices quoted are valid for 30 calendar days from issue date. Subject to stock availability.' }}</p>
            </div>
            <div class="w-full sm:w-64 space-y-2">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-bold text-slate-800"><span x-text="currencySymbol">$</span>{{ number_format($quotation->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-200">
                    <span>Total Proposal Amount:</span>
                    <span class="text-[#8B5CF6]"><span x-text="currencySymbol">$</span>{{ number_format($quotation->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
