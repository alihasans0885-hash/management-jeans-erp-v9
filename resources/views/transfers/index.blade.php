<x-app-layout>
    <x-slot name="title">Stock Transfers</x-slot>
    <x-slot name="headerTitle">Inter-Warehouse Stock Movements</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Transfer Manifests</h3>
            <p class="text-xs text-slate-500">Track and dispatch inventory balance between regional facilities</p>
        </div>
        <a href="{{ route('transfers.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Initiate Stock Transfer</span>
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Tracking #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">From Warehouse</th>
                        <th class="py-3 px-4">Destination Warehouse</th>
                        <th class="py-3 px-4">Product Transferred</th>
                        <th class="py-3 px-4 text-center">Quantity</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Initiator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transfers as $tx)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">{{ $tx->tracking_no }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $tx->transfer_date }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $tx->fromWarehouse->name ?? 'WH-A' }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $tx->toWarehouse->name ?? 'WH-B' }}</td>
                            <td class="py-3 px-4">
                                @foreach ($tx->items as $item)
                                    <span class="block font-medium text-slate-900">{{ $item->product->name ?? 'Item' }}</span>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900">
                                @foreach ($tx->items as $item)
                                    <span>{{ (int)$item->quantity }}</span>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                    {{ $tx->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $tx->initiator->name ?? 'Manager' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No stock transfers recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transfers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $transfers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
