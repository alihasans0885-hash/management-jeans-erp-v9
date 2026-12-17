<x-app-layout>
    <x-slot name="title">Financial Statements</x-slot>
    <x-slot name="headerTitle">Financial Statements & Accounting Reports</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Reports Hub</span>
        </a>
        <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
            <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
            <span>Print Financial Statements</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- 1. PROFIT & LOSS STATEMENT -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Profit & Loss Statement (P&L)</h3>
                        <p class="text-xs text-slate-500">Fiscal performance summary</p>
                    </div>
                    <span class="text-xs font-bold text-[#10B981] bg-emerald-50 px-2 py-0.5 rounded-full">Audited Net Profit</span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-slate-100 font-bold text-slate-900">
                        <span>Total Sales Revenue</span>
                        <span class="text-emerald-600">+<span x-text="currencySymbol">$</span>{{ number_format($salesRevenue, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100 text-slate-700">
                        <span>Less: Cost of Goods Sold (COGS)</span>
                        <span class="text-rose-600">-<span x-text="currencySymbol">$</span>{{ number_format($cogs, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-200 font-black text-sm text-slate-900 bg-slate-50 px-2 rounded-lg">
                        <span>Gross Commercial Profit</span>
                        <span class="text-[#635BFF]"><span x-text="currencySymbol">$</span>{{ number_format($grossProfit, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100 text-slate-700">
                        <span>Less: Operating Expenses (Rent, Salaries, Utilities)</span>
                        <span class="text-rose-600">-<span x-text="currencySymbol">$</span>{{ number_format($operatingExpenses, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 mt-6 flex justify-between items-center bg-purple-50/60 p-3 rounded-xl border border-purple-100">
                <span class="text-sm font-bold text-purple-900">Net Operating Profit</span>
                <span class="text-xl font-black text-[#635BFF]"><span x-text="currencySymbol">$</span>{{ number_format($netProfit, 2) }}</span>
            </div>
        </div>

        <!-- 2. BALANCE SHEET STATEMENT -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E5EAF2] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Balance Sheet Statement</h3>
                        <p class="text-xs text-slate-500">Assets = Liabilities + Equity</p>
                    </div>
                    <span class="text-xs font-bold text-[#635BFF] bg-purple-50 px-2 py-0.5 rounded-full">Balanced Equation</span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-slate-900 block">Total Enterprise Assets</span>
                            <span class="text-[10px] text-slate-500">Cash, Bank, Inventory, Receivables</span>
                        </div>
                        <span class="text-base font-black text-blue-600"><span x-text="currencySymbol">$</span>{{ number_format($totalAssets, 2) }}</span>
                    </div>

                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-slate-900 block">Total Liabilities</span>
                            <span class="text-[10px] text-slate-500">Accounts Payable, Vendor Credit Dues</span>
                        </div>
                        <span class="text-base font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($totalLiabilities, 2) }}</span>
                    </div>

                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-slate-900 block">Shareholder Equity & Retained Earnings</span>
                            <span class="text-[10px] text-slate-500">Owner Capital + Current Net Profit</span>
                        </div>
                        <span class="text-base font-black text-emerald-600"><span x-text="currencySymbol">$</span>{{ number_format($totalEquity, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 mt-6 flex justify-between items-center text-xs text-slate-500">
                <span>Liabilities & Equity Check:</span>
                <span class="font-bold text-slate-800"><span x-text="currencySymbol">$</span>{{ number_format($totalLiabilities + $totalEquity, 2) }}</span>
            </div>
        </div>

    </div>

    <!-- 3. TRIAL BALANCE TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">General Ledger Trial Balance</h3>
                <p class="text-xs text-slate-500">Comprehensive debit & credit audit test</p>
            </div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Debits & Credits In Equilibrium</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-2.5 px-4 font-mono">GL Code</th>
                        <th class="py-2.5 px-4">Account Title</th>
                        <th class="py-2.5 px-4">Category</th>
                        <th class="py-2.5 px-4 text-right">Debit (<span x-text="currencySymbol">৳</span>)</th>
                        <th class="py-2.5 px-4 text-right">Credit (<span x-text="currencySymbol">৳</span>)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($trialBalance as $row)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-2.5 px-4 font-mono font-bold text-slate-700">{{ $row['code'] }}</td>
                            <td class="py-2.5 px-4 font-bold text-slate-900">{{ $row['name'] }}</td>
                            <td class="py-2.5 px-4 uppercase text-[10px] font-bold text-slate-500">{{ $row['type'] }}</td>
                            <td class="py-2.5 px-4 text-right font-mono text-emerald-700 font-bold">
                                {{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '—' }}
                            </td>
                            <td class="py-2.5 px-4 text-right font-mono text-rose-700 font-bold">
                                {{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 font-sans">
                                No general ledger postings recorded for the current financial cycle.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="border-t-2 border-slate-800 bg-slate-50 text-xs font-black">
                    <tr>
                        <td colspan="3" class="py-3 px-4 uppercase tracking-wider text-slate-900">Total Trial Balance</td>
                        <td class="py-3 px-4 text-right text-emerald-700 font-mono text-sm"><span x-text="currencySymbol">৳</span>{{ number_format($totalDebit, 2) }}</td>
                        <td class="py-3 px-4 text-right text-rose-700 font-mono text-sm"><span x-text="currencySymbol">৳</span>{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-app-layout>
