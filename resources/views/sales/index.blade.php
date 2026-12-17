<x-app-layout>
    <x-slot name="title">Sales & Invoices</x-slot>
    <x-slot name="headerTitle">Commercial Sales Orders & Dispatch</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Billed</span>
            <h3 class="text-xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_sales'], 2) }}</h3>
            <span class="text-[10px] text-slate-500">{{ $metrics['invoices_count'] }} Invoices issued</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Collected</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_paid'], 2) }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Cleared Payments</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Outstanding Receivables</span>
            <h3 class="text-xl font-black text-rose-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_due'], 2) }}</h3>
            <span class="text-[10px] text-rose-600 font-semibold">Customer Ledger Dues</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fast Sales</span>
                <p class="text-xs text-slate-500 mt-0.5">Use POS for walk-ins</p>
            </div>
            <a href="{{ route('pos.index') }}" class="px-3 py-2 rounded-xl bg-[#10B981] text-white text-xs font-bold hover:bg-emerald-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="calculator" class="w-4 h-4"></i>
                <span>Open POS</span>
            </a>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] mb-6">
        <form method="GET" action="{{ route('sales.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice #, customer name, phone..."
                           class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
                </div>
                <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-slate-50 text-slate-700">
                    <option value="">All Payment Status</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                </select>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('reports.export', ['type' => 'sales']) }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('sales.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Create Invoice</span>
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
                        <th class="py-3 px-4">Invoice No</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Warehouse</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Total Amount</th>
                        <th class="py-3 px-4 text-right">Paid</th>
                        <th class="py-3 px-4 text-right">Due</th>
                        <th class="py-3 px-4 text-center">Payment Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                <a href="{{ route('sales.show', $sale->id) }}" class="hover:underline">{{ $sale->invoice_no }}</a>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-slate-600">{{ $sale->date }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $sale->customer->name ?? 'Walk-in Customer' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $sale->warehouse->name ?? 'Main WH' }}</td>
                            <td class="py-3 px-4 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($sale->subtotal, 2) }}</td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($sale->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-right text-emerald-600 font-bold"><span x-text="currencySymbol">$</span>{{ number_format($sale->paid_amount, 2) }}</td>
                            <td class="py-3 px-4 text-right {{ $sale->due_amount > 0 ? 'text-rose-600 font-bold' : 'text-slate-400' }}"><span x-text="currencySymbol">$</span>{{ number_format($sale->due_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $sale->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($sale->payment_status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $sale->payment_status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('sales.show', $sale->id) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-[#635BFF] hover:bg-purple-50 transition inline-block">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#635BFF] flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="receipt" class="w-6 h-6"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">No sales transactions available</p>
                                    <p class="text-xs text-slate-400 mt-1 mb-4">Record commercial deliveries, dispatch challans, or POS checkout invoices.</p>
                                    <a href="{{ route('sales.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#635BFF] hover:bg-[#5249e0] text-white text-xs font-bold transition shadow-xs">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        <span>Create Sale / Invoice</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($sales->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
