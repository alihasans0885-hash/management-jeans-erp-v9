<x-app-layout>
    <x-slot name="title">Create Purchase Order</x-slot>
    <x-slot name="headerTitle">New Inbound Purchase Order</x-slot>
    @php $cur = $org['currency_symbol'] ?? '৳'; @endphp

    <div class="max-w-4xl mx-auto" x-data="{
        items: [{
            product_id: '{{ $preselectedProductId ?? ($products->first()->id ?? 1) }}',
            quantity: 5,
            unit_cost: {{ $products->where('id', $preselectedProductId)->first()->cost_price ?? ($products->first()->cost_price ?? 0) }}
        }],
        discount: 0,
        tax: 0,
        paid: 0,
        products: {{ json_encode($products) }},
        init() { this.updateTotal(); },
        addItem() {
            this.items.push({
                product_id: this.products[0]?.id || 1,
                quantity: 1,
                unit_cost: this.products[0]?.cost_price || 0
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
                item.unit_cost = parseFloat(found.cost_price);
            }
            this.updateTotal();
        },
        get subtotal() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.quantity || 0) * parseFloat(item.unit_cost || 0)), 0);
        },
        get totalCost() {
            return Math.max(0, (this.subtotal - parseFloat(this.discount || 0)) + parseFloat(this.tax || 0));
        },
        get dueAmount() {
            return Math.max(0, this.totalCost - parseFloat(this.paid || 0));
        },
        updateTotal() {
            this.paid = Math.round(this.totalCost * 100) / 100;
        }
    }">
        <div class="mb-4">
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Purchase Orders</span>
            </a>
        </div>

        <form action="{{ route('purchases.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Purchase Order Details</h3>
                <p class="text-xs text-slate-500">Reorder stock replenishment from certified suppliers and vendors.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Supplier / Vendor *</label>
                    <select name="supplier_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#F59E0B] bg-slate-50">
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->company_name ?? 'Vendor' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Destination Warehouse *</label>
                    <select name="warehouse_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#F59E0B] bg-slate-50">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Order Date *</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#F59E0B] bg-slate-50">
                </div>
            </div>

            <!-- Inbound Status & Ref -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inbound Goods Status</label>
                    <select name="status" class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        <option value="received">Received (Directly add to inventory)</option>
                        <option value="pending">Pending (Awaiting freight delivery)</option>
                        <option value="ordered">Ordered (Draft PO)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Vendor Invoice / Reference #</label>
                    <input type="text" name="invoice_no" placeholder="e.g. SUP-INV-88912"
                           class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <!-- Line Items -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Purchase Items</label>
                    <button type="button" @click="addItem()" class="px-2.5 py-1 rounded-lg bg-amber-50 text-[#F59E0B] hover:bg-amber-100 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Item</span>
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
                                <label class="text-[10px] font-semibold text-slate-400 block mb-0.5 sm:hidden">Unit Buying Cost</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-slate-400 font-mono text-xs">{{ $cur }}</span>
                                    <input type="number" :name="'items['+index+'][unit_cost]'" x-model.number="item.unit_cost" @input="updateTotal()" min="0" step="0.01"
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
                            <option value="bank">Corporate Bank Wire</option>
                            <option value="cash">Cash in Vault</option>
                            <option value="card">Company Credit Card</option>
                            <option value="credit">Supplier 30-Day Credit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Procurement Notes</label>
                        <textarea name="notes" rows="2" placeholder="Inspection, shipping and carrier instructions..."
                                  class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
                    </div>
                </div>

                <div class="space-y-2 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal:</span>
                        <span class="font-mono font-bold">{{ $cur }}<span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Discount ({{ $cur }}):</span>
                        <input type="number" name="discount_amount" x-model.number="discount" @input="updateTotal()" min="0" step="0.01"
                               class="w-28 py-1 px-2 border border-slate-200 rounded-lg text-right font-mono text-xs bg-white">
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Tax / VAT ({{ $cur }}):</span>
                        <input type="number" name="tax_amount" x-model.number="tax" @input="updateTotal()" min="0" step="0.01"
                               class="w-28 py-1 px-2 border border-slate-200 rounded-lg text-right font-mono text-xs bg-white">
                    </div>
                    <div class="flex justify-between text-sm font-black text-[#172A4A] pt-2 border-t border-slate-200">
                        <span>Total PO Cost:</span>
                        <span class="text-[#D9902F]">{{ $cur }}<span x-text="totalCost.toFixed(2)"></span></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-700 pt-2 border-t border-slate-200">
                        <span class="font-bold">Initial Payment ({{ $cur }}):</span>
                        <input type="number" name="paid_amount" x-model.number="paid" min="0" step="0.01" required
                               class="w-28 py-1 px-2 border border-slate-300 rounded-lg text-right font-black text-xs text-slate-900 bg-white">
                    </div>
                    <div class="flex justify-between text-xs font-bold pt-1" :class="dueAmount > 0 ? 'text-rose-600' : 'text-emerald-600'">
                        <span>Balance Due:</span>
                        <span>{{ $cur }}<span x-text="dueAmount.toFixed(2)"></span></span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('purchases.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F59E0B] text-white text-xs font-bold hover:bg-amber-600 transition shadow-md shadow-[#F59E0B]/30 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Confirm Purchase Order</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
