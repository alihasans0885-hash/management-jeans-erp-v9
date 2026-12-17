<x-app-layout>
    <x-slot name="title">IT Asset Management - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Enterprise IT Hardware & Software Asset Register</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total IT Assets</span>
            <h3 class="text-xl font-black text-slate-900 mt-1">{{ $metrics['total_assets'] }} <span class="text-xs font-bold text-slate-400">Units</span></h3>
            <span class="text-[10px] text-slate-500">Laptops, servers, networking, CCTV</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Deployed (In Use)</span>
            <h3 class="text-xl font-black text-emerald-600 mt-1">{{ $metrics['in_use'] }}</h3>
            <span class="text-[10px] text-emerald-600 font-semibold">Assigned to employees & plants</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2]">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Store / Spare Pool</span>
            <h3 class="text-xl font-black text-blue-600 mt-1">{{ $metrics['in_stock'] }}</h3>
            <span class="text-[10px] text-blue-600 font-semibold">Available for assignment</span>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E5EAF2] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Asset</span>
                <p class="text-xs text-slate-500 mt-0.5">Register hardware/license</p>
            </div>
            <button type="button" onclick="document.getElementById('assetModal').classList.remove('hidden')"
                    class="px-3.5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Asset</span>
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#E5EAF2] overflow-hidden">
        <div class="p-4 border-b border-[#E5EAF2] flex items-center justify-between">
            <h4 class="text-sm font-bold text-slate-800">IT Equipment Directory</h4>
            <button type="button" onclick="document.getElementById('assetModal').classList.remove('hidden')"
                    class="px-3 py-1.5 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Add IT Asset</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-[#E5EAF2] text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <th class="py-3 px-4">Asset Tag</th>
                        <th class="py-3 px-4">Device & Model</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Serial Number</th>
                        <th class="py-3 px-4">Assigned To</th>
                        <th class="py-3 px-4">Department / Location</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF2] text-slate-700">
                    @forelse($assets as $asset)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-[#635BFF]">
                                {{ $asset->asset_tag }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $asset->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $asset->brand }} {{ $asset->model }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 uppercase">
                                    {{ $asset->category }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600">
                                {{ $asset->serial_number ?? '-' }}
                            </td>
                            <td class="py-3 px-4">
                                @if($asset->assignedUser)
                                    <span class="font-bold text-slate-800">{{ $asset->assignedUser->name }}</span>
                                @else
                                    <span class="text-slate-400 italic">Unassigned (Pool)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $asset->department ?? 'Central Office' }} {{ $asset->location ? '('.$asset->location.')' : '' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($asset->status === 'in_use')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">In Use</span>
                                @elseif($asset->status === 'repair')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">Repair</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">In Stock</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($asset->status === 'in_use')
                                    <form method="POST" action="{{ route('it_assets.status', $asset->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="in_stock">
                                        <button type="submit" class="px-2 py-1 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 text-[10px] font-bold transition">
                                            Return to Pool
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                <i data-lucide="monitor" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p class="text-sm font-semibold">No IT assets cataloged yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assets->hasPages())
            <div class="p-4 border-t border-[#E5EAF2]">
                {{ $assets->links() }}
            </div>
        @endif
    </div>

    <!-- Modal: Add IT Asset -->
    <div id="assetModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 mx-4">
            <h3 class="text-base font-bold text-slate-900 mb-1">Add IT Asset</h3>
            <p class="text-xs text-slate-500 mb-4">Register laptop, server, network switch or printer.</p>
            <form method="POST" action="{{ route('it_assets.store') }}">
                @csrf
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Asset Tag <span class="text-rose-500">*</span></label>
                        <input type="text" name="asset_tag" required placeholder="IT-LTP-0042" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Category <span class="text-rose-500">*</span></label>
                        <select name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="laptop">Laptop</option>
                            <option value="desktop">Desktop Workstation</option>
                            <option value="server">Server Rack</option>
                            <option value="networking">Network Router/Switch</option>
                            <option value="printer">Industrial Barcode/Office Printer</option>
                            <option value="cctv">CCTV / Surveillance</option>
                            <option value="license">Software License</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Asset Name / Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Dell Latitude 5540 Core i7" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Brand</label>
                        <input type="text" name="brand" placeholder="Dell / Cisco / HP" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Serial Number</label>
                        <input type="text" name="serial_number" placeholder="SN-998214" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Assign to Employee</label>
                        <select name="assigned_user_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <option value="">Keep in Store Pool</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Department</label>
                        <input type="text" name="department" placeholder="IT / Engineering" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('assetModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#635BFF] text-white text-xs font-bold hover:bg-indigo-700">Save IT Asset</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>