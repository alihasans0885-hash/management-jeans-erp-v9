<x-app-layout>
    <x-slot name="title">Supplier Quotations & RFQ</x-slot>
    <x-slot name="headerTitle">Supplier Quotations, RFQs & Bidding</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Supplier Quotations & RFQs</h3>
            <p class="text-xs text-slate-500">Record supplier quotation bids, compare prices for denim trims/fabrics, and convert directly to PO</p>
        </div>
        <button onclick="document.getElementById('rfqModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Create Supplier RFQ</span>
        </button>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total RFQs</span>
            <span class="text-xl font-bold text-slate-900 mt-1 block">{{ $quotations->total() }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pending Review</span>
            <span class="text-xl font-bold text-amber-600 mt-1 block">{{ $quotations->where('status', 'pending')->count() }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Converted to PO</span>
            <span class="text-xl font-bold text-emerald-600 mt-1 block">{{ $quotations->where('status', 'converted_to_po')->count() }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Active Suppliers</span>
            <span class="text-xl font-bold text-blue-600 mt-1 block">{{ $suppliers->count() }}</span>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">RFQ / Quote #</th>
                        <th class="py-3 px-4">Supplier</th>
                        <th class="py-3 px-4">Quote Date</th>
                        <th class="py-3 px-4">Valid Until</th>
                        <th class="py-3 px-4 text-center">Items</th>
                        <th class="py-3 px-4 text-right">Total Amount</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($quotations as $q)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#3478F6]">
                                {{ $q->rfq_number }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800">
                                {{ $q->supplier?->name ?? 'N/A' }}
                                <span class="text-[10px] text-slate-400 block">{{ $q->supplier?->company_name }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $q->quote_date }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $q->valid_until ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold text-[10px]">
                                    {{ $q->items->count() }} items
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">
                                {{ $q->currency }} {{ number_format($q->total_amount, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($q->status === 'converted_to_po')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Converted PO</span>
                                @elseif($q->status === 'approved')
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 text-[10px] font-bold">Approved</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold">Pending</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($q->status !== 'converted_to_po')
                                    <form action="{{ route('purchases.quotations.convert', $q->id) }}" method="POST" class="inline" onsubmit="return confirm('Convert RFQ {{ $q->rfq_number }} into an official Purchase Order?')">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold text-[10px] hover:bg-emerald-700 transition">
                                            Convert to PO
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('purchases.show', $q->converted_purchase_id) }}" class="text-blue-600 hover:underline font-bold text-[10px]">
                                        View PO &rarr;
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <i data-lucide="file-question" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                <p class="font-medium">No supplier quotations or RFQs recorded yet.</p>
                                <p class="text-[11px] text-slate-400 mt-1">Click "Create Supplier RFQ" above to record competitive quotes from trims or fabric vendors.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($quotations->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>

    <!-- Create RFQ Modal -->
    <div id="rfqModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Record New Supplier Quotation / RFQ</h4>
                <button type="button" onclick="document.getElementById('rfqModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('purchases.quotations.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Select Supplier *</label>
                        <select name="supplier_id" required class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500">
                            <option value="">-- Choose Supplier --</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->company_name ?? 'Vendor' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Quote Date *</label>
                        <input type="date" name="quote_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Valid Until</label>
                        <input type="date" name="valid_until" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Currency</label>
                        <select name="currency" class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500">
                            <option value="BDT">BDT (৳)</option>
                            <option value="USD">USD ($)</option>
                        </select>
                    </div>
                </div>

                <!-- Items Section -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Quoted Items & Pricing *</label>
                    <div id="itemsContainer" class="space-y-2">
                        <div class="grid grid-cols-12 gap-2 item-row bg-slate-50 p-2 rounded-xl border border-slate-100">
                            <div class="col-span-6">
                                <label class="text-[10px] text-slate-500 block">Item / Accessory</label>
                                <select name="items[0][product_id]" required class="w-full text-xs rounded-lg border-slate-300">
                                    <option value="">-- Select Item --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-3">
                                <label class="text-[10px] text-slate-500 block">Quantity</label>
                                <input type="number" step="0.01" min="0.01" name="items[0][quantity]" placeholder="Qty" required class="w-full text-xs rounded-lg border-slate-300">
                            </div>
                            <div class="col-span-3">
                                <label class="text-[10px] text-slate-500 block">Unit Price</label>
                                <input type="number" step="0.01" min="0" name="items[0][unit_price]" placeholder="Price" required class="w-full text-xs rounded-lg border-slate-300">
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Terms & Conditions</label>
                    <textarea name="terms_and_conditions" rows="2" placeholder="Delivery lead time, payment terms (e.g. 30 days deferred)..." class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('rfqModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Quotation</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
