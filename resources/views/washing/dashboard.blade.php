<x-app-layout>
    <x-slot name="title">Washing Department Dashboard - JMCL</x-slot>
    <x-slot name="headerTitle">Industrial Denim Washing & Wet Processing</x-slot>

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Denim Washing Operations Hub</h3>
            <p class="text-xs text-slate-500">Real-time batch wash recipes, machine utilization, automated chemical issues & wash QC</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('washing.recipes.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="flask-conical" class="w-4 h-4 text-indigo-600"></i>
                <span>Wash Recipes</span>
            </a>
            <a href="{{ route('washing.processes.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="settings-2" class="w-4 h-4 text-slate-600"></i>
                <span>Process Master</span>
            </a>
            <a href="{{ route('washing.orders.index') }}" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Wash Orders</span>
            </a>
        </div>
    </div>

    <!-- KPI Metrics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Orders</span>
            <span class="text-lg font-bold text-slate-900 mt-1 block">{{ $metrics['total_orders'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Today's Batches</span>
            <span class="text-lg font-bold text-blue-600 mt-1 block">{{ $metrics['today_orders'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">In Progress</span>
            <span class="text-lg font-bold text-amber-600 mt-1 block">{{ $metrics['in_progress'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">QC Pending</span>
            <span class="text-lg font-bold text-purple-600 mt-1 block">{{ $metrics['qc_pending'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Rewash Req.</span>
            <span class="text-lg font-bold text-rose-600 mt-1 block">{{ $metrics['rewash_count'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Completed</span>
            <span class="text-lg font-bold text-emerald-600 mt-1 block">{{ $metrics['completed'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Garments Pcs</span>
            <span class="text-lg font-bold text-slate-900 mt-1 block">{{ number_format($metrics['total_garments']) }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Chemical Cost</span>
            <span class="text-lg font-bold text-indigo-600 mt-1 block"><span x-text="currencySymbol">৳</span>{{ number_format($metrics['total_wash_cost'], 2) }}</span>
        </div>
    </div>

    <!-- Active Machines & Processes Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Machine Utilization -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Washing Machines & Tumblers</h4>
                <span class="text-[10px] bg-blue-50 text-blue-600 font-bold px-2 py-0.5 rounded-full">{{ $machines->count() }} Machines</span>
            </div>
            <div class="space-y-3">
                @forelse($machines as $m)
                    <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                                <i data-lucide="cpu" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800 leading-tight">{{ $m->name }}</p>
                                <span class="text-[10px] text-slate-400">{{ $m->machine_code }} &bull; {{ $m->location }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $m->status === 'operational' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            {{ ucfirst($m->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No washing machines registered.</p>
                @endforelse
            </div>
        </div>

        <!-- Wash Processes Catalog -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Configured Washing Processes</h4>
                <a href="{{ route('washing.processes.index') }}" class="text-[10px] text-blue-600 font-bold hover:underline">Manage All &rarr;</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($processes->take(6) as $p)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-slate-800">{{ $p->name }}</span>
                            <span class="text-[9px] font-mono font-bold text-blue-600">{{ $p->code }}</span>
                        </div>
                        <p class="text-[10px] text-slate-500">{{ $p->standard_duration_minutes }} Mins &bull; {{ $p->standard_temp_celsius }}°C</p>
                        <span class="inline-block mt-2 text-[9px] font-semibold text-slate-400 bg-white px-1.5 py-0.5 rounded border border-slate-100">
                            {{ $p->recipes_count }} Recipes formulated
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Washing Batches Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider">Live Washing Batch Queue & Execution</h4>
            <a href="{{ route('washing.orders.index') }}" class="text-xs font-bold text-blue-600 hover:underline">View All Orders &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Order / Batch #</th>
                        <th class="py-3 px-4">Style & Buyer</th>
                        <th class="py-3 px-4">Wash Recipe</th>
                        <th class="py-3 px-4">Machine</th>
                        <th class="py-3 px-4 text-right">Garments / Weight</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <a href="{{ route('washing.orders.show', $order->id) }}" class="font-mono font-bold text-blue-600 hover:underline">
                                    {{ $order->order_no }}
                                </a>
                                <span class="text-[10px] text-slate-400 block font-mono">Batch: {{ $order->batch_no }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $order->style ?? '501 Slim Vintage' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $order->buyer ?? 'Levi Strauss' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->recipe?->recipe_name ?? 'Custom Recipe' }}</span>
                                <span class="text-[10px] text-slate-400 block">{{ $order->recipe?->wash_type }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->machine?->name ?? 'Front Belly 250KG' }}</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-800">
                                {{ number_format($order->garment_quantity) }} Pcs
                                <span class="text-[10px] text-slate-400 block">{{ $order->garment_weight_kg }} KG</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $stClass = match($order->status) {
                                        'completed' => 'bg-emerald-50 text-emerald-600',
                                        'in_progress' => 'bg-blue-50 text-blue-600 animate-pulse',
                                        'qc_pending' => 'bg-purple-50 text-purple-600',
                                        'rewash' => 'bg-rose-50 text-rose-600',
                                        default => 'bg-amber-50 text-amber-600',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $stClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('washing.orders.show', $order->id) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[10px] transition">
                                    Manage &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">
                                No washing batch orders created yet. Click "Wash Orders" to initialize a batch.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
