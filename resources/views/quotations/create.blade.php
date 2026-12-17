<x-app-layout>
    <x-slot name="title">Create Quotation</x-slot>
    <x-slot name="headerTitle">New Price Estimate & Quotation</x-slot>

    <div class="max-w-4xl mx-auto" x-data="{
        items: [{ product_id: '{{ $products->first()->id ?? 1 }}', quantity: 1, unit_price: {{ $products->first()->selling_price ?? 0 }} }],
        discount: 0,
        tax: 0,
        products: {{ json_encode($products) }},
        addItem() {
            this.items.push({
                product_id: this.products[0]?.id || 1,
                quantity: 1,
                unit_price: this.products[0]?.selling_price || 0
            });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        onProductChange(item) {
            const found = this.products.find(p => p.id == item.product_id);
            if (found) {
                item.unit_price = parseFloat(found.selling_price);
            }
        },
        get subtotal() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.quantity || 0) * parseFloat(item.unit_price || 0)), 0);
        },
        get grandTotal() {
            return Math.max(0, (this.subtotal - parseFloat(this.discount || 0)) + parseFloat(this.tax || 0));
        }
    }">
        <div class="mb-4">
            <a href="{{ route('quotations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Quotations</span>
            </a>
        </div>

        <form action="{{ route('quotations.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Quotation Proposal Generator</h3>
                <p class="text-xs text-slate-500">Prepare formal quotation to send to prospective clients.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Customer / Client *</label>
                    <select name="customer_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? 'Client' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Quotation Date *</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Valid Until (Expiry)</label>
                    <input type="date" name="expiry_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <!-- Line Items -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Quotation Products</label>
                    <button type="button" @click="addItem()" class="px-2.5 py-1 rounded-lg bg-purple-50 text-[#8B5CF6] hover:bg-purple-100 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Row</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center bg-slate-50/70 p-3 rounded-xl border border-slate-200/80">
                            <div class="sm:col-span-6">
                                <select :name="'items['+index+'][product_id]'" x-model="item.product_id" @change="onProductChange(item)"
                                        class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800">
                                    <template x-for="p in products" :key="p.id">
                                        <option :value="p.id" x-text="p.name + ' (' + p.sku + ')'"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <input type="number" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" min="1" step="1"
                                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 text-center font-bold">
                            </div>
                            <div class="sm:col-span-3">
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-slate-400 font-mono text-xs">$</span>
                                    <input type="number" :name="'items['+index+'][unit_price]'" x-model.number="item.unit_price" min="0" step="0.01"
                                           class="w-full pl-6 pr-2 py-1.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 text-right font-mono">
                                </div>
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" @click="removeItem(index)" class="p-1 rounded text-red-500 hover:bg-red-50 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Billing Totals -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Proposal Terms & Notes</label>
                    <textarea name="notes" rows="3" placeholder="Commercial validity, payment terms, installation details..."
                              class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
                </div>

                <div class="space-y-2 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal:</span>
                        <span class="font-bold text-slate-800">$<span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Proposal Discount:</span>
                        <input type="number" name="discount_amount" x-model.number="discount" min="0" step="0.01"
                               class="w-24 py-1 px-2 border border-slate-200 rounded text-right font-mono text-xs">
                    </div>
                    <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-200">
                        <span>Total Proposal:</span>
                        <span class="text-[#8B5CF6]">$<span x-text="grandTotal.toFixed(2)"></span></span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('quotations.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#8B5CF6] text-white text-xs font-bold hover:bg-purple-700 transition shadow-md shadow-purple-500/30 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Generate Quotation</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
