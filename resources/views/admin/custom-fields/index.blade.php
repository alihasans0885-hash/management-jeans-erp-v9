@extends('layouts.app')

@section('title', 'Custom Field Builder - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.items.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Custom Dynamic Field Builder</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Add custom attributes without code changes (e.g. GSM, Cuttable Width, Zipper Teeth Gauge, Chemical pH Range).</p>
        </div>
        <div>
            <button onclick="document.getElementById('createFieldModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Custom Field
            </button>
        </div>
    </div>

    <!-- Fields Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Field Label & Key</th>
                        <th class="px-5 py-3">Input Type</th>
                        <th class="px-5 py-3">Department</th>
                        <th class="px-5 py-3">Category Scoping</th>
                        <th class="px-5 py-3">Validation</th>
                        <th class="px-5 py-3">Dropdown Options</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($fields as $f)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900 text-sm">{{ $f->field_name }}</div>
                            <div class="font-mono text-[10px] text-indigo-600">{{ $f->field_key }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono font-medium text-[10px] uppercase">
                                {{ $f->field_type }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-slate-700 font-medium">{{ $f->department?->name ?? 'Global (All)' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-slate-700 font-medium">{{ $f->category?->name ?? 'All Categories' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $f->is_required ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $f->is_required ? 'Required' : 'Optional' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-500">
                            @if(!empty($f->options))
                            <span class="text-[11px] font-mono text-slate-700">{{ implode(', ', $f->options) }}</span>
                            @else
                            <span class="text-slate-400">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">No custom field definitions created.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Custom Field Modal -->
    <div id="createFieldModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Define Custom Attribute Field</h3>
                <button onclick="document.getElementById('createFieldModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.custom-fields.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Field Label *</label>
                    <input type="text" name="field_name" required placeholder="e.g. Fabric GSM Weight" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Field Identifier Key *</label>
                        <input type="text" name="field_key" required placeholder="e.g. fabric_gsm" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Input Type *</label>
                        <select name="field_type" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="text">Text Input</option>
                            <option value="number">Integer Number</option>
                            <option value="decimal">Decimal Number</option>
                            <option value="select">Dropdown Select</option>
                            <option value="date">Date Picker</option>
                            <option value="boolean">Toggle / Checkbox</option>
                            <option value="color">Color Code</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Department</label>
                        <select name="department_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Departments</option>
                            @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Category Scope</label>
                        <select name="category_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Dropdown Options (Comma-separated, for Select)</label>
                    <input type="text" name="options_csv" placeholder="Option 1, Option 2, Option 3" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_required" value="1" id="reqCheck" class="rounded text-indigo-600 focus:ring-indigo-500">
                    <label for="reqCheck" class="text-xs text-slate-700 font-medium">Mark as mandatory / required field</label>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createFieldModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Save Custom Field</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
