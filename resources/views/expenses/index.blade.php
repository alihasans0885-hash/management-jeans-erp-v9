<x-app-layout>
    <x-slot name="title">Daily Expenses</x-slot>
    <x-slot name="headerTitle">Daily Operating Expenses</x-slot>

    <!-- Top Action / Add Expense Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ expenseModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Operating Cost & Expense Log</h3>
            <p class="text-xs text-slate-500">Record utilities, logistics, maintenance and administrative disbursements</p>
        </div>
        <button type="button" @click="expenseModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Log Daily Expense</span>
        </button>

        <!-- ADD EXPENSE MODAL -->
        <div x-show="expenseModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="expenseModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Log Daily Operating Expense</h3>
                    <button type="button" @click="expenseModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form action="{{ route('expenses.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Expense Title *</label>
                        <input type="text" name="title" required placeholder="e.g. Server rack backup battery replacement" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Category</label>
                            <select name="expense_category" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                                <option value="Office Rent & Utilities">Office Rent & Utilities</option>
                                <option value="Logistics & Courier">Logistics & Courier</option>
                                <option value="Hardware Maintenance">Hardware Maintenance</option>
                                <option value="Software & Cloud Subscriptions">Software Subscriptions</option>
                                <option value="Refreshments & Office Supplies">Office Supplies</option>
                                <option value="Other Operating Expense">Other Operating Expense</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Disbursement Account *</label>
                            <select name="account_id" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Amount ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                            <input type="number" step="0.01" min="0.01" name="amount" required placeholder="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Expense Date *</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                            <option value="cash">Cash Voucher</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="card">Company Debit Card</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Description / Memo</label>
                        <textarea name="description" rows="2" placeholder="Vendor invoice receipt details..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="expenseModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Record Expense</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Ref #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Title & Description</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Paid Via</th>
                        <th class="py-3 px-4 text-right">Amount</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $exp)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-600">{{ $exp->reference_no ?? 'EXP-' . $exp->id }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $exp->date }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $exp->title }}</span>
                                <span class="text-[10px] text-slate-400">{{ $exp->description }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 font-medium">{{ $exp->expense_category }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $exp->account->name ?? 'Cash' }}</td>
                            <td class="py-3 px-4 text-right font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($exp->amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-700">
                                    {{ $exp->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No daily expenses logged.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($expenses->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
