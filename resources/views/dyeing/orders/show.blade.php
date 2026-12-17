<x-app-layout>
    <x-slot name="title">Dye Order {{ $order->order_no }} - JMCL</x-slot>
    <x-slot name="headerTitle">Garment Dyeing Order: {{ $order->order_no }}</x-slot>

    <!-- Top Action Banner -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="font-mono font-bold text-lg text-slate-900">{{ $order->order_no }}</span>
                @php
                    $stClass = match($order->status) {
                        'completed' => 'bg-emerald-50 text-emerald-600',
                        'in_progress' => 'bg-blue-50 text-blue-600 animate-pulse',
                        'shade_pending' => 'bg-purple-50 text-purple-600',
                        'redye' => 'bg-rose-50 text-rose-600',
                        default => 'bg-amber-50 text-amber-600',
                    };
                @endphp
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $stClass }}">
                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>
            <p class="text-xs text-slate-500">Batch: <strong class="text-slate-800">{{ $order->batch_no }}</strong> &bull; Color: <strong class="text-slate-800">{{ $order->color?->name }}</strong> &bull; Planned Date: {{ $order->planned_date }}</p>
        </div>

        <div class="flex items-center gap-2">
            @if($order->status === 'planned')
                <form action="{{ route('dyeing.orders.start', $order->id) }}" method="POST" onsubmit="return confirm('Start dyeing process and issue dyestuff from central store inventory?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white font-bold text-xs hover:bg-blue-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="play" class="w-4 h-4"></i>
                        <span>Start Dyeing & Issue Dyestuff</span>
                    </button>
                </form>
            @elseif($order->status === 'in_progress')
                <form action="{{ route('dyeing.orders.complete', $order->id) }}" method="POST" onsubmit="return confirm('Mark dyeing cycle complete and submit to Shade Approval?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-purple-600 text-white font-bold text-xs hover:bg-purple-700 transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Complete Cycle & Submit Shade Approval</span>
                    </button>
                </form>
            @elseif($order->status === 'shade_pending' || $order->status === 'redye')
                <button onclick="document.getElementById('dyeQcModal').classList.remove('hidden')" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Shade Approval & QC</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Batch & Recipe Parameters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Batch & Color Target</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Garment Quantity:</span>
                    <span class="font-bold text-slate-800">{{ number_format($order->garment_quantity) }} Pcs</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Batch Weight:</span>
                    <span class="font-bold text-slate-800">{{ $order->garment_weight_kg }} KG</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Target Color:</span>
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $order->color?->hex_code ?? '#2563EB' }}"></div>
                        <span class="font-bold text-slate-800">{{ $order->color?->name }}</span>
                    </div>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Target Shade:</span>
                    <span class="font-bold text-indigo-600">{{ $order->shade?->shade_name ?? 'Bulk Standard' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Dyeing Recipe Formulation</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Recipe Name:</span>
                    <span class="font-bold text-slate-800">{{ $order->recipe?->recipe_name ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Dye Process:</span>
                    <span class="font-bold text-purple-600">{{ $order->recipe?->process?->name ?? 'Reactive Dyeing' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Liquor Ratio:</span>
                    <span class="font-bold text-slate-800">1:{{ $order->recipe?->liquor_ratio ?? 8 }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Assigned Machine:</span>
                    <span class="font-bold text-slate-800">{{ $order->machine?->name ?? 'Dyeing Machine' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Costing & Shade Decision</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Total Dyestuff Cost:</span>
                    <span class="font-bold text-indigo-600 text-sm">${{ number_format($order->total_dye_cost, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Cost Per Garment:</span>
                    <span class="font-bold text-slate-800">${{ number_format($order->cost_per_garment, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Shade Matching:</span>
                    <span class="font-bold {{ $order->qc?->status === 'passed' ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $order->qc?->shade_match_rating ?? 'Awaiting Inspection' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Dyestuff & Chemicals Consumption Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden mb-6">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider">Automated Dyestuff Allocation & Inventory Deductions</h4>
            <span class="text-xs font-semibold text-slate-500">Linked to Central Item Master</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Dyestuff SKU</th>
                        <th class="py-3 px-4">Dye Name</th>
                        <th class="py-3 px-4 text-right">Planned (KG)</th>
                        <th class="py-3 px-4 text-right">Issued (KG)</th>
                        <th class="py-3 px-4 text-right">Unit Cost</th>
                        <th class="py-3 px-4 text-right">Total Valuation</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($order->consumptions as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $c->product?->sku }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">{{ $c->product?->name }}</td>
                            <td class="py-3 px-4 text-right font-medium text-slate-700">{{ number_format($c->planned_quantity, 2) }} KG</td>
                            <td class="py-3 px-4 text-right font-bold {{ $c->issued_quantity > 0 ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ number_format($c->issued_quantity, 2) }} KG
                            </td>
                            <td class="py-3 px-4 text-right text-slate-600">${{ number_format($c->unit_cost, 2) }}</td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">${{ number_format($c->total_cost, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $c->status === 'issued' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ strtoupper($c->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-slate-400">No dyestuff allocated to this order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Shade Approval & QC Modal -->
    <div id="dyeQcModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Dyeing Shade Approval & QC Decision</h4>
                <button type="button" onclick="document.getElementById('dyeQcModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('dyeing.orders.qc', $order->id) }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Date *</label>
                        <input type="date" name="inspection_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shade Match Decision *</label>
                        <select name="status" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="passed">Approved (Exact Match)</option>
                            <option value="redye">Re-Dye / Topping Required</option>
                            <option value="failed">Rejected (Off-Shade)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-700 mb-1">Inspected Qty *</label>
                        <input type="number" name="inspected_quantity" value="{{ $order->garment_quantity }}" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-700 mb-1">Passed Qty *</label>
                        <input type="number" name="passed_quantity" value="{{ $order->garment_quantity }}" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-700 mb-1">Re-Dye Qty</label>
                        <input type="number" name="rewash_redye_quantity" value="0" class="w-full text-xs rounded-xl border-slate-300">
                        <input type="hidden" name="rejected_quantity" value="0">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Spectrophotometer / Visual Grade *</label>
                    <select name="shade_match_rating" required class="w-full text-xs rounded-xl border-slate-300">
                        <option value="A Grade (Exact Standard Pass)">A Grade (Exact Standard Pass &bull; Delta E < 0.8)</option>
                        <option value="B Grade (Commercial Tolerance)">B Grade (Commercial Tolerance &bull; Delta E 0.8-1.2)</option>
                        <option value="C Grade (Off Shade)">C Grade (Off Shade / Light &bull; Delta E > 1.2)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Technical Remarks / Topping Notes</label>
                    <textarea name="action_taken" rows="2" placeholder="Levelness, tone deviation (redder/greener/yellower)..." class="w-full text-xs rounded-xl border-slate-300"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('dyeQcModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700 transition">Approve Shade & Save</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
