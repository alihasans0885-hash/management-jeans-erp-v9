<x-app-layout>
    <x-slot name="title">Color & Shade Master - JMCL</x-slot>
    <x-slot name="headerTitle">Industrial Color Standards & Lab Dip Library</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Color Palette & Shade Standards</h3>
            <p class="text-xs text-slate-500">Manage buyer lab dips, pantone codes, hex codes, and shade variations</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="document.getElementById('createShadeModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-purple-600"></i>
                <span>Add Shade Standard</span>
            </button>
            <button onclick="document.getElementById('createColorModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Register Color</span>
            </button>
        </div>
    </div>

    <!-- Color Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($colors as $color)
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 rounded-xl shadow-inner border border-slate-200 shrink-0" style="background-color: {{ $color->hex_code ?? '#2563EB' }}"></div>
                    <div class="overflow-hidden">
                        <span class="font-mono text-[10px] font-bold text-blue-600 block">{{ $color->code }}</span>
                        <h4 class="font-bold text-sm text-slate-900 truncate">{{ $color->name }}</h4>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $color->pantone_ref ?? 'Pantone N/A' }}</span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-3">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Approved Shades & Lab Dips ({{ $color->shades->count() }})</span>
                    <div class="space-y-1.5">
                        @forelse($color->shades as $shade)
                            <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 border border-slate-100">
                                <div>
                                    <span class="font-bold text-slate-800 block leading-tight">{{ $shade->shade_name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">LD: {{ $shade->lab_dip_no ?? 'LD-STD' }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600">
                                    {{ ucfirst($shade->approval_status) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-[11px] text-slate-400 py-2">No specific shades registered for this color.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200">
                <i data-lucide="palette" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                <p class="font-medium">No color standards configured yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Create Color Modal -->
    <div id="createColorModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Register New Production Color</h4>
                <button type="button" onclick="document.getElementById('createColorModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('dyeing.colors.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Color Name *</label>
                    <input type="text" name="name" placeholder="e.g. Royal Oxford Blue" required class="w-full text-xs rounded-xl border-slate-300">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color Code *</label>
                        <input type="text" name="code" placeholder="CLR-BLU-06" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Hex Color Code</label>
                        <input type="color" name="hex_code" value="#1E3A8A" class="w-full h-8 text-xs rounded-xl border-slate-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pantone Reference</label>
                    <input type="text" name="pantone_ref" placeholder="19-4027 TCX" class="w-full text-xs rounded-xl border-slate-300">
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createColorModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Color</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Shade Modal -->
    <div id="createShadeModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Add Shade Standard / Lab Dip</h4>
                <button type="button" onclick="document.getElementById('createShadeModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('dyeing.shades.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Parent Color *</label>
                    <select name="color_id" required class="w-full text-xs rounded-xl border-slate-300">
                        <option value="">-- Choose Color --</option>
                        @foreach($colors as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Shade Name *</label>
                    <input type="text" name="shade_name" placeholder="Shade C - Dark Overdye" required class="w-full text-xs rounded-xl border-slate-300">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shade Code *</label>
                        <input type="text" name="shade_code" placeholder="CLR-BLU-06-SH-C" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lab Dip Ref</label>
                        <input type="text" name="lab_dip_no" placeholder="LD-8821" class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createShadeModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Shade</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
