<x-app-layout>
    <x-slot name="title">Dye Recipes Master - JMCL</x-slot>
    <x-slot name="headerTitle">Garment Dyeing Recipes & Dyestuff Dosing Formulas</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Garment Dyeing Recipes Master</h3>
            <p class="text-xs text-slate-500">Configure reactive, sulphur, and direct dye formulations linked with color standards and salt/alkali dosing</p>
        </div>
        <button onclick="document.getElementById('createDyeRecipeModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Formulate Dye Recipe</span>
        </button>
    </div>

    <!-- Recipes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($recipes as $recipe)
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-mono text-[10px] font-bold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full">{{ $recipe->recipe_code }}</span>
                    <span class="text-[10px] bg-emerald-50 text-emerald-600 font-bold px-2 py-0.5 rounded-full uppercase">v{{ $recipe->version }} &bull; {{ $recipe->status }}</span>
                </div>
                <h4 class="font-bold text-sm text-slate-900 leading-snug mb-1">{{ $recipe->recipe_name }}</h4>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-3 h-3 rounded-full border border-slate-200" style="background-color: {{ $recipe->color?->hex_code ?? '#3478F6' }}"></div>
                    <span class="text-xs text-slate-600 font-semibold">{{ $recipe->color?->name }}</span>
                    <span class="text-[10px] text-slate-400">({{ $recipe->process?->name }})</span>
                </div>

                <div class="bg-slate-50 rounded-xl p-3 mb-4 space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Batch Weight:</span>
                        <span class="font-bold text-slate-700">{{ $recipe->standard_batch_weight_kg }} KG (1:{{ $recipe->liquor_ratio }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Target Shade:</span>
                        <span class="font-bold text-indigo-600">{{ $recipe->shade?->shade_name ?? 'Standard' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Machine:</span>
                        <span class="font-bold text-slate-700">{{ $recipe->machine?->name ?? 'Any Machine' }}</span>
                    </div>
                </div>

                <!-- Sequence Steps Preview -->
                <div class="space-y-1.5 mb-4 border-t border-slate-100 pt-3">
                    @foreach($recipe->steps as $step)
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-600 truncate flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-[9px]">{{ $step->step_number }}</span>
                                {{ $step->step_name }}
                            </span>
                            <span class="font-mono font-semibold text-slate-800">{{ $step->chemical_dose_gl }}% owg &bull; {{ $step->temperature_celsius }}°C</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200">
                <i data-lucide="flask-conical" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                <p class="font-medium">No dyeing recipes formulated yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Create Recipe Modal -->
    <div id="createDyeRecipeModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Formulate Garment Dyeing Recipe</h4>
                <button type="button" onclick="document.getElementById('createDyeRecipeModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('dyeing.recipes.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Recipe Name *</label>
                        <input type="text" name="recipe_name" placeholder="e.g. Reactive Overdye Navy Blue" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dye Process *</label>
                        <select name="dye_process_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Process --</option>
                            @foreach($processes as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color Standard *</label>
                        <select name="color_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Color --</option>
                            @foreach($colors as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Shade</label>
                        <select name="shade_id" class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Standard Bulk Shade --</option>
                            @foreach($shades as $s)
                                <option value="{{ $s->id }}">{{ $s->shade_name }} ({{ $s->shade_code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batch Weight (KG) *</label>
                        <input type="number" name="standard_batch_weight_kg" value="100" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Liquor Ratio (1:X) *</label>
                        <input type="number" name="liquor_ratio" value="8" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Machine</label>
                        <select name="machine_id" class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Select Machine --</option>
                            @foreach($machines as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Process Steps Container -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Dyestuff Dosing Stages *</label>
                    <div class="space-y-2">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <div class="grid grid-cols-12 gap-2 mb-2">
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Stage 1 Name *</label>
                                    <input type="text" name="steps[0][step_name]" value="Dyestuff Exhaustion & Fixation" required class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Dyestuff Item *</label>
                                    <select name="steps[0][product_id]" required class="w-full text-xs rounded-lg border-slate-300">
                                        <option value="">-- Choose Dyestuff --</option>
                                        @foreach($dyes as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->sku }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Dose (% owg) *</label>
                                    <input type="number" step="0.01" name="steps[0][chemical_dose_gl]" value="3.5" required class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Temp (°C)</label>
                                    <input type="number" name="steps[0][temperature_celsius]" value="60" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Duration (Mins)</label>
                                    <input type="number" name="steps[0][duration_minutes]" value="60" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createDyeRecipeModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Formulation</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
