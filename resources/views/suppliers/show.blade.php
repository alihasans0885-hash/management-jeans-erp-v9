<x-app-layout>
    <x-slot name="title">Vendor Profile – {{ $supplier->name }}</x-slot>
    <x-slot name="headerTitle">Supplier Ledger & Accounts Payable</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6" x-data="{ payModal: false }">
        <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Suppliers</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('suppliers.ledger', $supplier) }}" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="book-open" class="w-4 h-4"></i>
                <span>Ledger Statement</span>
            </a>
            <a href="{{ route('purchases.create') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="plus" class="w-4 h-4 text-slate-500"></i>
                <span>Create Purchase Order</span>
            </a>
            <button type="button" @click="payModal = true" class="px-3.5 py-2 rounded-xl bg-[#F59E0B] text-white text-xs font-bold hover:bg-amber-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="credit-card" class="w-4 h-4"></i>
                <span>Disburse Payment</span>
            </button>
        </div>

        <!-- PAY VENDOR MODAL -->
        <div x-show="payModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="payModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Disburse Supplier Payment</h3>
                    <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form action="{{ route('suppliers.payment', $supplier->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Disbursement Amount ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $supplier->current_balance }}" name="amount" value="{{ $supplier->current_balance }}" required
                               class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-900 font-bold text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-medium">
                            <option value="bank">Corporate Bank Wire</option>
                            <option value="cash">Cash in Vault</option>
                            <option value="card">Company Credit Card</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Bank Reference / Wire Confirmation #</label>
                        <input type="text" name="transaction_reference" placeholder="Wire transfer ID, check #..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Notes</label>
                        <textarea name="notes" rows="2" placeholder="Partial payment for outstanding PO orders..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="payModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-white font-bold hover:bg-amber-600 transition">Confirm Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Vendor Details Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $supplier->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $supplier->company_name ?? 'Vendor Entity' }} • Tax ID: {{ $supplier->tax_id ?? 'N/A' }}</p>
                <p class="text-xs text-slate-500">{{ $supplier->email ?? 'No email' }} • {{ $supplier->phone ?? 'No phone' }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Current Accounts Payable Due</span>
                <span class="text-2xl font-black text-amber-600">
                    <span x-text="currencySymbol">$</span>{{ number_format($supplier->current_balance, 2) }}
                </span>
                <p class="text-[11px] text-slate-400 mt-0.5">Payment Terms: Net 30 Days</p>
            </div>
        </div>

        <!-- Purchases List -->
        <div class="pt-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Purchase History</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-100">
                            <th class="pb-2">PO #</th>
                            <th class="pb-2">Date</th>
                            <th class="pb-2 text-right">PO Total</th>
                            <th class="pb-2 text-right">Paid</th>
                            <th class="pb-2 text-right">Balance Due</th>
                            <th class="pb-2 text-center">Fulfillment</th>
                            <th class="pb-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($supplier->purchases as $po)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-2.5 font-mono font-bold text-[#F59E0B]">{{ $po->purchase_no }}</td>
                                <td class="py-2.5 text-slate-600">{{ $po->date }}</td>
                                <td class="py-2.5 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($po->total_amount, 2) }}</td>
                                <td class="py-2.5 text-right text-emerald-600 font-bold"><span x-text="currencySymbol">$</span>{{ number_format($po->paid_amount, 2) }}</td>
                                <td class="py-2.5 text-right font-bold {{ $po->due_amount > 0 ? 'text-amber-600' : 'text-slate-400' }}"><span x-text="currencySymbol">$</span>{{ number_format($po->due_amount, 2) }}</td>
                                <td class="py-2.5 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $po->status === 'received' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $po->status }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('purchases.show', $po->id) }}" class="text-[#F59E0B] font-bold hover:underline">View PO</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">No purchase records found for this vendor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
