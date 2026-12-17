<x-app-layout>
    <x-slot name="title">Wash Recipes Master - JMCL</x-slot>
    <x-slot name="headerTitle">Industrial Denim Wash Formulations & Recipes</x-slot>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Wash Recipes & Chemical Dosing Formulations</h3>
            <p class="text-xs text-slate-500">Configure multi-stage wash cycles (Desize, Enzyme, Bleach, Neutralize, Soften) with temperature and liquor ratios</p>
        </div>
        <button onclick="document.getElementById('createRecipeModal').classList.remove('hidden')" class="px-3.5 py-2 rounded-xl bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Formulate New Recipe</span>
        </button>
    </div>

    <!-- Recipes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($recipes as $recipe)
            <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-mono text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ $recipe->recipe_code }}</span>
                    <span class="text-[10px] bg-emerald-50 text-emerald-600 font-bold px-2 py-0.5 rounded-full uppercase">v{{ $recipe->version }} &bull; {{ $recipe->status }}</span>
                </div>
                <h4 class="font-bold text-sm text-slate-900 leading-snug mb-1">{{ $recipe->recipe_name }}</h4>
                <p class="text-xs text-slate-500 mb-3">{{ $recipe->wash_type }} &bull; Buyer: {{ $recipe->buyer ?? 'All Buyers' }}</p>

                <div class="bg-slate-50 rounded-xl p-3 mb-4 space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Batch Basis:</span>
                        <span class="font-bold text-slate-700">{{ $recipe->standard_batch_weight_kg }} KG (1:{{ $recipe->water_ratio }})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Process Steps:</span>
                        <span class="font-bold text-slate-700">{{ $recipe->steps->count() }} Stages</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Target Garment:</span>
                        <span class="font-bold text-slate-700">{{ $recipe->garment_type }}</span>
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
                            <span class="font-mono font-semibold text-slate-800">{{ $step->chemical_dose_gl }} {{ $step->dose_type === 'g_l' ? 'g/L' : '%' }} &bull; {{ $step->temperature_celsius }}°C</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200">
                <i data-lucide="flask-conical" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                <p class="font-medium">No wash recipes formulated yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Create Recipe Modal -->
    <div id="createRecipeModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h4 class="font-bold text-sm text-slate-800">Formulate New Denim Wash Recipe</h4>
                <button type="button" onclick="document.getElementById('createRecipeModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('washing.recipes.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Recipe Name *</label>
                        <input type="text" name="recipe_name" placeholder="e.g. Vintage Acid Bleach Wash" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Wash Process *</label>
                        <select name="wash_process_id" required class="w-full text-xs rounded-xl border-slate-300">
                            <option value="">-- Choose Process --</option>
                            @foreach($processes as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Wash Type *</label>
                        <input type="text" name="wash_type" value="Bio Enzyme Wash" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Standard Batch Weight (KG) *</label>
                        <input type="number" name="standard_batch_weight_kg" value="100" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Liquor Ratio (1:X) *</label>
                        <input type="number" name="water_ratio" value="10" min="1" required class="w-full text-xs rounded-xl border-slate-300">
                    </div>
                </div>

                <!-- Process Steps Container -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Formulation Process Stages *</label>
                    <div class="space-y-2">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <div class="grid grid-cols-12 gap-2 mb-2">
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Stage 1 Name *</label>
                                    <input type="text" name="steps[0][step_name]" value="Amylase Desizing" required class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Chemical / Dosing Item</label>
                                    <select name="steps[0][product_id]" class="w-full text-xs rounded-lg border-slate-300">
                                        <option value="">-- Choose Chemical --</option>
                                        @foreach($chemicals as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->sku }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-2">
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Dose (g/L)</label>
                                    <input type="number" step="0.01" name="steps[0][chemical_dose_gl]" value="1.5" required class="w-full text-xs rounded-lg border-slate-300">
                                    <input type="hidden" name="steps[0][dose_type]" value="g_l">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Temp (°C)</label>
                                    <input type="number" name="steps[0][temperature_celsius]" value="50" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Duration (Mins)</label>
                                    <input type="number" name="steps[0][duration_minutes]" value="15" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Drum RPM</label>
                                    <input type="number" name="steps[0][drum_rpm]" value="30" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                            <div class="grid grid-cols-12 gap-2 mb-2">
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Stage 2 Name *</label>
                                    <input type="text" name="steps[1][step_name]" value="Bio-Enzyme Abrasion" required class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div class="col-span-6">
                                    <label class="text-[10px] text-slate-500 block">Chemical / Dosing Item</label>
                                    <select name="steps[1][product_id]" class="w-full text-xs rounded-lg border-slate-300">
                                        <option value="">-- Choose Chemical --</option>
                                        @foreach($chemicals as $c)
                                            <option value="{{ $c->id }}" {{ str_contains($c->name, 'Bio-Enzyme') ? 'selected' : '' }}>{{ $c->name }} ({{ $c->sku }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-2">
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Dose (g/L)</label>
                                    <input type="number" step="0.01" name="steps[1][chemical_dose_gl]" value="2.0" required class="w-full text-xs rounded-lg border-slate-300">
                                    <input type="hidden" name="steps[1][dose_type]" value="g_l">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Temp (°C)</label>
                                    <input type="number" name="steps[1][temperature_celsius]" value="55" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Duration (Mins)</label>
                                    <input type="number" name="steps[1][duration_minutes]" value="45" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 block">Drum RPM</label>
                                    <input type="number" name="steps[1][drum_rpm]" value="28" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('createRecipeModal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#3478F6] text-white hover:bg-blue-600 transition">Save Recipe Formula</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
