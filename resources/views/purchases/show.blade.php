<x-app-layout>
    <x-slot name="title">Purchase Order #{{ $purchase->purchase_no }}</x-slot>
    <x-slot name="headerTitle">PO Order #{{ $purchase->purchase_no }}</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6" x-data="{ returnModal: false }">
        <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Purchases</span>
        </a>
        <div class="flex items-center gap-2">
            @if ($purchase->status !== 'received')
                <form action="{{ route('purchases.receive', $purchase->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="box" class="w-4 h-4"></i>
                        <span>Confirm Inbound Stock Receipt</span>
                    </button>
                </form>
            @else
                <button @click="returnModal = true" class="px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-700 hover:bg-rose-100 transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="corner-up-left" class="w-4 h-4 text-rose-600"></i>
                    <span>Return to Vendor</span>
                </button>
            @endif
            <a href="{{ route('print.thermal-slip', ['type' => 'grn', 'id' => $purchase->id]) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="receipt" class="w-4 h-4 text-amber-600"></i>
                <span>Thermal GRN Slip</span>
            </a>
            <a href="{{ route('documents.a4', ['type' => 'purchase', 'id' => $purchase->id]) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>A4 PDF PO</span>
            </a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Print PO</span>
            </button>
        </div>

        <!-- Vendor Return Modal -->
        <div x-show="returnModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.away="returnModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-100 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="corner-up-left" class="w-5 h-5 text-rose-600"></i>
                        <span>Return Stock to Vendor</span>
                    </h3>
                    <button @click="returnModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <form action="{{ route('purchases.return', $purchase->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Reason for Return *</label>
                        <input type="text" name="reason" required placeholder="Damaged items, defective batch, incorrect SKU..." class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                    </div>
                    <div class="border border-slate-100 rounded-xl p-3 bg-slate-50 space-y-3">
                        <span class="text-xs font-bold text-slate-700 block">Select Items to Return:</span>
                        @foreach ($purchase->items as $i => $item)
                        <div class="flex items-center justify-between text-xs gap-3">
                            <span class="font-medium text-slate-800 truncate flex-1">{{ $item->product->name ?? 'Product' }}</span>
                            <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $item->product_id }}">
                            <div class="flex items-center gap-1">
                                <label class="text-[10px] text-slate-500">Qty:</label>
                                <input type="number" name="items[{{ $i }}][quantity]" value="{{ $item->quantity }}" min="1" max="{{ $item->quantity }}" class="w-20 py-1 px-2 rounded-lg border border-slate-200 text-xs font-semibold bg-white text-right">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" @click="returnModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">Confirm Vendor Return</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PO Details Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-8 max-w-4xl mx-auto printable-card">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
            <div>
                <span class="text-xl font-bold tracking-tight text-slate-900">Ino<span class="text-[#635BFF]">Manage</span> ERP</span>
                <p class="text-xs text-slate-500 mt-1">Procurement Department</p>
                <p class="text-xs text-slate-500">Target Warehouse: <strong class="text-slate-800">{{ $purchase->warehouse->name ?? 'Main WH' }}</strong></p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Purchase Order</span>
                <h2 class="text-2xl font-black font-mono text-[#F59E0B] mt-0.5">{{ $purchase->purchase_no }}</h2>
                <div class="text-xs text-slate-500 mt-2 space-y-0.5">
                    <p>PO Date: <strong class="text-slate-800">{{ $purchase->date }}</strong></p>
                    <p>Vendor Ref: <strong class="text-slate-800">{{ $purchase->invoice_no ?? 'N/A' }}</strong></p>
                    <p>Status:
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                            {{ $purchase->status === 'received' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $purchase->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-slate-200 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Supplier / Vendor</span>
                <h4 class="text-sm font-bold text-slate-900">{{ $purchase->supplier->name ?? 'Vendor' }}</h4>
                <p class="text-slate-600">{{ $purchase->supplier->company_name ?? '' }}</p>
                <p class="text-slate-500">{{ $purchase->supplier->address ?? 'Commercial Address' }}</p>
                <p class="text-slate-500">Phone: {{ $purchase->supplier->phone ?? 'N/A' }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Fulfillment Details</span>
                <p class="text-slate-600">Created by: <strong class="text-slate-800">{{ $purchase->user->name ?? 'Admin' }}</strong></p>
                <p class="text-slate-600">Payment Terms: <strong class="text-slate-800 uppercase">{{ $purchase->payment_method }}</strong></p>
                <p class="text-slate-600">Payment Status: <strong class="text-slate-800 uppercase">{{ $purchase->payment_status }}</strong></p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-200">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Product Description</th>
                        <th class="pb-2 text-center">Ordered Qty</th>
                        <th class="pb-2 text-right">Unit Cost</th>
                        <th class="pb-2 text-right">Total Cost</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($purchase->items as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3">
                                <span class="font-bold text-slate-900 block">{{ $item->product->name ?? 'Item' }}</span>
                                <span class="text-[10px] font-mono text-slate-400">SKU: {{ $item->product->sku ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 text-center font-bold text-slate-800">{{ (int)$item->quantity }} {{ $item->product->unit ?? 'Pcs' }}</td>
                            <td class="py-3 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="py-3 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 pt-4 flex flex-col sm:flex-row sm:items-start justify-between gap-6 text-xs">
            <div class="max-w-xs">
                <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Procurement Notes</span>
                <p class="text-slate-500 leading-relaxed">{{ $purchase->notes ?? 'Standard procurement PO authorization.' }}</p>
            </div>
            <div class="w-full sm:w-64 space-y-2">
                <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-200">
                    <span>Total Cost:</span>
                    <span class="text-[#F59E0B]"><span x-text="currencySymbol">$</span>{{ number_format($purchase->total_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-emerald-600 font-semibold">
                    <span>Paid to Vendor:</span>
                    <span><span x-text="currencySymbol">$</span>{{ number_format($purchase->paid_amount, 2) }}</span>
                </div>
                @if ($purchase->due_amount > 0)
                    <div class="flex justify-between text-amber-600 font-black">
                        <span>Balance Due:</span>
                        <span><span x-text="currencySymbol">$</span>{{ number_format($purchase->due_amount, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @include('partials.payment-form', ['invoice' => $purchase, 'action' => route('purchases.payment', $purchase)])
</x-app-layout>
