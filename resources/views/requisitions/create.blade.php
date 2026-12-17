<x-app-layout>
    <x-slot name="title">New Store Requisition - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Create Department Store Requisition</x-slot>

    <div class="max-w-4xl mx-auto" x-data="reqForm()">
        <form method="POST" action="{{ route('requisitions.store') }}">
            @csrf

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] mb-6">
                <div class="flex items-center justify-between border-b border-[#E5EAF2] pb-4 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Requisition Master Details</h3>
                        <p class="text-xs text-slate-400">Specify requesting department, target source warehouse, and priority</p>
                    </div>
                    <a href="{{ route('requisitions.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Back to List
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Requesting Department <span class="text-rose-500">*</span></label>
                        <select name="department" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            <option value="Production Floor">Production Floor</option>
                            <option value="Maintenance & Electrical">Maintenance & Electrical</option>
                            <option value="Packaging & Finishing">Packaging & Finishing</option>
                            <option value="Quality Assurance">Quality Assurance</option>
                            <option value="R&D / Product Engineering">R&D / Product Engineering</option>
                            <option value="General Admin & Facility">General Admin & Facility</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Source Store / Warehouse <span class="text-rose-500">*</span></label>
                        <select name="warehouse_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Priority Level <span class="text-rose-500">*</span></label>
                        <select name="priority" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            <option value="medium">Medium / Normal</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent / Line Halt</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Request Date <span class="text-rose-500">*</span></label>
                        <input type="date" name="request_date" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Required By Date</label>
                        <input type="date" name="required_date" value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Requisition Purpose / Justification</label>
                    <input type="text" name="purpose" placeholder="e.g. Assembly line replacement components for Batch WO-202611-002"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>

            <!-- Items Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] mb-6">
                <div class="flex items-center justify-between border-b border-[#E5EAF2] pb-4 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Requested Material Items</h3>
                        <p class="text-xs text-slate-400">Specify items and requested quantities from the store</p>
                    </div>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 rounded-xl bg-indigo-50 text-[#635BFF] hover:bg-indigo-100 text-xs font-bold flex items-center gap-1 transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Item</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <th class="py-2.5 px-3">Item / Material</th>
                                <th class="py-2.5 px-3 w-32">Requested Qty</th>
                                <th class="py-2.5 px-3 w-28">Unit</th>
                                <th class="py-2.5 px-3">Notes / Line Usage</th>
                                <th class="py-2.5 px-3 text-center w-12"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF2]">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="py-2.5 px-3">
                                        <select :name="'items['+index+'][product_id]'" x-model="item.product_id" @change="onProductSelect(index)" required
                                                class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-[#635BFF]">
                                            <option value="">Select Item</option>
                                            @foreach($products as $prod)
                                                <option value="{{ $prod->id }}" data-unit="{{ $prod->unit ?? 'Pcs' }}">
                                                    {{ $prod->name }} (SKU: {{ $prod->sku }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="number" step="0.01" min="0.001" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" required
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-center">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" :name="'items['+index+'][unit]'" x-model="item.unit" required
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs text-center font-medium">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" :name="'items['+index+'][notes]'" x-model="item.notes" placeholder="Optional notes"
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs">
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        <button type="button" @click="removeItem(index)" class="p-1 rounded-md text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('requisitions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 shadow-md flex items-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Submit Requisition</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        function reqForm() {
            return {
                items: [
                    { product_id: '', quantity: 1, unit: 'Pcs', notes: '' }
                ],
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, unit: 'Pcs', notes: '' });
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },
                removeItem(index) {
                    if (this.items.length > 1) {
                        this.items.splice(index, 1);
                    }
                },
                onProductSelect(index) {
                    const select = event.target;
                    const option = select.options[select.selectedIndex];
                    if (option && option.dataset) {
                        this.items[index].unit = option.dataset.unit || 'Pcs';
                    }
                }
            }
        }
    </script>
</x-app-layout>