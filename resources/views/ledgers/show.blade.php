<x-app-layout>
    <x-slot name="title">{{ $partyType }} Ledger – {{ $partyName }}</x-slot>
    <x-slot name="headerTitle">{{ $partyType }} Ledger Statement</x-slot>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to {{ $partyName }}</span>
            </a>
            <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
                <input type="date" name="from" value="{{ $from }}" class="px-2.5 py-1.5 rounded-lg border border-[#DEE4EE] bg-white">
                <span class="text-slate-400">to</span>
                <input type="date" name="to" value="{{ $to }}" class="px-2.5 py-1.5 rounded-lg border border-[#DEE4EE] bg-white">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#254B85] text-white font-bold">Filter</button>
                @if($from || $to)
                    <a href="{{ url()->current() }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-semibold">Reset</a>
                @endif
            </form>
        </div>

        {{-- Party Summary Header --}}
        <div class="bg-white rounded-2xl border border-[#DEE4EE] p-5 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#D9902F]">{{ $partyType }}</span>
                <h2 class="text-xl font-extrabold text-[#172A4A]">{{ $partyName }}</h2>
                <p class="text-xs text-[#5B6B85] mt-0.5">{{ implode(' • ', $partyMeta) ?: 'Registered ERP Party' }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4 text-right">
                <div class="bg-[#F8FAFC] px-4 py-2.5 rounded-xl border border-[#DEE4EE]">
                    <span class="block text-[10px] font-bold uppercase text-[#5B6B85]">Total Billed</span>
                    <strong class="text-sm font-mono text-[#172A4A]">{{ $cur }}{{ number_format($totalDebit, 2) }}</strong>
                </div>
                <div class="bg-[#F8FAFC] px-4 py-2.5 rounded-xl border border-[#DEE4EE]">
                    <span class="block text-[10px] font-bold uppercase text-[#5B6B85]">Total Paid</span>
                    <strong class="text-sm font-mono text-emerald-600">{{ $cur }}{{ number_format($totalCredit, 2) }}</strong>
                </div>
                <div class="bg-[#172A4A] px-4 py-2.5 rounded-xl text-white">
                    <span class="block text-[10px] font-bold uppercase text-[#E9BD7C]">Net Balance Due</span>
                    <strong class="text-sm font-mono">{{ $cur }}{{ number_format($closingBalance, 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- Ledger Table (Auto-exportable to Excel & PDF via erp-export.js) --}}
        <div class="bg-white rounded-2xl border border-[#DEE4EE] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Reference #</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3 text-right">Billed ({{ $cur }})</th>
                            <th class="px-4 py-3 text-right">Paid ({{ $cur }})</th>
                            <th class="px-4 py-3 text-right">Running Due ({{ $cur }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($entries as $row)
                            <tr>
                                <td class="px-4 py-3 font-mono text-slate-600">{{ $row['date'] }}</td>
                                <td class="px-4 py-3 font-mono font-bold text-[#254B85]">
                                    <a href="{{ $row['url'] }}" class="hover:underline">{{ $row['ref'] }}</a>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $row['description'] }}</td>
                                <td class="px-4 py-3 text-right font-mono">{{ number_format($row['debit'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-mono text-emerald-600">{{ number_format($row['credit'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-[#172A4A]">{{ number_format($row['balance'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No ledger transactions found for the selected period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
