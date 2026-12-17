<x-app-layout>
    <x-slot name="title">Projects & Costing</x-slot>
    <x-slot name="headerTitle">Projects, Contracts & Job Costing</x-slot>

    <!-- Top Action / Add Project Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ projModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Active Client Projects</h3>
            <p class="text-xs text-slate-500">Track contract budgets, job costing (materials + labor), and profit margins</p>
        </div>
        <button type="button" @click="projModal = true" class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>New Project</span>
        </button>

        <!-- ADD PROJECT MODAL -->
        <div x-show="projModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="projModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Create Client Project</h3>
                    <button type="button" @click="projModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('projects.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Project Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Enterprise Network Infrastructure Upgrade" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Client / Customer</label>
                        <select name="customer_id" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                            <option value="">Internal / Unassigned</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Contract Budget ({{ $org['currency_symbol'] ?? '৳' }}) *</label>
                            <input type="number" step="0.01" min="0" name="budget" required placeholder="0.00" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Start Date *</label>
                            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target Completion Date</label>
                        <input type="date" name="end_date" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="projModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#635BFF] text-white font-bold hover:bg-[#5249e0] transition">Create Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($projects as $proj)
            @php
                $profit = $proj->budget - $proj->cost;
                $profitMargin = $proj->budget > 0 ? round(($profit / $proj->budget) * 100, 1) : 0;
            @endphp
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <span class="text-[10px] font-mono text-slate-400 font-bold">{{ $proj->code }}</span>
                            <h4 class="text-sm font-bold text-slate-900 mt-0.5">
                                <a href="{{ route('projects.show', $proj->id) }}" class="hover:text-[#635BFF]">{{ $proj->name }}</a>
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">Client: <strong class="text-slate-800">{{ $proj->customer->name ?? 'Internal Project' }}</strong></p>
                        </div>
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-purple-100 text-[#635BFF]">
                            {{ str_replace('_', ' ', $proj->status) }}
                        </span>
                    </div>

                    <!-- Progress Bar -->
                    <div class="my-3">
                        <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                            <span>Completion Progress</span>
                            <span>{{ $proj->progress_percent }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#635BFF] rounded-full" style="width: {{ $proj->progress_percent }}%"></div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="grid grid-cols-3 gap-2 p-3 bg-slate-50 rounded-xl mb-3 border border-slate-200/60 text-xs">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Contract Budget</span>
                            <span class="font-bold text-slate-900"><span x-text="currencySymbol">$</span>{{ number_format($proj->budget, 0) }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Actual Cost</span>
                            <span class="font-bold text-rose-600"><span x-text="currencySymbol">$</span>{{ number_format($proj->cost, 0) }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Project Profit</span>
                            <span class="font-black text-emerald-600"><span x-text="currencySymbol">$</span>{{ number_format($profit, 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 text-[11px]">Timeline: {{ $proj->start_date }} → {{ $proj->end_date ?? 'Ongoing' }}</span>
                    <a href="{{ route('projects.show', $proj->id) }}" class="text-[#635BFF] font-bold hover:underline flex items-center gap-1">
                        <span>Costing Breakdown</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 py-12 text-center text-slate-400 text-xs">No client projects initialized.</div>
        @endforelse
    </div>
</x-app-layout>
