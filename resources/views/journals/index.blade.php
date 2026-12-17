<x-app-layout>
    <x-slot name="title">Journal Entries</x-slot>
    <x-slot name="headerTitle">Double-Entry Accounting Journal Vouchers</x-slot>

    <!-- Top Action / Add Journal Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ journalModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">General Journal Ledger</h3>
            <p class="text-xs text-slate-500">Every debit and credit transaction recorded with balanced double-entry fidelity</p>
        </div>
        <button type="button" @click="journalModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>New Journal Voucher</span>
        </button>

        <!-- NEW JOURNAL ENTRY MODAL -->
        <div x-show="journalModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200" @click.away="journalModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Record Double-Entry Journal Voucher</h3>
                    <button type="button" @click="journalModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form action="{{ route('journals.store') }}" method="POST" class="space-y-4 text-xs" x-data="{
                    debitAcc: '{{ $accounts->first()->id ?? 1 }}',
                    creditAcc: '{{ $accounts->skip(1)->first()->id ?? 2 }}',
                    amount: 0
                }">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Voucher Date *</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Reference Code</label>
                            <input type="text" name="reference" placeholder="JV-ADJ-001" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Transaction Description *</label>
                        <input type="text" name="description" required placeholder="End-of-month adjustment, asset transfer..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>

                    <!-- Balanced Entries -->
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 space-y-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Balanced Double-Entry Allocation</span>

                        <div>
                            <label class="block font-bold text-emerald-700 mb-1">Debit Account (+)</label>
                            <select name="items[0][account_id]" x-model="debitAcc" class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-white font-medium">
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }} ({{ $acc->type }})</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="items[0][debit]" :value="amount">
                            <input type="hidden" name="items[0][credit]" value="0">
                        </div>

                        <div>
                            <label class="block font-bold text-rose-700 mb-1">Credit Account (-)</label>
                            <select name="items[1][account_id]" x-model="creditAcc" class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-white font-medium">
                                @foreach ($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }} ({{ $acc->type }})</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="items[1][debit]" value="0">
                            <input type="hidden" name="items[1][credit]" :value="amount">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Voucher Balancing Amount ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                            <input type="number" step="0.01" min="0.01" x-model.number="amount" required placeholder="0.00"
                                   class="w-full py-2 px-3 rounded-lg border border-slate-200 bg-white font-black text-sm text-slate-900">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="journalModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Post Journal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Journal Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Entry #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Description</th>
                        <th class="py-3 px-4">Debit Accounts</th>
                        <th class="py-3 px-4">Credit Accounts</th>
                        <th class="py-3 px-4 text-right">Balanced Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($journals as $j)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">{{ $j->entry_no }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $j->date }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $j->reference ?? '—' }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900 max-w-xs">{{ $j->description }}</td>
                            <td class="py-3 px-4 text-emerald-700">
                                @foreach ($j->items->where('debit', '>', 0) as $it)
                                    <div>{{ $it->account->name ?? 'Account' }}: <strong>{{ $org['currency_symbol'] ?? '৳' }}{{ number_format($it->debit, 2) }}</strong></div>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-rose-700">
                                @foreach ($j->items->where('credit', '>', 0) as $it)
                                    <div>{{ $it->account->name ?? 'Account' }}: <strong>{{ $org['currency_symbol'] ?? '৳' }}{{ number_format($it->credit, 2) }}</strong></div>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($j->total_debit, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No manual journal entries recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($journals->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $journals->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
