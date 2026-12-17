<x-app-layout>
    <x-slot name="title">Bank & MFS Accounts</x-slot>
    <x-slot name="headerTitle">Banking, Mobile Financial Services & Chart of Accounts</x-slot>

    <!-- Top Liquidity Summary -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" x-data="{ transferModal: false, addAccModal: false }">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Liquid Funds Available</span>
            <h2 class="text-3xl font-black text-slate-900 mt-1"><span x-text="currencySymbol">$</span>{{ number_format($totalLiquidity, 2) }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Aggregate cash in vault, corporate banks, and digital payment gateways</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="transferModal = true" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="arrow-left-right" class="w-4 h-4 text-[#635BFF]"></i>
                <span>Fund Transfer</span>
            </button>
            <button type="button" @click="addAccModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Account</span>
            </button>
        </div>

        <!-- FUND TRANSFER MODAL -->
        <div x-show="transferModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="transferModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Transfer Funds Between Accounts</h3>
                    <button type="button" @click="transferModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('accounts.transfer') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">From Account (Source)</label>
                        <select name="from_account_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                            @foreach ($bankAccounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }} (Bal: ${{ number_format($acc->current_balance, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">To Account (Destination)</label>
                        <select name="to_account_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                            @foreach ($bankAccounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Transfer Amount ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                        <input type="number" step="0.01" min="0.01" name="amount" required placeholder="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Transfer Memo / Ref</label>
                        <input type="text" name="notes" placeholder="e.g. Daily cash vault deposit..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="transferModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Confirm Transfer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ADD ACCOUNT MODAL -->
        <div x-show="addAccModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="addAccModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Add Account to Ledger</h3>
                    <button type="button" @click="addAccModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('accounts.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Account Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Standard Chartered Operating" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">GL Account Code *</label>
                            <input type="text" name="code" required placeholder="1050" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Primary Type *</label>
                            <select name="type" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                                <option value="asset">Asset</option>
                                <option value="liability">Liability</option>
                                <option value="equity">Equity</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Subcategory Type</label>
                            <select name="subtype" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                                <option value="bank">Bank Account</option>
                                <option value="cash">Cash in Vault</option>
                                <option value="mfs">bKash / Nagad / MFS</option>
                                <option value="operating_expense">Operating Expense</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Opening Balance ({{ $org['currency_symbol'] ?? '৳' }})</label>
                            <input type="number" step="0.01" name="opening_balance" value="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-mono">
                        </div>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="addAccModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Save Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Active Liquid Accounts Grid -->
    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Liquid Bank & Digital Accounts</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @forelse ($bankAccounts as $acc)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">{{ $acc->code }} • {{ $acc->subtype }}</span>
                        <h4 class="text-sm font-bold text-slate-900 mt-0.5">{{ $acc->name }}</h4>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-[#635BFF] flex items-center justify-center">
                        <i data-lucide="landmark" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="pt-2 border-t border-slate-100 flex items-baseline justify-between">
                    <span class="text-[10px] text-slate-400 uppercase font-semibold">Balance:</span>
                    <span class="text-lg font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($acc->current_balance, 2) }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-full py-8 text-center bg-white rounded-2xl border border-[#E5EAF2] text-slate-400">
                <i data-lucide="wallet" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                <p class="text-xs font-semibold text-slate-600">No financial transactions have been recorded yet.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Click 'Add Account' to register a new bank, cash vault, or digital payment gateway.</p>
            </div>
        @endforelse
    </div>

    <!-- Chart of Accounts Master Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">General Ledger Chart of Accounts</h3>
            <span class="text-xs font-semibold text-slate-400">{{ $accounts->count() }} Accounts</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4 font-mono">GL Code</th>
                        <th class="py-3 px-4">Account Title</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Subtype</th>
                        <th class="py-3 px-4 text-right">Opening Balance</th>
                        <th class="py-3 px-4 text-right">Current Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($accounts as $acc)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-800">{{ $acc->code }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $acc->name }}</td>
                            <td class="py-3 px-4 uppercase font-bold text-[10px]
                                {{ $acc->type === 'asset' ? 'text-blue-600' : ($acc->type === 'liability' ? 'text-rose-600' : ($acc->type === 'income' ? 'text-emerald-600' : 'text-slate-600')) }}">
                                {{ $acc->type }}
                            </td>
                            <td class="py-3 px-4 text-slate-500">{{ $acc->subtype ?? '—' }}</td>
                            <td class="py-3 px-4 text-right text-slate-400 font-mono"><span x-text="currencySymbol">$</span>{{ number_format($acc->opening_balance, 2) }}</td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($acc->current_balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
