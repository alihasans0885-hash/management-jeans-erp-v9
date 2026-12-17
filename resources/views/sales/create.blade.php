<x-app-layout>
    <x-slot name="title">Create Sales Invoice</x-slot>
    <x-slot name="headerTitle">Generate Commercial Sales Invoice</x-slot>

    <div class="max-w-4xl mx-auto" x-data="{
        items: [{ product_id: '{{ $products->first()->id ?? 1 }}', quantity: 1, unit_price: {{ $products->first()->selling_price ?? 0 }} }],
        discount: 0,
        tax: 0,
        paid: 0,
        products: {{ json_encode($products) }},
        addItem() {
            this.items.push({
                product_id: this.products[0]?.id || 1,
                quantity: 1,
                unit_price: this.products[0]?.selling_price || 0
            });
            this.updateTotal();
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
                this.updateTotal();
            }
        },
        onProductChange(item) {
            const found = this.products.find(p => p.id == item.product_id);
            if (found) {
                item.unit_price = parseFloat(found.selling_price);
            }
            this.updateTotal();
        },
        get subtotal() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.quantity || 0) * parseFloat(item.unit_price || 0)), 0);
        },
        get grandTotal() {
            return Math.max(0, (this.subtotal - parseFloat(this.discount || 0)) + parseFloat(this.tax || 0));
        },
        updateTotal() {
            this.paid = Math.round(this.grandTotal * 100) / 100;
        }
    }">
        <div class="mb-4">
            <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Invoices</span>
            </a>
        </div>

        <form action="{{ route('sales.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">New Sales Order Form</h3>
                <p class="text-xs text-slate-500">Record customer commercial sale and dispatch stock from warehouse.</p>
            </div>

            <!-- Customer & Warehouse -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Customer / Client *</label>
                    <select name="customer_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? 'Retail' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Dispatch Warehouse *</label>
                    <select name="warehouse_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Invoice Date *</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
                </div>
            </div>

            <!-- Line Items -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Line Items</label>
                    <button type="button" @click="addItem()" class="px-2.5 py-1 rounded-lg bg-purple-50 text-[#635BFF] hover:bg-purple-100 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Row</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center bg-slate-50/70 p-3 rounded-xl border border-slate-200/80">
                            <div class="sm:col-span-6">
                                <label class="text-[10px] font-semibold text-slate-400 block mb-0.5 sm:hidden">Product</label>
                                <select :name="'items['+index+'][product_id]'" x-model="item.product_id" @change="onProductChange(item)"
                                        class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800">
                                    <template x-for="p in products" :key="p.id">
                                        <option :value="p.id" x-text="p.name + ' (' + p.sku + ')'"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="text-[10px] font-semibold text-slate-400 block mb-0.5 sm:hidden">Quantity</label>
                                <input type="number" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" @input="updateTotal()" min="1" step="1"
                                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 text-center font-bold">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="text-[10px] font-semibold text-slate-400 block mb-0.5 sm:hidden">Unit Price</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-slate-400 font-mono text-xs">{{ $org['currency_symbol'] ?? '৳' }}</span>
                                    <input type="number" :name="'items['+index+'][unit_price]'" x-model.number="item.unit_price" @input="updateTotal()" min="0" step="0.01"
                                           class="w-full pl-6 pr-2 py-1.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 text-right font-mono">
                                </div>
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" @click="removeItem(index)" class="p-1 rounded text-red-500 hover:bg-red-50 transition" title="Remove item">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Billing Totals & Payment -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-slate-50">
                            <option value="cash">Cash</option>
                            <option value="card">Credit / Debit Card</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="bkash">bKash Merchant</option>
                            <option value="nagad">Nagad Merchant</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Invoice Remarks</label>
                        <textarea name="notes" rows="2" placeholder="Commercial dispatch notes..."
                                  class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
                    </div>
                </div>

                <div class="space-y-2 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal:</span>
                        <span class="font-bold text-slate-800">{{ $org['currency_symbol'] ?? '৳' }}<span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Discount:</span>
                        <input type="number" name="discount_amount" x-model.number="discount" @input="updateTotal()" min="0" step="0.01"
                               class="w-24 py-1 px-2 border border-slate-200 rounded text-right font-mono text-xs">
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Tax Amount:</span>
                        <input type="number" name="tax_amount" x-model.number="tax" @input="updateTotal()" min="0" step="0.01"
                               class="w-24 py-1 px-2 border border-slate-200 rounded text-right font-mono text-xs">
                    </div>
                    <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-200">
                        <span>Grand Total:</span>
                        <span class="text-[#1E40AF]">{{ $org['currency_symbol'] ?? '৳' }}<span x-text="grandTotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-700 pt-2 border-t border-slate-200">
                        <span class="font-bold">Paid / Tendered:</span>
                        <input type="number" name="paid_amount" x-model.number="paid" min="0" step="0.01" required
                               class="w-28 py-1 px-2 border border-slate-300 rounded-lg text-right font-black text-xs text-slate-900 bg-white">
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('sales.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition shadow-md shadow-[#635BFF]/30 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Confirm & Generate Invoice</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
