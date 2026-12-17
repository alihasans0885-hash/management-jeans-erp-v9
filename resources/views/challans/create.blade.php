<x-app-layout>
    <x-slot name="title">Create Delivery Challan</x-slot>
    <x-slot name="headerTitle">Generate Delivery Challan</x-slot>

    <div class="max-w-3xl mx-auto" x-data="{
        items: [{ product_id: '{{ $products->first()->id ?? 1 }}', quantity: 1 }],
        products: {{ json_encode($products) }},
        addItem() {
            this.items.push({ product_id: this.products[0]?.id || 1, quantity: 1 });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        }
    }">
        <div class="mb-4">
            <a href="{{ route('challans.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Challans</span>
            </a>
        </div>

        <form action="{{ route('challans.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 sm:p-8 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-bold text-slate-900">Delivery Challan & Dispatch Order</h3>
                <p class="text-xs text-slate-500">Record package handover to carrier and generate official gate pass.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Customer / Recipient *</label>
                    <select name="customer_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? 'Client' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Dispatch Warehouse *</label>
                    <select name="warehouse_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Challan Date *</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Carrier / Courier Name</label>
                    <input type="text" name="carrier_name" placeholder="FedEx, DHL, SA Paribahan, In-house..." class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tracking / Consignment #</label>
                    <input type="text" name="tracking_no" placeholder="Waybill number..." class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Destination Delivery Address *</label>
                <textarea name="delivery_address" rows="2" required placeholder="Full physical street delivery address..." class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs bg-slate-50"></textarea>
            </div>

            <!-- Items -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">Dispatched Items</label>
                    <button type="button" @click="addItem()" class="px-2.5 py-1 rounded-lg bg-purple-50 text-[#635BFF] hover:bg-purple-100 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Row</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center bg-slate-50/70 p-3 rounded-xl border border-slate-200/80">
                            <div class="sm:col-span-8">
                                <select :name="'items['+index+'][product_id]'" x-model="item.product_id"
                                        class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800">
                                    <template x-for="p in products" :key="p.id">
                                        <option :value="p.id" x-text="p.name + ' (' + p.sku + ')'"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="sm:col-span-3">
                                <input type="number" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" min="1" step="1"
                                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-200 text-xs bg-white text-slate-800 text-center font-bold">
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

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('challans.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#101B2D] text-white text-xs font-bold hover:bg-slate-800 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Generate Challan</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
