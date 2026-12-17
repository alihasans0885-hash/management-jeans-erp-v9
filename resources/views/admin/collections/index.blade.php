@extends('layouts.app')

@section('title', 'Item Collections & Groupings - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.items.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Item Collections & Automated Groupings</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Organize items into themed collections (e.g. Denim Essentials, Metal Accessories, Washing Chemicals) manually or via automated rules.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createCollectionModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Collection
            </button>
        </div>
    </div>

    <!-- Collections Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($collections as $col)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between">
                    <span class="w-3.5 h-3.5 rounded-full" style="background-color: {{ $col->color ?? '#3478F6' }}"></span>
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium text-[10px]">
                        {{ $col->department?->name ?? 'Global' }}
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 mt-3">{{ $col->name }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $col->description ?: 'Organized product grouping.' }}</p>

                @if($col->rule_criteria)
                <div class="mt-3 p-2 rounded bg-indigo-50/50 border border-indigo-100 text-[11px] text-indigo-700">
                    <span class="font-bold">Auto-Rule:</span> Matches item type <strong>{{ $col->rule_criteria['item_type'] ?? 'any' }}</strong>
                </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-600 font-semibold">{{ $col->products_count }} items assigned</span>
                <a href="{{ route('admin.items.index') }}?collection_id={{ $col->id }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    View Items &rarr;
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Create Collection Modal -->
    <div id="createCollectionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Create Item Collection</h3>
                <button onclick="document.getElementById('createCollectionModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.collections.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Collection Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Export Packaging Lot" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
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
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Badge Color</label>
                        <input type="color" name="color" value="#3478F6" class="mt-1 w-full h-8 rounded-lg border-slate-300 cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Automated Rule (Optional)</label>
                    <select name="rule_item_type" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Manual assignment only</option>
                        <option value="raw_material">Auto-match Raw Materials</option>
                        <option value="accessory">Auto-match Accessories & Trims</option>
                        <option value="chemical">Auto-match Chemicals</option>
                        <option value="packaging">Auto-match Packaging Items</option>
                        <option value="spare_part">Auto-match Machine Spare Parts</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Description</label>
                    <textarea name="description" rows="2" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createCollectionModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Save Collection</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
