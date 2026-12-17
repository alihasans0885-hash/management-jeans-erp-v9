@extends('layouts.app')

@section('title', 'Dynamic Categories & Subcategories - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.items.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dynamic Category & Subcategory Management</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Configure department-level classification trees for fabrics, accessories, chemicals, and machine components.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createCategoryModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Category / Subcategory
            </button>
        </div>
    </div>

    <!-- Category Tree Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories->whereNull('parent_id') as $parent)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-mono text-xs font-bold">{{ $parent->code ?: 'CAT-' . $parent->id }}</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-medium text-[10px]">
                        {{ $parent->department?->name ?? 'Store' }}
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 mt-3">{{ $parent->name }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $parent->description ?: 'Primary taxonomy node.' }}</p>

                <!-- Subcategories List -->
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider block mb-2">
                        Subcategories ({{ $parent->children->count() }}):
                    </span>
                    <div class="space-y-1.5 max-h-40 overflow-y-auto">
                        @forelse($parent->children as $child)
                        <div class="flex items-center justify-between p-1.5 rounded bg-slate-50 text-xs">
                            <span class="text-slate-800 font-medium">&bull; {{ $child->name }}</span>
                            <span class="font-mono text-[10px] text-slate-400">{{ $child->code }}</span>
                        </div>
                        @empty
                        <span class="text-xs text-slate-400 italic">No subcategories defined.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ $parent->products_count }} items assigned</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $parent->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $parent->is_active ? 'Active' : 'Archived' }}
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Create Category Modal -->
    <div id="createCategoryModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Add Category / Subcategory</h3>
                <button onclick="document.getElementById('createCategoryModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Category Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Tack Buttons & Rivets" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Category Code *</label>
                        <input type="text" name="code" required placeholder="e.g. BTN-TCK" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Parent Category (Optional)</label>
                        <select name="parent_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">No Parent (Root Category)</option>
                            @foreach($categories->whereNull('parent_id') as $parentCat)
                            <option value="{{ $parentCat->id }}">{{ $parentCat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Department *</label>
                        <select name="department_id" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Item Type *</label>
                        <select name="item_type" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="accessory">Accessory</option>
                            <option value="raw_material">Raw Material</option>
                            <option value="chemical">Chemical</option>
                            <option value="spare_part">Spare Part</option>
                            <option value="consumable">Consumable</option>
                            <option value="packaging">Packaging</option>
                            <option value="product">Finished Product</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Default Unit *</label>
                    <select name="default_unit" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($units as $u)
                        <option value="{{ $u->code }}">{{ $u->name }} ({{ $u->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Description</label>
                    <textarea name="description" rows="2" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createCategoryModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
