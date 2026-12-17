<x-app-layout>
    <x-slot name="title">Wash Processes Master - JMCL</x-slot>
    <x-slot name="headerTitle">Industrial Wash Process Master Catalog</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Dynamic Wash Processes Master</h3>
            <p class="text-xs text-slate-500">Manage all denim washing treatments (Wet Process, Dry Process, Special Finishes)</p>
        </div>
        <button onclick="document.getElementById('createProcessModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Wash Process</span>
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Code</th>
                        <th class="py-3 px-4">Process Name</th>
                        <th class="py-3 px-4">Process Category</th>
                        <th class="py-3 px-4 text-center">Std Duration</th>
                        <th class="py-3 px-4 text-center">Std Temperature</th>
                        <th class="py-3 px-4 text-center">Recipes Using</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($processes as $p)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $p->code }}</td>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $p->name }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $catClass = match($p->category) {
                                        'wet_process' => 'bg-blue-50 text-blue-600',
                                        'dry_process' => 'bg-amber-50 text-amber-600',
                                        default => 'bg-purple-50 text-purple-600',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $catClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $p->category)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-slate-700">{{ $p->standard_duration_minutes }} Mins</td>
                            <td class="py-3 px-4 text-center text-slate-700">{{ $p->standard_temp_celsius }}°C</td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-bold text-slate-800">{{ $p->recipes_count }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600">Active</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">No processes registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createProcessModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Register New Wash Process</h4>
                <button type="button" onclick="document.getElementById('createProcessModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('washing.processes.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Process Name *</label>
                    <input type="text" name="name" placeholder="e.g. Laser Whisker Abrasion" required class="w-full text-xs rounded-xl border-slate-300">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Process Code *</label>
                        <input type="text" name="code" placeholder="WSH-LSR" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                        <select name="category" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="wet_process">Wet Process</option>
                            <option value="dry_process">Dry Process</option>
                            <option value="special_finish">Special Finish</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Duration (Mins) *</label>
                        <input type="number" name="standard_duration_minutes" value="30" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Temp (°C) *</label>
                        <input type="number" name="standard_temp_celsius" value="40" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full text-xs rounded-xl border-slate-300"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createProcessModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Process</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
