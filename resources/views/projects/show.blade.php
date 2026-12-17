<x-app-layout>
    <x-slot name="title">Project #{{ $project->code }}</x-slot>
    <x-slot name="headerTitle">{{ $project->name }} – Job Costing</x-slot>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6" x-data="{ costModal: false }">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Projects</span>
        </a>
        <button type="button" @click="costModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Cost Item</span>
        </button>

        <!-- ADD COST MODAL -->
        <div x-show="costModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="costModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Add Material / Labor Cost</h3>
                    <button type="button" @click="costModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('projects.cost', $project->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Cost Type</label>
                            <select name="cost_type" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                                <option value="material">Raw Materials</option>
                                <option value="labor">Technician Labor</option>
                                <option value="expense">Permits & Subcontractors</option>
                                <option value="other">Other Expense</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Cost Amount ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                            <input type="number" step="0.01" min="0.01" name="amount" required placeholder="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Cost Description *</label>
                        <input type="text" name="description" required placeholder="e.g. 24-port PoE patch cables and fiber transceivers" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Date Incurred *</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="costModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Record Cost</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Project Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs font-mono font-bold text-[#635BFF]">{{ $project->code }}</span>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5">{{ $project->name }}</h2>
                <p class="text-xs text-slate-500 mt-1">Client: <strong class="text-slate-800">{{ $project->customer->name ?? 'Internal Project' }}</strong></p>
            </div>
            <div class="flex items-center gap-6 text-xs">
                <div>
                    <span class="text-slate-400 font-bold block">Contract Budget</span>
                    <span class="text-lg font-black text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($project->budget, 2) }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block">Total Incurred Cost</span>
                    <span class="text-lg font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($project->cost, 2) }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block">Operating Profit</span>
                    <span class="text-lg font-black text-emerald-600"><span x-text="currencySymbol">$</span>{{ number_format($project->budget - $project->cost, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Costs List -->
        <div class="pt-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Itemized Project Costs</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[10px] font-bold uppercase text-slate-400 border-b border-slate-100">
                            <th class="pb-2">Date</th>
                            <th class="pb-2">Type</th>
                            <th class="pb-2">Description</th>
                            <th class="pb-2 text-right">Cost Incurred</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($project->costs as $c)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-2.5 text-slate-500 whitespace-nowrap">{{ $c->date }}</td>
                                <td class="py-2.5">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ $c->cost_type }}
                                    </span>
                                </td>
                                <td class="py-2.5 font-medium text-slate-900">{{ $c->description }}</td>
                                <td class="py-2.5 text-right font-black text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($c->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">No project costs itemized yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
