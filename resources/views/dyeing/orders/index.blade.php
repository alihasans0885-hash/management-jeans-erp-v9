<x-app-layout>
    <x-slot name="title">Dyeing Orders - JMCL Industrial ERP</x-slot>
    <x-slot name="headerTitle">Garment Dyeing Production Orders & Batch Queue</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Garment Dyeing Batch Queue</h3>
            <p class="text-xs text-slate-500">Plan batch dyeing, reserve dyestuff & salts, and verify spectrophotometer shade matching</p>
        </div>
        <button onclick="document.getElementById('createDyeOrderModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Initialize Dye Order</span>
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Dye Order #</th>
                        <th class="py-3 px-4">Batch No</th>
                        <th class="py-3 px-4">Color & Shade Target</th>
                        <th class="py-3 px-4">Dye Recipe</th>
                        <th class="py-3 px-4">Machine</th>
                        <th class="py-3 px-4 text-right">Quantity / Weight</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">
                                <a href="{{ route('dyeing.orders.show', $order->id) }}" class="hover:underline">{{ $order->order_no }}</a>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">{{ $order->batch_no }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-3.5 h-3.5 rounded-full border border-slate-200 shrink-0" style="background-color: {{ $order->color?->hex_code ?? '#2563EB' }}"></div>
                                    <div>
                                        <span class="font-bold text-slate-800 block">{{ $order->color?->name }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $order->shade?->shade_name ?? 'Standard Production' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->recipe?->recipe_name ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->machine?->name ?? 'Garment Dyeing 200KG' }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="font-bold text-slate-900 block">{{ number_format($order->garment_quantity) }} Pcs</span>
                                <span class="text-[10px] text-slate-400">{{ $order->garment_weight_kg }} KG</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $stClass = match($order->status) {
                                        'completed' => 'bg-emerald-50 text-emerald-600',
                                        'in_progress' => 'bg-blue-50 text-blue-600 animate-pulse',
                                        'shade_pending' => 'bg-purple-50 text-purple-600',
                                        'redye' => 'bg-rose-50 text-rose-600',
                                        default => 'bg-amber-50 text-amber-600',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $stClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('dyeing.orders.show', $order->id) }}" class="px-3 py-1 rounded-lg bg-blue-600 text-white font-bold text-[10px] hover:bg-blue-700 transition">
                                    Process &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <i data-lucide="waves" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                <p class="font-medium text-slate-700">No dyeing batch orders found.</p>
                                <p class="text-[11px] text-slate-400 mt-1 mb-3">Initialize a new dye order to start fabric color dyeing.</p>
                                <button type="button" @click="createModal = true" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-purple-600 text-white text-xs font-bold hover:bg-purple-700 transition shadow-xs cursor-pointer">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Create Dye Order</span>
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Create Modal -->
    <div id="createDyeOrderModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Initialize Dyeing Batch Order</h4>
                <button type="button" onclick="document.getElementById('createDyeOrderModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('dyeing.orders.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batch Number *</label>
                        <input type="text" name="batch_no" value="DYE-BAT-{{ date('Ymd') }}-{{ rand(10, 99) }}" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Select Dye Recipe *</label>
                        <select name="dye_recipe_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Recipe --</option>
                            @foreach($recipes as $r)
                                <option value="{{ $r->id }}">{{ $r->recipe_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color Standard *</label>
                        <select name="color_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Color --</option>
                            @foreach($colors as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Shade Standard</label>
                        <select name="shade_id" class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Standard Bulk Shade --</option>
                            @foreach($shades as $s)
                                <option value="{{ $s->id }}">{{ $s->shade_name }} ({{ $s->shade_code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assigned Machine *</label>
                        <select name="machine_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Machine --</option>
                            @foreach($machines as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->machine_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dye Material Warehouse *</label>
                        <select name="warehouse_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Warehouse --</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Garment Quantity (Pcs) *</label>
                        <input type="number" name="garment_quantity" value="200" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Total Weight (KG) *</label>
                        <input type="number" step="0.1" name="garment_weight_kg" value="100" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Planned Date *</label>
                        <input type="date" name="planned_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Operator</label>
                        <select name="operator_id" class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Select Operator --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createDyeOrderModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save & Reserve Dyestuff</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
