<x-app-layout>
    <x-slot name="title">Categories & Brands</x-slot>
    <x-slot name="headerTitle">Categories & Brand Hierarchy</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- CATEGORIES PANEL -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Product Categories</h3>
                    <p class="text-xs text-slate-500">Taxonomy and group classification</p>
                </div>
                <span class="text-xs font-bold text-[#635BFF] bg-purple-50 px-2.5 py-1 rounded-full">{{ $categories->count() }} Categories</span>
            </div>

            <!-- Create Category Form -->
            <form action="{{ route('categories.store') }}" method="POST" class="mb-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                @csrf
                <span class="text-xs font-bold text-slate-800 block">Add New Category</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="name" placeholder="Category Name" required class="sm:col-span-2 py-2 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                    <input type="color" name="color" value="#635BFF" class="h-9 w-full py-1 px-2 rounded-lg border border-slate-200 bg-white cursor-pointer" title="Category Accent Color">
                </div>
                <div class="flex items-center justify-between">
                    <input type="text" name="description" placeholder="Description (optional)" class="flex-1 mr-2 py-2 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#635BFF] text-white text-xs font-bold hover:bg-[#5249e0] transition shrink-0">Save Category</button>
                </div>
            </form>

            <!-- Categories List -->
            <div class="space-y-2">
                @foreach ($categories as $cat)
                    <div class="p-3 rounded-xl border border-slate-200/80 hover:border-slate-300 flex items-center justify-between transition">
                        <div class="flex items-center gap-3">
                            <span class="w-3.5 h-3.5 rounded-full shrink-0 shadow-xs" style="background-color: {{ $cat->color }}"></span>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">{{ $cat->name }}</h4>
                                <p class="text-[10px] text-slate-400">{{ $cat->description ?? 'No description' }}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">{{ $cat->products_count }} products</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- BRANDS PANEL -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Registered Brands</h3>
                    <p class="text-xs text-slate-500">Authorized manufacturers & vendors</p>
                </div>
                <span class="text-xs font-bold text-[#3B82F6] bg-blue-50 px-2.5 py-1 rounded-full">{{ $brands->count() }} Brands</span>
            </div>

            <!-- Create Brand Form -->
            <form action="{{ route('brands.store') }}" method="POST" class="mb-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                @csrf
                <span class="text-xs font-bold text-slate-800 block">Add New Brand</span>
                <div class="flex gap-2">
                    <input type="text" name="name" placeholder="Brand Name (e.g. Cisco Systems)" required class="flex-1 py-2 px-3 rounded-lg border border-slate-200 text-xs bg-white">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#3B82F6] text-white text-xs font-bold hover:bg-blue-600 transition shrink-0">Save Brand</button>
                </div>
            </form>

            <!-- Brands Grid -->
            <div class="grid grid-cols-2 gap-2.5">
                @foreach ($brands as $brand)
                    <div class="p-3 rounded-xl border border-slate-200/80 hover:border-blue-200 flex items-center justify-between transition">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">{{ $brand->name }}</h4>
                            <span class="text-[10px] font-mono text-slate-400">{{ $brand->slug }}</span>
                        </div>
                        <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ $brand->products_count }} items</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
