<x-app-layout>
    <x-slot name="title">Dyeing Department Dashboard - JMCL</x-slot>
    <x-slot name="headerTitle">Garment Dyeing & Color Management System</x-slot>

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Garment Dyeing Production Operations</h3>
            <p class="text-xs text-slate-500">Color/Shade lab dips, reactive & sulphur dyeing formulations, shade matching approvals</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('dyeing.recipes.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="flask-conical" class="w-4 h-4 text-purple-600"></i>
                <span>Dye Recipes</span>
            </a>
            <a href="{{ route('dyeing.colors.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="palette" class="w-4 h-4 text-indigo-600"></i>
                <span>Colors & Shades</span>
            </a>
            <a href="{{ route('dyeing.orders.index') }}" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Dye Orders</span>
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
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Today's Dyeing</span>
            <span class="text-lg font-bold text-blue-600 mt-1 block">{{ $metrics['today_orders'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">In Progress</span>
            <span class="text-lg font-bold text-amber-600 mt-1 block">{{ $metrics['in_progress'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Shade Pending</span>
            <span class="text-lg font-bold text-purple-600 mt-1 block">{{ $metrics['shade_pending'] }}</span>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Re-Dye Req.</span>
            <span class="text-lg font-bold text-rose-600 mt-1 block">{{ $metrics['redye_count'] }}</span>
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
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Dyestuff Cost</span>
            <span class="text-lg font-bold text-indigo-600 mt-1 block"><span x-text="currencySymbol">৳</span>{{ number_format($metrics['total_dye_cost'], 2) }}</span>
        </div>
    </div>

    <!-- Color Standards & Machines Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Machines -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Garment Dyeing Machines</h4>
                <span class="text-[10px] bg-purple-50 text-purple-600 font-bold px-2 py-0.5 rounded-full">{{ $machines->count() }} Machines</span>
            </div>
            <div class="space-y-3">
                @forelse($machines as $m)
                    <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs">
                                <i data-lucide="waves" class="w-4 h-4"></i>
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
                    <p class="text-xs text-slate-400 text-center py-4">No dyeing machines found.</p>
                @endforelse
            </div>
        </div>

        <!-- Color Palette Standards -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Standard Production Colors & Lab Dips</h4>
                <a href="{{ route('dyeing.colors.index') }}" class="text-[10px] text-blue-600 font-bold hover:underline">Manage All &rarr;</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($colors->take(6) as $c)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl shrink-0 shadow-sm border border-slate-200" style="background-color: {{ $c->hex_code ?? '#3478F6' }}"></div>
                        <div class="overflow-hidden">
                            <span class="text-xs font-bold text-slate-800 block truncate">{{ $c->name }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $c->pantone_ref ?? $c->code }}</span>
                            <span class="text-[9px] text-indigo-600 font-semibold block mt-0.5">{{ $c->shades->count() }} Approved Shades</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Dyeing Orders Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider">Live Dyeing Batches & Shade Tracking</h4>
            <a href="{{ route('dyeing.orders.index') }}" class="text-xs font-bold text-blue-600 hover:underline">View All Dye Orders &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Dye Order #</th>
                        <th class="py-3 px-4">Color & Shade</th>
                        <th class="py-3 px-4">Dye Recipe</th>
                        <th class="py-3 px-4">Machine</th>
                        <th class="py-3 px-4 text-right">Quantity / Weight</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <a href="{{ route('dyeing.orders.show', $order->id) }}" class="font-mono font-bold text-blue-600 hover:underline">
                                    {{ $order->order_no }}
                                </a>
                                <span class="text-[10px] text-slate-400 block font-mono">Batch: {{ $order->batch_no }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-3.5 h-3.5 rounded-full border border-slate-200 shrink-0" style="background-color: {{ $order->color?->hex_code ?? '#2563EB' }}"></div>
                                    <div>
                                        <span class="font-bold text-slate-800 block">{{ $order->color?->name }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $order->shade?->shade_name ?? 'Standard Shade' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->recipe?->recipe_name ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{ $order->machine?->name ?? 'Garment Dyeing 200KG' }}</span>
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
                                <a href="{{ route('dyeing.orders.show', $order->id) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[10px] transition">
                                    Manage &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">
                                No dyeing batch orders created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
