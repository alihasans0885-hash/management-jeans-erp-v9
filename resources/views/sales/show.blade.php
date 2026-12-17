<x-app-layout>
    <x-slot name="title">Invoice #{{ $sale->invoice_no }}</x-slot>
    <x-slot name="headerTitle">Invoice #{{ $sale->invoice_no }}</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Invoices</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('documents.a4', ['type' => 'sale', 'id' => $sale->id]) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>A4 PDF Invoice</span>
            </a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Print Invoice</span>
            </button>
            <a href="{{ route('challans.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="truck" class="w-4 h-4"></i>
                <span>Generate Challan</span>
            </a>
        </div>
    </div>

    <!-- Printable Invoice Document Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-8 max-w-4xl mx-auto printable-card">

        <!-- Invoice Header -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-9 h-9 rounded-xl bg-[#635BFF] text-white flex items-center justify-center font-bold">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-900">{{ $org['name'] ?? 'JMCL' }}</span>
                </div>
                <p class="text-xs text-slate-500">{{ $org['tagline'] ?? 'Jeans Manufacturing Company Ltd.' }}</p>
                <p class="text-xs text-slate-500">{{ $org['address'] ?? 'Dhaka, Bangladesh' }}</p>
                <p class="text-xs text-slate-500 mt-1">Warehouse: <strong class="text-slate-800">{{ $sale->warehouse->name ?? 'Central Depot' }}</strong></p>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sales Invoice</span>
                <h2 class="text-2xl font-black font-mono text-[#635BFF] mt-0.5">{{ $sale->invoice_no }}</h2>
                <div class="text-xs text-slate-500 mt-2 space-y-0.5">
                    <p>Date: <strong class="text-slate-800">{{ $sale->date }}</strong></p>
                    <p>Payment: <strong class="uppercase text-slate-800">{{ $sale->payment_method }}</strong></p>
                    <p>Status:
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                            {{ $sale->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $sale->payment_status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Bill To / Ship To -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-slate-200 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Customer / Client</span>
                <h4 class="text-sm font-bold text-slate-900">{{ $sale->customer->name ?? 'Walk-in Retail' }}</h4>
                <p class="text-slate-600 mt-0.5">{{ $sale->customer->company_name ?? '' }}</p>
                <p class="text-slate-500">{{ $sale->customer->address ?? 'Direct Counter Sale' }}</p>
                <p class="text-slate-500">Phone: {{ $sale->customer->phone ?? 'N/A' }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Billing Summary</span>
                <p class="text-slate-600">Issued by: <strong class="text-slate-800">{{ $sale->user->name ?? 'Cashier' }}</strong></p>
                <p class="text-slate-600">Branch: <strong class="text-slate-800">{{ $sale->branch->name ?? 'HQ Main' }}</strong></p>
                <p class="text-slate-600">Delivery: <strong class="text-slate-800 uppercase">{{ $sale->delivery_status }}</strong></p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-200">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Description</th>
                        <th class="pb-2 text-center">Qty</th>
                        <th class="pb-2 text-right">Unit Price</th>
                        <th class="pb-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($sale->items as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3">
                                <span class="font-bold text-slate-900 block">{{ $item->product->name ?? 'Item' }}</span>
                                <span class="text-[10px] font-mono text-slate-400">SKU: {{ $item->product->sku ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 text-center font-bold text-slate-800">{{ (int)$item->quantity }} {{ $item->product->unit ?? 'Pcs' }}</td>
                            <td class="py-3 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-3 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Breakdown -->
        <div class="border-t border-slate-200 pt-4 flex flex-col sm:flex-row sm:items-start justify-between gap-6 text-xs">
            <div class="max-w-xs">
                <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Invoice Remarks & Terms</span>
                <p class="text-slate-500 leading-relaxed">{{ $sale->notes ?? 'Standard commercial terms apply. Goods inspected and dispatched.' }}</p>
            </div>

            <div class="w-full sm:w-64 space-y-2">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-bold text-slate-800"><span x-text="currencySymbol">$</span>{{ number_format($sale->subtotal, 2) }}</span>
                </div>
                @if ($sale->discount_amount > 0)
                    <div class="flex justify-between text-rose-600">
                        <span>Discount</span>
                        <span>-<span x-text="currencySymbol">$</span>{{ number_format($sale->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Sales Tax (5%)</span>
                    <span class="font-bold text-slate-800">+<span x-text="currencySymbol">$</span>{{ number_format($sale->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-200">
                    <span>Grand Total</span>
                    <span class="text-[#635BFF]"><span x-text="currencySymbol">$</span>{{ number_format($sale->total_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-emerald-600 font-semibold">
                    <span>Amount Paid</span>
                    <span><span x-text="currencySymbol">$</span>{{ number_format($sale->paid_amount, 2) }}</span>
                </div>
                @if ($sale->due_amount > 0)
                    <div class="flex justify-between text-rose-600 font-black">
                        <span>Balance Due</span>
                        <span><span x-text="currencySymbol">$</span>{{ number_format($sale->due_amount, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer Note -->
        <div class="mt-8 pt-4 border-t border-dashed border-slate-200 text-center text-[10px] text-slate-400">
            <p>Thank you for doing business with {{ $org['name'] ?? 'JMCL' }}.</p>
        </div>
    </div>
    @include('partials.payment-form', ['invoice' => $sale, 'action' => route('sales.payment', $sale)])
</x-app-layout>
