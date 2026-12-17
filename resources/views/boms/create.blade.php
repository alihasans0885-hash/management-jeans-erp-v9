<x-app-layout>
    <x-slot name="title">Create Bill of Materials - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">New Product Formulation (BOM)</x-slot>

    <div class="max-w-5xl mx-auto" x-data="bomForm()">
        <form method="POST" action="{{ route('boms.store') }}">
            @csrf

            <!-- Header Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] mb-6">
                <div class="flex items-center justify-between border-b border-[#E5EAF2] pb-4 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Formulation Master Details</h3>
                        <p class="text-xs text-slate-400">Specify the finished good output, standard batch size, and operational cost rollups</p>
                    </div>
                    <a href="{{ route('boms.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Back to List
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Finished Good (Output) <span class="text-rose-500">*</span></label>
                        <select name="product_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            <option value="">Select Finished Product</option>
                            @foreach($finishedGoods as $fg)
                                <option value="{{ $fg->id }}">{{ $fg->name }} (SKU: {{ $fg->sku }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Formulation Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Standard Commercial Assembly Spec"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Version <span class="text-rose-500">*</span></label>
                        <input type="text" name="version" required value="1.0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-semibold focus:ring-2 focus:ring-[#635BFF]">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Standard Batch Output Quantity <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" min="1" name="batch_size" x-model.number="batchSize" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#635BFF]">
                        <span class="text-[10px] text-slate-400">Expected completed units per batch run</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Standard Labor Cost (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="labor_cost" x-model.number="laborCost"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#635BFF]">
                        <span class="text-[10px] text-slate-400">Direct assembly & technician man-hours</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Factory Overhead Cost (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="overhead_cost" x-model.number="overheadCost"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#635BFF]">
                        <span class="text-[10px] text-slate-400">Electricity, machinery depreciation, tooling</span>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Engineering Instructions / Notes</label>
                    <textarea name="notes" rows="2" placeholder="Standard operating guidelines, machine calibration, quality parameters..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#635BFF]"></textarea>
                </div>
            </div>

            <!-- Recipe Components Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] mb-6">
                <div class="flex items-center justify-between border-b border-[#E5EAF2] pb-4 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Raw Materials & Sub-Assemblies</h3>
                        <p class="text-xs text-slate-400">Drawn from eStore/RM warehouse for each batch production</p>
                    </div>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 rounded-xl bg-indigo-50 text-[#635BFF] hover:bg-indigo-100 text-xs font-bold flex items-center gap-1 transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Raw Material</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <th class="py-2.5 px-3">Raw Material / Component</th>
                                <th class="py-2.5 px-3 w-28">Quantity</th>
                                <th class="py-2.5 px-3 w-24">Unit</th>
                                <th class="py-2.5 px-3 w-24">Wastage %</th>
                                <th class="py-2.5 px-3 text-right w-28">Unit Cost</th>
                                <th class="py-2.5 px-3 text-right w-32">Total Cost</th>
                                <th class="py-2.5 px-3 text-center w-12"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF2]">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="py-2.5 px-3">
                                        <select :name="'items['+index+'][product_id]'" x-model="item.product_id" @change="onProductSelect(index)" required
                                                class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-[#635BFF]">
                                            <option value="">Select Material Component</option>
                                            @foreach($rawMaterials as $rm)
                                                <option value="{{ $rm->id }}" data-cost="{{ $rm->cost_price }}" data-unit="{{ $rm->unit ?? 'Unit' }}">
                                                    {{ $rm->name }} (SKU: {{ $rm->sku }}) - ${{ number_format($rm->cost_price, 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="number" step="0.001" min="0.0001" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" required
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-center">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" :name="'items['+index+'][unit]'" x-model="item.unit" required placeholder="Kg/Pcs"
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs text-center font-medium">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="number" step="0.1" min="0" :name="'items['+index+'][wastage_percent]'" x-model.number="item.wastage_percent"
                                               class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs text-center">
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-700">
                                        <span x-text="currencySymbol">$</span><span x-text="item.unit_cost.toFixed(2)"></span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-black text-slate-900">
                                        <span x-text="currencySymbol">$</span><span x-text="(item.quantity * item.unit_cost * (1 + (item.wastage_percent||0)/100)).toFixed(2)"></span>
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

                <!-- Cost Summary Card -->
                <div class="mt-6 pt-4 border-t border-[#E5EAF2] grid grid-cols-1 sm:grid-cols-4 gap-4 bg-slate-50/70 p-4 rounded-xl">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400">Total Material Cost</span>
                        <div class="text-base font-black text-slate-900 mt-0.5"><span x-text="currencySymbol">$</span><span x-text="totalMaterialCost().toFixed(2)"></span></div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400">Labor + Overhead</span>
                        <div class="text-base font-black text-slate-900 mt-0.5"><span x-text="currencySymbol">$</span><span x-text="(laborCost + overheadCost).toFixed(2)"></span></div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400">Total Batch Cost</span>
                        <div class="text-base font-black text-[#635BFF] mt-0.5"><span x-text="currencySymbol">$</span><span x-text="totalBatchCost().toFixed(2)"></span></div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400">Unit Production Cost</span>
                        <div class="text-base font-black text-emerald-600 mt-0.5"><span x-text="currencySymbol">$</span><span x-text="unitCost().toFixed(2)"></span> / unit</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('boms.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 shadow-md flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Save Formulation (BOM)</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        function bomForm() {
            return {
                batchSize: 100,
                laborCost: 0,
                overheadCost: 0,
                items: [
                    { product_id: '', quantity: 1, unit: 'Unit', wastage_percent: 0, unit_cost: 0 }
                ],
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, unit: 'Unit', wastage_percent: 0, unit_cost: 0 });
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
                        this.items[index].unit_cost = parseFloat(option.dataset.cost || 0);
                        this.items[index].unit = option.dataset.unit || 'Unit';
                    }
                },
                totalMaterialCost() {
                    return this.items.reduce((sum, item) => {
                        const qty = parseFloat(item.quantity) || 0;
                        const cost = parseFloat(item.unit_cost) || 0;
                        const waste = parseFloat(item.wastage_percent) || 0;
                        return sum + (qty * cost * (1 + waste/100));
                    }, 0);
                },
                totalBatchCost() {
                    return this.totalMaterialCost() + (parseFloat(this.laborCost) || 0) + (parseFloat(this.overheadCost) || 0);
                },
                unitCost() {
                    const size = parseFloat(this.batchSize) || 1;
                    return size > 0 ? this.totalBatchCost() / size : 0;
                }
            }
        }
    </script>
</x-app-layout>