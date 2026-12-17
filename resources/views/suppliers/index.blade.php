<x-app-layout>
    <x-slot name="title">Vendors & Suppliers</x-slot>
    <x-slot name="headerTitle">Supplier Procurement Master & Accounts Payable</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Suppliers Enrolled</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_suppliers'] }} <span class="text-xs font-bold text-slate-400">Vendors</span></h3>
            <span class="text-[10px] text-slate-500">Authorized manufacturing & distribution partners</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Accounts Payable (Dues)</span>
            <h3 class="text-xl font-black text-amber-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_payables'], 2) }}</h3>
            <span class="text-[10px] text-amber-600 font-semibold">Active supplier credit ledger dues</span>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] mb-6">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex items-center justify-between gap-3">
            <div class="relative flex-1 max-w-sm">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search vendor name, company, phone..."
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#EF4444] bg-slate-50">
            </div>
            <a href="{{ route('suppliers.create') }}" class="px-3.5 py-2 rounded-xl bg-[#EF4444] text-white text-xs font-bold hover:bg-rose-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Supplier</span>
            </a>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Vendor Name</th>
                        <th class="py-3 px-4">Company Entity</th>
                        <th class="py-3 px-4">Phone</th>
                        <th class="py-3 px-4">Tax / VAT ID</th>
                        <th class="py-3 px-4 text-center">Orders</th>
                        <th class="py-3 px-4 text-right">Payable Balance</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($suppliers as $s)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-bold text-slate-900">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="hover:text-[#EF4444]">{{ $s->name }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $s->company_name ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $s->phone ?? '—' }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500">{{ $s->tax_id ?? '—' }}</td>
                            <td class="py-3 px-4 text-center font-bold text-slate-800">{{ $s->purchases_count }}</td>
                            <td class="py-3 px-4 text-right font-black {{ $s->current_balance > 0 ? 'text-amber-600' : 'text-slate-800' }}">
                                <span x-text="currencySymbol">$</span>{{ number_format($s->current_balance, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('suppliers.show', $s->id) }}" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold hover:bg-amber-100 transition inline-flex items-center gap-1">
                                    <span>Vendor Ledger</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($suppliers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
