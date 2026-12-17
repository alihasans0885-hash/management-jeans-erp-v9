<x-app-layout>
    <x-slot name="title">Quality Control & Assurance - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Quality Control (QA / QC) & Inspection Directory</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Inspections</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_inspections'] }}</h3>
            <span class="text-[10px] text-slate-500">Incoming, batch & finished goods</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Passed Criteria</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $metrics['passed_inspections'] }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Approved for inventory / dispatch</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Failed / Rejections</span>
            <h3 class="text-xl font-black text-rose-600 mt-1">{{ $metrics['failed_rejected'] }}</h3>
            <span class="text-[10px] text-rose-600 font-semibold">Defect or rework hold</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Inspection</span>
                <p class="text-xs text-slate-500 mt-0.5">Record QC testing result</p>
            </div>
            <button type="button" onclick="document.getElementById('qcModal').classList.remove('hidden')"
                    class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Log QC</span>
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <h4 class="text-sm font-bold text-slate-800">Inspection Log Registry</h4>
            <button type="button" onclick="document.getElementById('qcModal').classList.remove('hidden')"
                    class="px-3 py-1.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Record Inspection</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Inspection #</th>
                        <th class="py-3 px-4">Batch / Product</th>
                        <th class="py-3 px-4 text-center">Inspected</th>
                        <th class="py-3 px-4 text-center">Passed</th>
                        <th class="py-3 px-4 text-center">Rejected</th>
                        <th class="py-3 px-4 text-center">Result</th>
                        <th class="py-3 px-4">Inspector</th>
                        <th class="py-3 px-4">Remarks</th>
                        <th class="py-3 px-4 text-right">Certificate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2] text-slate-700">
                    @forelse($inspections as $insp)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                {{ $insp->inspection_no }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $insp->productionOrder?->product?->name ?? 'Manufactured Batch' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">Work Order: {{ $insp->productionOrder?->order_no }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-bold">{{ number_format($insp->inspected_quantity) }}</td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-600">{{ number_format($insp->passed_quantity) }}</td>
                            <td class="py-3 px-4 text-center font-bold text-rose-600">{{ number_format($insp->rejected_quantity) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $insp->status === 'passed' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-rose-50 text-rose-600 border border-rose-200' }}">
                                    {{ $insp->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $insp->inspector?->name ?? 'QC Engineer' }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-xs truncate">
                                {{ $insp->remarks ?? 'Standard parameters checked.' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('qc.certificate', $insp->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 font-bold text-[10px] text-slate-700 inline-flex items-center gap-1">
                                    <i data-lucide="printer" class="w-3 h-3 text-slate-500"></i>
                                    <span>Cert Slip</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">
                                <i data-lucide="check-square" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p class="text-sm font-semibold">No quality inspection logs found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inspections->hasPages())
            <div class="p-4 border-t border-[#E5EAF2]">
                {{ $inspections->links() }}
            </div>
        @endif
    </div>

    <!-- Modal: Record QC -->
    <div id="qcModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Record Quality Inspection</h3>
            <p class="text-xs text-slate-500 mb-4">Sample evaluation of production order or incoming inventory.</p>
            <form method="POST" action="{{ route('qc.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Target Production Order <span class="text-rose-500">*</span></label>
                    <select name="production_order_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-[#635BFF]">
                        @foreach($productionOrders as $po)
                            <option value="{{ $po->id }}">{{ $po->order_no }} - {{ $po->product?->name }} ({{ number_format($po->target_quantity) }} Units)</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Inspected Sample Qty <span class="text-rose-500">*</span></label>
                        <input type="number" step="1" min="1" name="inspected_quantity" value="50" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Passed Units <span class="text-rose-500">*</span></label>
                        <input type="number" step="1" min="0" name="passed_quantity" value="50" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-emerald-600">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rejected Units</label>
                        <input type="number" step="1" min="0" name="rejected_quantity" value="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-rose-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Decision Status</label>
                        <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                            <option value="passed">Passed (Approved)</option>
                            <option value="failed">Failed (Quarantine)</option>
                            <option value="conditional">Conditional Acceptance</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Notes / Defect Types</label>
                    <textarea name="remarks" rows="2" placeholder="Voltage test, dimension tolerances, optical alignment..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('qcModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">
                        Save Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>