<x-app-layout>
    <x-slot name="title">New Stock Transfer</x-slot>
    <x-slot name="headerTitle">Initiate Inter-Warehouse Transfer</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('transfers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Transfers</span>
            </a>
        </div>

        <form action="{{ route('transfers.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-5">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Transfer Manifest Order</h3>
                <p class="text-xs text-slate-500">Deduct stock from source warehouse and replenish target warehouse in real-time.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Source Facility (From) *</label>
                    <select name="from_warehouse_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Destination Facility (To) *</label>
                    <select name="to_warehouse_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Select Product *</label>
                <select name="product_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }}) - Current Total: {{ (int)$p->total_stock }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Transfer Quantity (Units) *</label>
                <input type="number" name="quantity" min="1" step="1" value="5" required
                       class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-bold bg-slate-50 text-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Transfer Notes / Waybill Info</label>
                <textarea name="notes" rows="3" placeholder="Transit courier, internal driver, cargo notes..."
                          class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('transfers.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition shadow-md shadow-[#635BFF]/30 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Execute Stock Transfer</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
