<x-app-layout>
    <x-slot name="title">Shop-Floor Progress Tracker</x-slot>
    <x-slot name="headerTitle">Denim Shop-Floor &amp; Stage Progress Board</x-slot>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-[#DEE4EE] shadow-xs">
            <div>
                <h2 class="text-lg font-extrabold text-[#172A4A]">Live Shop-Floor Production Tracker</h2>
                <p class="text-xs text-[#5B6B85] mt-0.5">Monitor cutting, sewing, washing, QC, and packing progress across active jeans batches.</p>
            </div>
            <a href="{{ route('production.create') }}" class="px-4 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New Production Order</span>
            </a>
        </div>

        {{-- Summary KPIs --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-[#DEE4EE] shadow-xs">
                <span class="text-[11px] font-bold uppercase text-[#5B6B85]">Total Target</span>
                <strong class="block text-2xl font-extrabold text-[#172A4A] mt-1">{{ number_format($summary['total_target']) }} <small class="text-xs font-semibold text-slate-400">pcs</small></strong>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#DEE4EE] shadow-xs">
                <span class="text-[11px] font-bold uppercase text-[#5B6B85]">Total Produced</span>
                <strong class="block text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($summary['total_produced']) }} <small class="text-xs font-semibold text-slate-400">pcs</small></strong>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#DEE4EE] shadow-xs">
                <span class="text-[11px] font-bold uppercase text-[#5B6B85]">Active Floor Batches</span>
                <strong class="block text-2xl font-extrabold text-[#254B85] mt-1">{{ $summary['active_lines'] }}</strong>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#DEE4EE] shadow-xs">
                <span class="text-[11px] font-bold uppercase text-[#5B6B85]">Completed Batches</span>
                <strong class="block text-2xl font-extrabold text-[#D9902F] mt-1">{{ $summary['completed'] }}</strong>
            </div>
        </div>

        {{-- Visual Progress Table --}}
        <div class="bg-white rounded-2xl border border-[#DEE4EE] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3">Order #</th>
                            <th class="px-4 py-3">Style / Product</th>
                            <th class="px-4 py-3">Stage</th>
                            <th class="px-4 py-3">Progress</th>
                            <th class="px-4 py-3 text-right">Produced / Target</th>
                            <th class="px-4 py-3 text-right">Update Floor Progress</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            @php
                                $pct = $order->target_quantity > 0 ? min(100, round(($order->produced_quantity / $order->target_quantity) * 100)) : 0;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-[#254B85]">
                                    <a href="{{ route('production.show', $order) }}" class="hover:underline">{{ $order->order_no }}</a>
                                </td>
                                <td class="px-4 py-3 font-bold text-[#172A4A]">{{ $order->product?->name ?? 'Garment Batch' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#E7EEF9] text-[#254B85]">
                                        {{ $stages[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 min-w-[150px]">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-[#254B85]' }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="font-mono font-bold text-[11px] text-slate-600">{{ $pct }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">
                                    {{ number_format($order->produced_quantity) }} / {{ number_format($order->target_quantity) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('floor-tracker.update', $order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <select name="status" class="py-1 px-2 text-[11px] rounded-lg border border-slate-200 bg-slate-50">
                                            @foreach($stages as $k => $label)
                                                <option value="{{ $k }}" @selected($order->status === $k)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="produced_quantity" value="{{ (int)$order->produced_quantity }}" min="0" class="w-16 py-1 px-2 text-[11px] text-right font-mono rounded-lg border border-slate-200">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#254B85] text-white text-[11px] font-bold hover:bg-[#1B3A6B]">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No production orders found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
