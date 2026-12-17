<x-app-layout>
    <x-slot name="title">Procurement & Purchases</x-slot>
    <x-slot name="headerTitle">Procurement Orders & Inbound Freight</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Procurement</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_purchases'], 2) }}</h3>
            <span class="text-[10px] text-slate-500">Gross purchase orders</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Vendor Dues</span>
            <h3 class="text-xl font-black text-amber-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_due'], 2) }}</h3>
            <span class="text-[10px] text-amber-600 font-semibold">Payable to suppliers</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Orders</span>
            <h3 class="text-xl font-black text-rose-600 mt-1">{{ $metrics['pending_count'] }} <span class="text-xs font-bold text-slate-400">POs</span></h3>
            <span class="text-[10px] text-rose-600 font-semibold">Awaiting stock inbound</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Inbound</span>
                <p class="text-xs text-slate-500 mt-0.5">Replenish warehouse</p>
            </div>
            <a href="{{ route('purchases.create') }}" class="px-3.5 py-2 rounded-xl bg-[#F59E0B] text-white text-xs font-bold hover:bg-amber-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Create PO</span>
            </a>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] mb-6">
        <form method="GET" action="{{ route('purchases.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search PO #, supplier name, ref..."
                           class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#F59E0B] bg-slate-50">
                </div>
                <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-slate-50 text-slate-700">
                    <option value="">All Fulfillment Status</option>
                    <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="ordered" {{ request('status') === 'ordered' ? 'selected' : '' }}>Ordered</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('reports.export', ['type' => 'purchases']) }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('purchases.create') }}" class="px-3.5 py-2 rounded-xl bg-[#F59E0B] text-white text-xs font-bold hover:bg-amber-600 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>New Purchase Order</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">PO Number</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Supplier / Vendor</th>
                        <th class="py-3 px-4">Destination Warehouse</th>
                        <th class="py-3 px-4 text-right">Total Amount</th>
                        <th class="py-3 px-4 text-right">Paid</th>
                        <th class="py-3 px-4 text-right">Due</th>
                        <th class="py-3 px-4 text-center">Fulfillment</th>
                        <th class="py-3 px-4 text-center">Payment Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($purchases as $po)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#F59E0B]">
                                <a href="{{ route('purchases.show', $po->id) }}" class="hover:underline">{{ $po->purchase_no }}</a>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-slate-600">{{ $po->date }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $po->supplier->name ?? 'Direct Vendor' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $po->warehouse->name ?? 'Main WH' }}</td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($po->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-right text-emerald-600 font-bold"><span x-text="currencySymbol">$</span>{{ number_format($po->paid_amount, 2) }}</td>
                            <td class="py-3 px-4 text-right {{ $po->due_amount > 0 ? 'text-amber-600 font-bold' : 'text-slate-400' }}"><span x-text="currencySymbol">$</span>{{ number_format($po->due_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $po->status === 'received' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $po->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $po->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($po->payment_status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $po->payment_status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('purchases.show', $po->id) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-[#F59E0B] hover:bg-amber-50 transition inline-block">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-[#F59E0B] flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">No purchase orders available</p>
                                    <p class="text-xs text-slate-400 mt-1 mb-4">Create your first purchase order to procure denim fabric, zippers, or trims.</p>
                                    <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-amber-600 text-white text-xs font-bold transition shadow-xs">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        <span>Create Purchase Order</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($purchases->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
