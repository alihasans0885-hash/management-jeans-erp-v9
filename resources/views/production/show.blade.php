<x-app-layout>
    <x-slot name="title">Work Order {{ $production->order_no }} - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Manufacturing Work Order Details</x-slot>

    <!-- Top Action & Status Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-[#635BFF] flex items-center justify-center font-bold text-lg shadow-sm border border-indigo-100">
                <i data-lucide="factory" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $production->order_no }}</h2>
                    @if($production->status === 'completed')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Completed & Stocked</span>
                    @elseif($production->status === 'in_production')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">In Production</span>
                    @elseif($production->status === 'material_issued')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">Material Issued</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">Planned Batch</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 font-mono">Finished Good: {{ $production->product->name }} (SKU: {{ $production->product->sku }}) | Batch Size: {{ number_format($production->target_quantity) }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('production.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                All Orders
            </a>

            @if($production->status === 'planned')
                <button type="button" onclick="document.getElementById('issueModal').classList.remove('hidden')"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition flex items-center gap-2 shadow-sm">
                    <i data-lucide="package-minus" class="w-4 h-4"></i>
                    <span>Issue Materials from Store</span>
                </button>
            @endif

            @if(in_array($production->status, ['material_issued', 'in_production']))
                <button type="button" onclick="document.getElementById('qcModal').classList.remove('hidden')"
                        class="px-3.5 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-slate-900 transition flex items-center gap-2 shadow-sm">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    <span>Record QC</span>
                </button>

                <button type="button" onclick="document.getElementById('completeModal').classList.remove('hidden')"
                        class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-2 shadow-sm">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Complete Batch & Stock FG</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Production Stage Flow Timeline -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] mb-6">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Production Workflow Progression</h4>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <!-- Step 1: Planned -->
            <div class="p-3 rounded-xl border {{ $production->status ? 'border-[#635BFF] bg-indigo-50/40' : 'border-slate-200' }}">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Stage 1</span>
                    <i data-lucide="check-circle" class="w-3.5 h-3.5 text-[#635BFF]"></i>
                </div>
                <h5 class="text-xs font-bold text-slate-800 mt-1">Planned Order</h5>
                <p class="text-[10px] text-slate-500">Target: {{ number_format($production->target_quantity) }} Units</p>
            </div>

            <!-- Step 2: Material Issue -->
            @php
                $isIssued = in_array($production->status, ['material_issued', 'in_production', 'completed']);
            @endphp
            <div class="p-3 rounded-xl border {{ $isIssued ? 'border-blue-500 bg-blue-50/40' : 'border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Stage 2</span>
                    @if($isIssued)
                        <i data-lucide="check-circle" class="w-3.5 h-3.5 text-blue-600"></i>
                    @else
                        <i data-lucide="circle" class="w-3.5 h-3.5 text-slate-300"></i>
                    @endif
                </div>
                <h5 class="text-xs font-bold text-slate-800 mt-1">Material Requisition</h5>
                <p class="text-[10px] text-slate-500">From: {{ $production->rmWarehouse?->name ?? 'RM Store' }}</p>
            </div>

            <!-- Step 3: In Production -->
            @php
                $inProd = in_array($production->status, ['in_production', 'completed']);
            @endphp
            <div class="p-3 rounded-xl border {{ $inProd ? 'border-amber-500 bg-amber-50/40' : 'border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Stage 3</span>
                    @if($inProd)
                        <i data-lucide="check-circle" class="w-3.5 h-3.5 text-amber-600"></i>
                    @else
                        <i data-lucide="circle" class="w-3.5 h-3.5 text-slate-300"></i>
                    @endif
                </div>
                <h5 class="text-xs font-bold text-slate-800 mt-1">Assembly & Processing</h5>
                <p class="text-[10px] text-slate-500">Floor Technician Execution</p>
            </div>

            <!-- Step 4: Completed -->
            @php
                $isComp = $production->status === 'completed';
            @endphp
            <div class="p-3 rounded-xl border {{ $isComp ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Stage 4</span>
                    @if($isComp)
                        <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-600"></i>
                    @else
                        <i data-lucide="circle" class="w-3.5 h-3.5 text-slate-300"></i>
                    @endif
                </div>
                <h5 class="text-xs font-bold text-slate-800 mt-1">QC & Finished Goods</h5>
                <p class="text-[10px] text-slate-500">Into: {{ $production->warehouse?->name ?? 'FG Central' }}</p>
            </div>
        </div>
    </div>

    <!-- 4 Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Target vs Produced</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ number_format($production->produced_quantity) }} / {{ number_format($production->target_quantity) }}</h3>
            <span class="text-[10px] text-slate-500">{{ $production->scrap_quantity > 0 ? number_format($production->scrap_quantity).' Scrap units' : 'No defect reported' }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Material Cost</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($production->total_material_cost, 2) }}</h3>
            <span class="text-[10px] text-slate-500">{{ $production->materialIssues->count() }} items requisitioned</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Labor & Overhead</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($production->total_labor_cost + $production->total_overhead_cost, 2) }}</h3>
            <span class="text-[10px] text-slate-500">Labor: ${{ number_format($production->total_labor_cost,2) }} | Ovh: ${{ number_format($production->total_overhead_cost,2) }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Batch Valuation</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($production->total_production_cost, 2) }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">
                {{ $production->produced_quantity > 0 ? '$'.number_format($production->total_production_cost / $production->produced_quantity, 2).' / unit' : 'Pending batch completion' }}
            </span>
        </div>
    </div>

    <!-- Requisition & Material Issues Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden mb-6">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Raw Material Requisition & Store Issues</h4>
                <p class="text-xs text-slate-400">Automatically deducted from {{ $production->rmWarehouse?->name ?? 'Raw Materials Store' }} upon issuance</p>
            </div>
            <span class="text-xs font-bold text-[#635BFF] bg-indigo-50 px-2.5 py-1 rounded-lg">
                {{ $production->materialIssues->count() }} Materials Allocated
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Raw Material Component</th>
                        <th class="py-3 px-4 text-center">Required Qty</th>
                        <th class="py-3 px-4 text-center">Issued Qty</th>
                        <th class="py-3 px-4 text-center">Unit</th>
                        <th class="py-3 px-4 text-right">Unit Cost</th>
                        <th class="py-3 px-4 text-right">Total Cost</th>
                        <th class="py-3 px-4 text-center">Issue Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2]">
                    @forelse($production->materialIssues as $issue)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $issue->product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $issue->product->sku }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-700">
                                {{ number_format($issue->required_quantity, 3) }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-blue-600">
                                {{ number_format($issue->issued_quantity, 3) }}
                            </td>
                            <td class="py-3 px-4 text-center text-slate-500 font-medium">
                                {{ $issue->unit }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono text-slate-700">
                                <span x-text="currencySymbol">$</span>{{ number_format($issue->unit_cost, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                <span x-text="currencySymbol">$</span>{{ number_format($issue->total_cost, 2) }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($issue->issued_quantity > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">
                                        Issued to Floor
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                        Pending Requisition
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">
                                No raw material requirements generated yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quality Control (QC) Inspections Log -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden mb-6">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Quality Assurance (QA / QC) Inspection Records</h4>
                <p class="text-xs text-slate-400">Factory inspection logs and defect tolerances</p>
            </div>
            @if(in_array($production->status, ['material_issued', 'in_production']))
                <button type="button" onclick="document.getElementById('qcModal').classList.remove('hidden')"
                        class="text-xs font-bold text-[#635BFF] hover:underline flex items-center gap-1">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Log QC Inspection</span>
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-2.5 px-4">Inspection #</th>
                        <th class="py-2.5 px-4 text-center">Inspected Qty</th>
                        <th class="py-2.5 px-4 text-center">Passed Qty</th>
                        <th class="py-2.5 px-4 text-center">Rejected Qty</th>
                        <th class="py-2.5 px-4 text-center">Result</th>
                        <th class="py-2.5 px-4">Inspector</th>
                        <th class="py-2.5 px-4">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2]">
                    @forelse($production->inspections as $insp)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-2.5 px-4 font-mono font-bold text-slate-800">{{ $insp->inspection_no }}</td>
                            <td class="py-2.5 px-4 text-center font-bold">{{ number_format($insp->inspected_quantity) }}</td>
                            <td class="py-2.5 px-4 text-center font-bold text-emerald-600">{{ number_format($insp->passed_quantity) }}</td>
                            <td class="py-2.5 px-4 text-center font-bold text-rose-600">{{ number_format($insp->rejected_quantity) }}</td>
                            <td class="py-2.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $insp->status === 'passed' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ $insp->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-4 text-slate-700">{{ $insp->inspector?->name ?? 'QC Engineer' }}</td>
                            <td class="py-2.5 px-4 text-slate-500">{{ $insp->remarks ?? 'Standard criteria passed.' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">
                                No QC inspections logged yet for this batch.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modals -->
    <!-- Modal 1: Issue Materials -->
    <div id="issueModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-2">Issue Materials from Raw Material Store</h3>
            <p class="text-xs text-slate-500 mb-4">
                This will automatically deduct the required raw materials from the store inventory and mark this Work Order as <strong>In Production</strong>.
            </p>
            <form method="POST" action="{{ route('production.issue', $production->id) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Source RM Store</label>
                    <select name="rm_warehouse_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}" {{ $production->rm_warehouse_id == $wh->id ? 'selected' : '' }}>
                                {{ $wh->name }} ({{ $wh->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('issueModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">
                        Confirm & Issue Materials
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Record QC -->
    <div id="qcModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-2">Record Quality Control Inspection</h3>
            <p class="text-xs text-slate-500 mb-4">Log sampling checks, passed units, and defect rejects.</p>
            <form method="POST" action="{{ route('production.record-inspection', $production->id) }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Inspected Qty</label>
                        <input type="number" step="1" min="1" name="inspected_quantity" value="{{ $production->target_quantity }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Passed Qty</label>
                        <input type="number" step="1" min="0" name="passed_quantity" value="{{ $production->target_quantity }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-emerald-600">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rejected Qty</label>
                        <input type="number" step="1" min="0" name="rejected_quantity" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-rose-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">QC Decision</label>
                        <select name="status" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="passed">Passed (Approved)</option>
                            <option value="failed">Failed (Hold Batch)</option>
                            <option value="conditional">Conditional Approval</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Remarks</label>
                    <textarea name="remarks" rows="2" placeholder="Tolerances, finish quality, dimension check..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('qcModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-black">
                        Save QC Record
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: Complete Batch -->
    <div id="completeModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-2">Complete Batch & Stock Finished Goods</h3>
            <p class="text-xs text-slate-500 mb-4">
                This will finalize production, increase finished goods stock in <strong>{{ $production->warehouse?->name ?? 'FG Warehouse' }}</strong>, and post the manufacturing journal entry.
            </p>
            <form method="POST" action="{{ route('production.complete', $production->id) }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Produced Finished Qty <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="produced_quantity" value="{{ $production->target_quantity }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-black text-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Scrap / Defect Qty</label>
                        <input type="number" step="0.01" min="0" name="scrap_quantity" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-rose-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Actual Direct Labor (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="actual_labor_cost" value="{{ $production->actual_labor_cost }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Actual Overhead (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="actual_overhead_cost" value="{{ $production->actual_overhead_cost }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('completeModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">
                        Finalize & Stock to FG Store
                    </button>
                </div>
            </form>
        </div>
    </div>
    @if (auth()->user()->isSuperAdmin() && $production->status !== 'completed')
        <form method="POST" action="{{ route('production.correct', $production) }}" class="erp-pay">
            @csrf
            <h3>Super Admin correction</h3>
            <label>Target quantity<input type="number" name="target_quantity" min="1" step="any" value="{{ $production->target_quantity }}" required></label>
            <label>Due date<input type="date" name="due_date" value="{{ $production->due_date ? \Illuminate\Support\Carbon::parse($production->due_date)->toDateString() : '' }}"></label>
            <button type="submit">Save correction</button>
        </form>
        @if ($production->status === 'planned')
            <form method="POST" action="{{ route('production.destroy', $production) }}" class="erp-pay" onsubmit="return confirm('Delete this order?')">
                @csrf @method('DELETE')
                <button type="submit">Delete order</button>
            </form>
        @endif
    @endif
</x-app-layout>