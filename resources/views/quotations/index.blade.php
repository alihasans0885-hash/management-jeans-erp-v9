<x-app-layout>
    <x-slot name="title">Quotations & Estimates</x-slot>
    <x-slot name="headerTitle">Quotations, Price Estimates & Proposals</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Commercial Price Proposals</h3>
            <p class="text-xs text-slate-500">Draft proposals, track acceptance and convert into sales orders with one click</p>
        </div>
        <a href="{{ route('quotations.create') }}" class="px-3.5 py-2 rounded-xl bg-[#8B5CF6] text-white text-xs font-bold hover:bg-purple-700 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>New Quotation</span>
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Quotation #</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Valid Until</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Total Amount</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($quotations as $q)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#8B5CF6]">
                                <a href="{{ route('quotations.show', $q->id) }}" class="hover:underline">{{ $q->quotation_no }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $q->date }}</td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $q->expiry_date ?? '30 Days' }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $q->customer->name ?? 'Client' }}</td>
                            <td class="py-3 px-4 text-right text-slate-600"><span x-text="currencySymbol">$</span>{{ number_format($q->subtotal, 2) }}</td>
                            <td class="py-3 px-4 text-right font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($q->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $q->status === 'converted' ? 'bg-emerald-100 text-emerald-700' : ($q->status === 'approved' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $q->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('quotations.show', $q->id) }}" class="px-2.5 py-1 rounded-lg bg-purple-50 text-[#8B5CF6] font-bold hover:bg-purple-100 transition inline-flex items-center gap-1">
                                    <span>View</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">No quotations generated yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($quotations->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
