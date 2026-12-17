<x-app-layout>
    <x-slot name="title">Branches & Warehouses</x-slot>
    <x-slot name="headerTitle">Multi-Warehouse & Branch Facilities</x-slot>

    <!-- Top Action / Add Warehouse Modal -->
    <div class="flex items-center justify-between mb-6" x-data="{ addModal: false }">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Physical Facilities Master</h3>
            <p class="text-xs text-slate-500">Manage warehouses, depots and retail store locations</p>
        </div>
        <button type="button" @click="addModal = true" class="px-3.5 py-2 rounded-xl bg-[#101B2D] text-white text-xs font-bold hover:bg-slate-800 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Facility</span>
        </button>

        <!-- ADD MODAL -->
        <div x-show="addModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.away="addModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Add New Warehouse / Outlet</h3>
                    <button type="button" @click="addModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form action="{{ route('warehouses.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Facility Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Eastern Cargo Hub" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Facility Code *</label>
                            <input type="text" name="code" required placeholder="WH-04" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50 uppercase">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Assign Branch</label>
                            <select name="branch_id" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                                @foreach ($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Contact Phone</label>
                        <input type="text" name="phone" placeholder="+1 (555) 000-0000" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Facility Address</label>
                        <textarea name="address" rows="2" placeholder="Street, dock, city, postal code..." class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#101B2D] text-white font-bold hover:bg-slate-800 transition">Save Facility</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Warehouse Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($warehouses as $wh)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EAF2] hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-bold text-slate-900">{{ $wh->name }}</h4>
                                @if ($wh->is_default)
                                    <span class="text-[9px] font-bold uppercase bg-purple-100 text-[#635BFF] px-1.5 py-0.5 rounded-full">Default WH</span>
                                @endif
                            </div>
                            <p class="text-xs font-mono text-slate-400 mt-0.5">{{ $wh->code }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#635BFF] flex items-center justify-center">
                            <i data-lucide="warehouse" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 mb-4 leading-relaxed">{{ $wh->address ?? 'Primary facility operational depot.' }}</p>

                    <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 rounded-xl mb-4 border border-slate-200/60">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Units</span>
                            <span class="text-base font-black text-slate-900">{{ number_format($wh->total_units) }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Stock Valuation</span>
                            <span class="text-base font-black text-[#635BFF]"><span x-text="currencySymbol">$</span>{{ number_format($wh->total_valuation, 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Products stocked: <strong>{{ $wh->total_products }}</strong></span>
                    <a href="{{ route('inventory.index', ['warehouse' => $wh->id]) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-800 font-bold hover:bg-[#635BFF] hover:text-white transition">
                        Inspect Inventory
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
