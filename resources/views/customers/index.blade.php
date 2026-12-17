<x-app-layout>
    <x-slot name="title">Customers & Due Ledger</x-slot>
    <x-slot name="headerTitle">Customer CRM & Accounts Receivable Ledger</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Clients Enrolled</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_customers'] }} <span class="text-xs font-bold text-slate-400">Accounts</span></h3>
            <span class="text-[10px] text-slate-500">Retail & enterprise clientele</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Outstanding Receivables</span>
            <h3 class="text-xl font-black text-rose-600 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($metrics['total_receivables'], 2) }}</h3>
            <span class="text-[10px] text-rose-600 font-semibold">Active customer ledger balances</span>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] mb-6">
        <form method="GET" action="{{ route('customers.index') }}" class="flex items-center justify-between gap-3">
            <div class="relative flex-1 max-w-sm">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name, company, phone..."
                       class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#635BFF] bg-slate-50">
            </div>
            <a href="{{ route('customers.create') }}" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Add Customer</span>
            </a>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Customer Name</th>
                        <th class="py-3 px-4">Company</th>
                        <th class="py-3 px-4">Contact Phone</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4 text-center">Invoices</th>
                        <th class="py-3 px-4 text-right">Credit Limit</th>
                        <th class="py-3 px-4 text-right">Current Due</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-bold text-slate-900">
                                <a href="{{ route('customers.show', $c->id) }}" class="hover:text-[#635BFF]">{{ $c->name }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $c->company_name ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $c->phone ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $c->email ?? '—' }}</td>
                            <td class="py-3 px-4 text-center font-bold text-slate-800">{{ $c->sales_count }}</td>
                            <td class="py-3 px-4 text-right text-slate-500"><span x-text="currencySymbol">$</span>{{ number_format($c->credit_limit, 2) }}</td>
                            <td class="py-3 px-4 text-right font-black {{ $c->current_balance > 0 ? 'text-rose-600' : 'text-slate-800' }}">
                                <span x-text="currencySymbol">$</span>{{ number_format($c->current_balance, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('customers.show', $c->id) }}" class="px-2.5 py-1 rounded-lg bg-purple-50 text-[#635BFF] font-bold hover:bg-purple-100 transition inline-flex items-center gap-1">
                                    <span>Statement</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($customers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
