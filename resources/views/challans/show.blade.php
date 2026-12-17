<x-app-layout>
    <x-slot name="title">Delivery Challan #{{ $challan->challan_no }}</x-slot>
    <x-slot name="headerTitle">Challan #{{ $challan->challan_no }}</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('challans.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Challans</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('documents.a4', ['type' => 'challan', 'id' => $challan->id]) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>A4 PDF Challan</span>
            </a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Print Challan / Gate Pass</span>
            </button>
        </div>
    </div>

    <!-- Challan Document Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-8 max-w-4xl mx-auto printable-card">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-slate-200">
            <div>
                <span class="text-xl font-bold tracking-tight text-slate-900">Ino<span class="text-[#635BFF]">Manage</span> ERP</span>
                <p class="text-xs text-slate-500 mt-1">Delivery Challan & Dispatch Gate Pass</p>
                <p class="text-xs text-slate-500">Source WH: <strong class="text-slate-800">{{ $challan->warehouse->name ?? 'Main WH' }}</strong></p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Delivery Challan</span>
                <h2 class="text-2xl font-black font-mono text-[#635BFF] mt-0.5">{{ $challan->challan_no }}</h2>
                <div class="text-xs text-slate-500 mt-2 space-y-0.5">
                    <p>Dispatch Date: <strong class="text-slate-800">{{ $challan->date }}</strong></p>
                    <p>Carrier: <strong class="text-slate-800">{{ $challan->carrier_name ?? 'In-house' }}</strong></p>
                    <p>Tracking #: <strong class="font-mono text-slate-800">{{ $challan->tracking_no ?? 'N/A' }}</strong></p>
                </div>
            </div>
        </div>

        <div class="py-6 border-b border-slate-200 text-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Deliver To</span>
            <h4 class="text-sm font-bold text-slate-900">{{ $challan->customer->name ?? 'Customer' }}</h4>
            <p class="text-slate-600 font-medium mt-1">Destination Address: {{ $challan->delivery_address }}</p>
            <p class="text-slate-500">Phone: {{ $challan->customer->phone ?? 'N/A' }}</p>
        </div>

        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-200">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Item Dispatched</th>
                        <th class="pb-2 font-mono">SKU Code</th>
                        <th class="pb-2 text-center">Quantity Dispatched</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($challan->items as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 font-bold text-slate-900">{{ $item->product->name ?? 'Item' }}</td>
                            <td class="py-3 font-mono text-slate-500">{{ $item->product->sku ?? '—' }}</td>
                            <td class="py-3 text-center font-black text-slate-900">{{ (int)$item->quantity }} {{ $item->product->unit ?? 'Pcs' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 pt-12 grid grid-cols-2 gap-8 text-xs text-center text-slate-500">
            <div>
                <div class="w-48 mx-auto border-b border-slate-300 pb-1"></div>
                <span class="text-[11px] font-bold text-slate-700 mt-1 block">Warehouse Dispatcher Signature</span>
            </div>
            <div>
                <div class="w-48 mx-auto border-b border-slate-300 pb-1"></div>
                <span class="text-[11px] font-bold text-slate-700 mt-1 block">Customer Received By (Name & Sign)</span>
            </div>
        </div>
    </div>
</x-app-layout>
