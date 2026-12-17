<x-app-layout>
    <x-slot name="title">Customer Statement – {{ $customer->name }}</x-slot>
    <x-slot name="headerTitle">Customer Ledger & Account Statement</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6" x-data="{ payModal: false }">
        <a href="{{ route('customers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Customers</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('customers.ledger', $customer) }}" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="book-open" class="w-4 h-4"></i>
                <span>Ledger Statement</span>
            </a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Print Statement</span>
            </button>
            <button type="button" @click="payModal = true" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="wallet" class="w-4 h-4"></i>
                <span>Collect Payment</span>
            </button>
        </div>

        <!-- PAYMENT COLLECTION MODAL -->
        <div x-show="payModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="payModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Record Customer Payment</h3>
                    <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form action="{{ route('customers.payment', $customer->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Amount to Collect ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $customer->current_balance }}" name="amount" value="{{ $customer->current_balance }}" required
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 font-bold text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-medium">
                            <option value="cash">Cash Received</option>
                            <option value="bank">Direct Bank Transfer</option>
                            <option value="bkash">bKash Merchant</option>
                            <option value="nagad">Nagad Merchant</option>
                            <option value="card">Credit Card POS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Transaction Reference #</label>
                        <input type="text" name="transaction_reference" placeholder="Check #, bank receipt, bKash TrxID..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Receipt Notes</label>
                        <textarea name="notes" rows="2" placeholder="Settlement for open invoices..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="payModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition">Confirm Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Client Header Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $customer->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $customer->company_name ?? 'Individual Retail Customer' }} • {{ $customer->city ?? 'City' }}</p>
                <p class="text-xs text-slate-500">{{ $customer->email ?? 'No email' }} • {{ $customer->phone ?? 'No phone' }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Current Ledger Balance Due</span>
                <span class="text-2xl font-black {{ $customer->current_balance > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    <span x-text="currencySymbol">$</span>{{ number_format($customer->current_balance, 2) }}
                </span>
                <p class="text-[11px] text-slate-400 mt-0.5">Credit Line: <span x-text="currencySymbol">$</span>{{ number_format($customer->credit_limit, 2) }}</p>
            </div>
        </div>

        <!-- Invoices List -->
        <div class="pt-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Recent Sales Invoices</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-100">
                            <th class="pb-2">Invoice #</th>
                            <th class="pb-2">Date</th>
                            <th class="pb-2 text-right">Invoice Total</th>
                            <th class="pb-2 text-right">Paid</th>
                            <th class="pb-2 text-right">Balance Due</th>
                            <th class="pb-2 text-center">Status</th>
                            <th class="pb-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($customer->sales as $sale)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-2.5 font-mono font-bold text-[#635BFF]">{{ $sale->invoice_no }}</td>
                                <td class="py-2.5 text-slate-600">{{ $sale->date }}</td>
                                <td class="py-2.5 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="py-2.5 text-right text-emerald-600 font-bold"><span x-text="currencySymbol">$</span>{{ number_format($sale->paid_amount, 2) }}</td>
                                <td class="py-2.5 text-right font-bold {{ $sale->due_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}"><span x-text="currencySymbol">$</span>{{ number_format($sale->due_amount, 2) }}</td>
                                <td class="py-2.5 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $sale->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($sale->payment_status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $sale->payment_status }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('sales.show', $sale->id) }}" class="text-[#635BFF] font-bold hover:underline">View Invoice</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">No invoices generated for this client yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
