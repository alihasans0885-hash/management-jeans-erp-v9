<x-app-layout>
    <x-slot name="title">Create Work Order - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Initialize Production Work Order</x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('production.store') }}">
            @csrf

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] mb-6">
                <div class="flex items-center justify-between border-b border-[#E5EAF2] pb-4 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Work Order Requisition Parameters</h3>
                        <p class="text-xs text-slate-400">Select formulation recipe, target batch yield, and raw material issue store</p>
                    </div>
                    <a href="{{ route('production.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Back to List
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bill of Materials Formulation <span class="text-rose-500">*</span></label>
                        <select name="bom_id" id="bomSelect" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            <option value="">Select Formulation Recipe</option>
                            @foreach($boms as $bom)
                                <option value="{{ $bom->id }}" {{ (request('bom_id') == $bom->id) ? 'selected' : '' }} data-batch="{{ $bom->batch_size }}">
                                    {{ $bom->bom_no }} - {{ $bom->name }} (Output: {{ $bom->product->name }})
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400">Defines component ratios, labor, and overhead</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Production Quantity <span class="text-rose-500">*</span></label>
                        <input type="number" step="1" min="1" name="target_quantity" id="targetQty" required value="100"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#635BFF]">
                        <span class="text-[10px] text-slate-400">Total units planned for this production run</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Source Raw Materials Store (eStore) <span class="text-rose-500">*</span></label>
                        <select name="rm_warehouse_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}" {{ str_contains(strtolower($wh->name), 'raw') || str_contains(strtolower($wh->name), 'rm') ? 'selected' : '' }}>
                                    {{ $wh->name }} ({{ $wh->code }})
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400">Warehouse from which components will be requisitioned</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Destination Finished Goods Warehouse <span class="text-rose-500">*</span></label>
                        <select name="warehouse_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}" {{ str_contains(strtolower($wh->name), 'finish') || str_contains(strtolower($wh->name), 'fg') ? 'selected' : '' }}>
                                    {{ $wh->name }} ({{ $wh->code }})
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400">Warehouse that will receive completed stock upon QC approval</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Planned Start Date <span class="text-rose-500">*</span></label>
                        <input type="date" name="planned_start_date" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Due Date</label>
                        <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assigned Production Engineer / Supervisor</label>
                        <select name="assigned_engineer_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                            <option value="">Unassigned</option>
                            @foreach($engineers as $eng)
                                <option value="{{ $eng->id }}">{{ $eng->name }} ({{ $eng->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Special Manufacturing Instructions</label>
                    <textarea name="notes" rows="3" placeholder="Batch-specific notes, machine lineup, shift schedule, safety protocols..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#635BFF]"></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('production.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 shadow-md flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Initialize Work Order</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('bomSelect')?.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.batch) {
                document.getElementById('targetQty').value = opt.dataset.batch;
            }
        });
    </script>
</x-app-layout>