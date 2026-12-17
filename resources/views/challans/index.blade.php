<x-app-layout>
    <x-slot name="title">Delivery Challans</x-slot>
    <x-slot name="headerTitle">Logistics & Delivery Challans</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Delivery Challan Documents</h3>
            <p class="text-xs text-slate-500">Dispatch notes, carrier tracking and proof-of-delivery receipts</p>
        </div>
        <a href="{{ route('challans.create') }}" class="px-3.5 py-2 rounded-xl bg-[#101B2D] text-white text-xs font-bold hover:bg-slate-800 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>New Delivery Challan</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Challan #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Warehouse</th>
                        <th class="py-3 px-4">Carrier / Courier</th>
                        <th class="py-3 px-4 font-mono">Tracking #</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($challans as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('challans.show', $c->id) }}" class="hover:underline">{{ $c->challan_no }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $c->date }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $c->customer->name ?? 'Client' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $c->warehouse->name ?? 'Main WH' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $c->carrier_name ?? 'In-house' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500">{{ $c->tracking_no ?? '—' }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                    {{ $c->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('challans.show', $c->id) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-[#635BFF] hover:bg-purple-50 transition inline-block">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No delivery challans issued yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($challans->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $challans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
