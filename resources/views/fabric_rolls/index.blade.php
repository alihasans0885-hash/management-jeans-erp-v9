<x-app-layout>
    <x-slot name="title">Fabric Roll Barcode Management - Jeans ERP</x-slot>
    <x-slot name="headerTitle">Denim & Fabric Rolls Barcode Inventory</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Fabric Rolls</span>
                <h3 class="text-2xl font-black text-[#1B2B45] mt-1">{{ number_format($metrics['total_rolls']) }}</h3>
                <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Serialized roll barcodes</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="scroll" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Yards in Rolls</span>
                <h3 class="text-2xl font-black text-[#16A36A] mt-1">{{ number_format($metrics['total_yards'], 1) }}</h3>
                <span class="text-[11px] text-[#16A36A] font-semibold mt-0.5 inline-block">Active unconsumed balance</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#16A36A]">
                <i data-lucide="ruler" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Available for Issue</span>
                <h3 class="text-2xl font-black text-[#3478F6] mt-1">{{ number_format($metrics['available_rolls']) }}</h3>
                <span class="text-[11px] text-[#3478F6] font-semibold mt-0.5 inline-block">Full unbroken rolls</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Partially Consumed</span>
                <h3 class="text-2xl font-black text-[#E7A33E] mt-1">{{ number_format($metrics['partially_used']) }}</h3>
                <span class="text-[11px] text-[#E7A33E] font-semibold mt-0.5 inline-block">Active cutting table rolls</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-[#E7A33E]">
                <i data-lucide="scissors" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-xl p-4 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6">
        <form method="GET" action="{{ route('fabric-rolls.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Roll #, Barcode, Shade, Lot..."
                           class="w-full pl-8 pr-3.5 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                </div>

                <select name="status" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Statuses</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available (Uncut)</option>
                    <option value="partially_used" {{ request('status') === 'partially_used' ? 'selected' : '' }}>Partially Used</option>
                    <option value="consumed" {{ request('status') === 'consumed' ? 'selected' : '' }}>Consumed</option>
                </select>

                <select name="warehouse" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Warehouses</option>
                    @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}" {{ request('warehouse') == $wh->id ? 'selected' : '' }}>{{ $wh->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('scanner.index') }}" class="px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="scan-barcode" class="w-3.5 h-3.5"></i>
                    <span>Roll Barcode Scanner</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Rolls Table -->
    <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F4F7FB]/70 border-b border-[#E5EAF1] text-[11px] uppercase tracking-wider text-[#738198] font-bold">
                        <th class="py-3 px-4">Roll ID & Barcode</th>
                        <th class="py-3 px-4">Fabric Name & Type</th>
                        <th class="py-3 px-4">Color & Shade</th>
                        <th class="py-3 px-4">Lot / Batch</th>
                        <th class="py-3 px-4">Specs (GSM & Width)</th>
                        <th class="py-3 px-4 text-center">Remaining / Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                    @forelse($rolls as $roll)
                        <tr class="hover:bg-[#F4F7FB]/50 transition group">
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-[#3478F6]">{{ $roll->roll_no }}</span>
                                <span class="block font-mono text-[10px] text-[#738198]">{{ $roll->barcode }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-[#1B2B45]">{{ $roll->fabric_name }}</div>
                                <div class="text-[10px] text-[#738198]">{{ $roll->fabric_type }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#1B2B45]">{{ $roll->color }}</div>
                                <div class="text-[10px] text-[#3478F6] font-medium">{{ $roll->shade }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono text-[11px] text-[#738198]">
                                <div>{{ $roll->lot_number }}</div>
                                <div class="text-[10px]">{{ $roll->batch_number }}</div>
                            </td>
                            <td class="py-3 px-4 text-[#738198]">
                                <div>{{ $roll->gsm }}</div>
                                <div class="text-[10px]">{{ $roll->width }}</div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="font-black text-sm text-[#1B2B45]">{{ (float)$roll->remaining_length }} <span class="text-[10px] font-bold text-[#738198]">Yds</span></div>
                                <div class="text-[10px] text-[#738198]">Orig: {{ (float)$roll->original_length }} Yds</div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($roll->status === 'available')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20">Available</span>
                                @elseif($roll->status === 'partially_used')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7A33E]/10 text-[#E7A33E] border border-[#E7A33E]/20">Partial Cut</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-[#738198]">Consumed</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('barcodes.print', ['target_type' => 'fabric_roll', 'target_id' => $roll->id, 'size' => '70x50', 'copies' => 1]) }}"
                                   target="_blank"
                                   class="px-2.5 py-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#1B2B45] font-bold text-[10px] transition inline-flex items-center gap-1 shadow-2xs">
                                    <i data-lucide="printer" class="w-3 h-3 text-[#3478F6]"></i>
                                    <span>Print Tag</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-[#738198]">
                                <i data-lucide="scroll" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                <p class="text-sm font-bold text-[#1B2B45]">No fabric rolls registered in this filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rolls->hasPages())
            <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/30">
                {{ $rolls->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
