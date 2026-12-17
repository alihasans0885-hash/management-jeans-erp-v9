@extends('layouts.app')

@section('title', 'Item Master & Accessories - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dynamic Item Master & Catalog</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Universal catalog of raw materials, accessories, chemicals, spare parts, and finished denim goods across departments.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                Categories
            </a>
            <a href="{{ route('admin.collections.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Collections
            </a>
            <a href="{{ route('admin.items.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Register New Item
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.items.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, SKU, barcode..." class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <select name="department_id" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Departments</option>
                    @foreach($departments as $d)
                    <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="category_id" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="item_type" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Item Types</option>
                    <option value="raw_material" {{ request('item_type') == 'raw_material' ? 'selected' : '' }}>Raw Materials</option>
                    <option value="accessory" {{ request('item_type') == 'accessory' ? 'selected' : '' }}>Accessories / Trims</option>
                    <option value="chemical" {{ request('item_type') == 'chemical' ? 'selected' : '' }}>Chemicals</option>
                    <option value="spare_part" {{ request('item_type') == 'spare_part' ? 'selected' : '' }}>Spare Parts</option>
                    <option value="packaging" {{ request('item_type') == 'packaging' ? 'selected' : '' }}>Packaging</option>
                    <option value="product" {{ request('item_type') == 'product' ? 'selected' : '' }}>Finished Goods</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'department_id', 'category_id', 'item_type']))
                <a href="{{ route('admin.items.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Item Name & SKU</th>
                        <th class="px-5 py-3">Department</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Cost / Sell</th>
                        <th class="px-5 py-3">Stock On Hand</th>
                        <th class="px-5 py-3">Collections</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900 text-sm">{{ $item->name }}</div>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="font-mono text-[10px] text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded">{{ $item->sku }}</span>
                                @if($item->barcode)
                                <span class="font-mono text-[10px] text-slate-500">{{ $item->barcode }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium text-[10px]">
                                {{ $item->department?->name ?? 'Store & Inventory' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-slate-800">{{ $item->category?->name ?? 'Uncategorized' }}</div>
                            @if($item->category?->parent)
                            <div class="text-[10px] text-slate-400">&larr; {{ $item->category->parent->name }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $item->item_type === 'raw_material' ? 'bg-blue-100 text-blue-800' :
                                   ($item->item_type === 'accessory' ? 'bg-amber-100 text-amber-800' :
                                   ($item->item_type === 'chemical' ? 'bg-cyan-100 text-cyan-800' :
                                   ($item->item_type === 'spare_part' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800'))) }}">
                                {{ str_replace('_', ' ', $item->item_type) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-800">${{ number_format($item->cost_price, 2) }} / {{ $item->unit }}</div>
                            <div class="text-[10px] text-slate-400">Sell: ${{ number_format($item->selling_price, 2) }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">
                                {{ number_format($item->total_stock, 2) }} <span class="text-xs font-normal text-slate-500">{{ $item->unit }}</span>
                            </div>
                            @if($item->isLowStock())
                            <span class="text-[9px] font-bold text-rose-600 bg-rose-50 px-1 py-0.5 rounded">Low Stock</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @forelse($item->collections as $col)
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-medium text-white" style="background-color: {{ $col->color ?? '#3478F6' }}">
                                    {{ $col->name }}
                                </span>
                                @empty
                                <span class="text-slate-400 text-[10px]">&mdash;</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('barcodes.print') }}?product_id={{ $item->id }}" target="_blank" class="inline-flex items-center px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition" title="Print Barcode">
                                Barcode
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center">
                            <div class="max-w-sm mx-auto space-y-3">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900">No Items Found in Item Master</h4>
                                <p class="text-xs text-slate-500">Register new raw materials, fabric rolls, accessories, zippers, buttons, chemicals, or spare parts.</p>
                                <a href="{{ route('admin.items.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow transition">
                                    Register First Item
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
