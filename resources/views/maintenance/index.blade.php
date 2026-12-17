<x-app-layout>
    <x-slot name="title">Plant Maintenance & Machinery - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Industrial Plant Maintenance & Machinery Register</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Machinery</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_machines'] }} <span class="text-xs font-bold text-slate-400">Units</span></h3>
            <span class="text-[10px] text-slate-500">Plant production equipment</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Operational</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $metrics['operational_machines'] }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Running smoothly</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Under Maintenance</span>
            <h3 class="text-xl font-black text-amber-600 mt-1">{{ $metrics['under_maintenance'] }}</h3>
            <span class="text-[10px] text-amber-600 font-semibold">Service or breakdown hold</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Repair Costs</span>
            <h3 class="text-xl font-black text-[#635BFF] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_repair_cost'], 2) }}</h3>
            <span class="text-[10px] text-slate-500">Spares & technician labor</span>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div x-data="{ tab: 'machines' }">
        <div class="flex items-center justify-between border-b border-[#E5EAF2] mb-6">
            <div class="flex items-center gap-4">
                <button @click="tab = 'machines'" :class="tab === 'machines' ? 'border-[#635BFF] text-[#635BFF]' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="py-3 px-1 border-b-2 font-bold text-xs flex items-center gap-2 transition">
                    <i data-lucide="cpu" class="w-4 h-4"></i>
                    <span>Plant Machinery Register</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-indigo-50 text-[#635BFF]">{{ $machines->count() }}</span>
                </button>
                <button @click="tab = 'logs'" :class="tab === 'logs' ? 'border-[#635BFF] text-[#635BFF]' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="py-3 px-1 border-b-2 font-bold text-xs flex items-center gap-2 transition">
                    <i data-lucide="wrench" class="w-4 h-4"></i>
                    <span>Maintenance & Breakdown Logs</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-600">{{ $logs->total() }}</span>
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('machineModal').classList.remove('hidden')"
                        class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Register Machine</span>
                </button>
                <button type="button" onclick="document.getElementById('logModal').classList.remove('hidden')"
                        class="px-3.5 py-1.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
                    <span>Schedule Maintenance</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: Machines -->
        <div x-show="tab === 'machines'">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse($machines as $machine)
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] hover:border-indigo-200 transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700">
                                {{ $machine->machine_code }}
                            </span>
                            @if($machine->status === 'operational')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Operational</span>
                            @elseif($machine->status === 'breakdown')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">Breakdown</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">Under Service</span>
                            @endif
                        </div>

                        <h4 class="text-base font-black text-slate-900 mb-0.5">{{ $machine->name }}</h4>
                        <p class="text-xs text-slate-400 mb-3">{{ $machine->model ?? 'Heavy Industrial Machine' }} | {{ $machine->location ?? 'Line 1' }}</p>

                        <div class="space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Department:</span>
                                <span class="font-bold text-slate-800">{{ $machine->department }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Next Service Due:</span>
                                <span class="font-mono text-amber-600 font-bold">{{ $machine->next_maintenance_due ? $machine->next_maintenance_due->format('M d, Y') : 'Schedule Pending' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Maintenance History:</span>
                                <span class="font-bold text-[#635BFF]">{{ $machine->logs_count }} Logs</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white rounded-2xl p-8 text-center text-slate-400 border border-[#E5EAF2]">
                        <i data-lucide="cpu" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                        <p class="text-sm font-semibold">No plant machinery registered.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 2: Maintenance Logs -->
        <div x-show="tab === 'logs'" style="display: none;">
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                                <th class="py-3 px-4">Log #</th>
                                <th class="py-3 px-4">Machine</th>
                                <th class="py-3 px-4">Type & Title</th>
                                <th class="py-3 px-4">Technician</th>
                                <th class="py-3 px-4 text-right">Spares Cost</th>
                                <th class="py-3 px-4 text-right">Labor Cost</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF2]">
                            @forelse($logs as $log)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">{{ $log->log_no }}</td>
                                    <td class="py-3 px-4 font-bold text-slate-900">{{ $log->machine?->name ?? 'Plant Unit' }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-800">{{ $log->title }}</div>
                                        <span class="text-[10px] text-slate-400 uppercase">{{ $log->maintenance_type }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $log->technician?->name ?? 'In-House Eng' }}</td>
                                    <td class="py-3 px-4 text-right font-mono font-bold"><span x-text="currencySymbol">$</span>{{ number_format($log->spare_cost, 2) }}</td>
                                    <td class="py-3 px-4 text-right font-mono font-bold"><span x-text="currencySymbol">$</span>{{ number_format($log->labor_cost, 2) }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                            {{ $log->status === 'completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                            {{ $log->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if($log->status !== 'completed')
                                            <form method="POST" action="{{ route('maintenance.logs.complete', $log->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="action_taken" value="Repairs completed and machine calibrated to operational specs.">
                                                <button type="submit" class="px-2 py-1 rounded bg-emerald-50 text-emerald-600 hover:bg-emerald-100 font-bold text-[10px] transition">
                                                    Mark Completed
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-slate-400">No maintenance logs recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Modal: Register Machine -->
    <div id="machineModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Register Plant Machinery</h3>
            <p class="text-xs text-slate-500 mb-4">Add machine or equipment to factory asset register.</p>
            <form method="POST" action="{{ route('maintenance.machines.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Machine Code <span class="text-rose-500">*</span></label>
                        <input type="text" name="machine_code" required placeholder="MCH-CNC-01" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Machine Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="CNC Milling Center" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Department <span class="text-rose-500">*</span></label>
                        <input type="text" name="department" value="Production Floor" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Location</label>
                        <input type="text" name="location" placeholder="Line 2, Bay 4" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Criticality</label>
                        <select name="criticality" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="medium">Medium</option>
                            <option value="high">High Priority</option>
                            <option value="critical">Critical Line-Halt</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Next Service Due</label>
                        <input type="date" name="next_maintenance_due" value="{{ date('Y-m-d', strtotime('+3 months')) }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('machineModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">Save Machine</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Schedule Maintenance Log -->
    <div id="logModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Log Maintenance / Breakdown</h3>
            <p class="text-xs text-slate-500 mb-4">Schedule preventive service or record repair with spare parts consumption.</p>
            <form method="POST" action="{{ route('maintenance.logs.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Machine <span class="text-rose-500">*</span></label>
                        <select name="machine_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            @foreach($machines as $mch)
                                <option value="{{ $mch->id }}">{{ $mch->machine_code }} - {{ $mch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Type <span class="text-rose-500">*</span></label>
                        <select name="maintenance_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="preventive">Preventive Maintenance</option>
                            <option value="breakdown">Breakdown Repair</option>
                            <option value="corrective">Corrective Calibration</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Title / Issue Description <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Hydraulic pressure seal replacement & lube" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Consume Spare Part (Store)</label>
                        <select name="spare_product_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="">No Spare Part</option>
                            @foreach($spareParts as $sp)
                                <option value="{{ $sp->id }}">{{ $sp->name }} (${{ number_format($sp->cost_price,2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Spare Quantity</label>
                        <input type="number" step="1" min="0" name="spare_quantity" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-center font-bold">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Technician Labor Cost (<span x-text="currencySymbol">$</span>)</label>
                        <input type="number" step="0.01" min="0" name="labor_cost" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Scheduled Date</label>
                        <input type="date" name="scheduled_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('logModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">Save Log</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>