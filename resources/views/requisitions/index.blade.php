<x-app-layout>
    <x-slot name="title">Store Requisitions - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Store & Department Material Requisitions</x-slot>

    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Requisitions</span>
                <h3 class="text-2xl font-black text-[#1B2B45] mt-1">{{ number_format($metrics['total_requisitions']) }}</h3>
                <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">All department store requests</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Pending Approval</span>
                <h3 class="text-2xl font-black text-[#E7A33E] mt-1">{{ number_format($metrics['pending_approval']) }}</h3>
                <span class="text-[11px] text-[#E7A33E] font-semibold mt-0.5 inline-block">Awaiting manager authorization</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-[#E7A33E]">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Approved for Issue</span>
                <h3 class="text-2xl font-black text-[#3478F6] mt-1">{{ number_format($metrics['approved_for_issue']) }}</h3>
                <span class="text-[11px] text-[#3478F6] font-semibold mt-0.5 inline-block">Ready for store delivery</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">New Requisition</span>
                <p class="text-xs text-[#738198] mt-1 font-medium">Issue material voucher</p>
            </div>
            <a href="{{ route('requisitions.create') }}" class="px-3.5 py-2 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Create Request</span>
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl p-4 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6">
        <form method="GET" action="{{ route('requisitions.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Requisition #, Department, Purpose..."
                           class="w-full pl-8 pr-3.5 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                </div>
                <select name="status" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Workflow Status</option>
                    <option value="pending_approval" {{ request('status') === 'pending_approval' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="partially_issued" {{ request('status') === 'partially_issued' ? 'selected' : '' }}>Partially Issued</option>
                    <option value="issued" {{ request('status') === 'issued' ? 'selected' : '' }}>Issued to Department</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <select name="department" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                    <option value="">All Departments</option>
                    <option value="Production Floor" {{ request('department') === 'Production Floor' ? 'selected' : '' }}>Production Floor</option>
                    <option value="Maintenance & Electrical" {{ request('department') === 'Maintenance & Electrical' ? 'selected' : '' }}>Maintenance & Electrical</option>
                    <option value="Packaging & Finishing" {{ request('department') === 'Packaging & Finishing' ? 'selected' : '' }}>Packaging & Finishing</option>
                    <option value="Quality Assurance" {{ request('department') === 'Quality Assurance' ? 'selected' : '' }}>Quality Assurance</option>
                </select>
            </div>
            <a href="{{ route('requisitions.create') }}" class="px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition flex items-center gap-1.5 shadow-xs">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>New Requisition</span>
            </a>
        </form>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F4F7FB]/70 border-b border-[#E5EAF1] text-[11px] uppercase tracking-wider text-[#738198] font-bold">
                        <th class="py-3 px-4">Requisition #</th>
                        <th class="py-3 px-4">Department</th>
                        <th class="py-3 px-4">Requester</th>
                        <th class="py-3 px-4">Source Store</th>
                        <th class="py-3 px-4 text-center">Items</th>
                        <th class="py-3 px-4 text-center">Priority</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                    @forelse($requisitions as $req)
                        <tr class="hover:bg-[#F4F7FB]/50 transition group">
                            <td class="py-3 px-4 font-mono font-bold text-[#3478F6]">
                                <a href="{{ route('requisitions.show', $req->id) }}" class="hover:underline">
                                    {{ $req->requisition_no }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-bold text-[#1B2B45]">
                                {{ $req->department }}
                            </td>
                            <td class="py-3 px-4 text-[#738198] font-medium">
                                {{ $req->requester?->name ?? 'Staff' }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-[#1B2B45] font-semibold">{{ $req->warehouse?->name ?? 'Central Store' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#3478F6] border border-blue-200">
                                    {{ $req->items->count() }} Items
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($req->priority === 'urgent')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-[#E5484D] border border-rose-200">Urgent</span>
                                @elseif($req->priority === 'high')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-[#E7A33E] border border-amber-200">High</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-[#738198]">Normal</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($req->status === 'issued')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20">Issued</span>
                                @elseif($req->status === 'partially_issued')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Partially Issued</span>
                                @elseif($req->status === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#3478F6] border border-blue-200">Approved</span>
                                @elseif($req->status === 'rejected')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-[#E5484D] border border-rose-200">Rejected</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7A33E]/10 text-[#E7A33E] border border-[#E7A33E]/20">Pending Approval</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[#738198] font-mono">
                                {{ $req->request_date->format('M d, Y') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('requisitions.slip', $req->id) }}" target="_blank" class="p-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#738198] transition shadow-2xs" title="Print Material Slip">
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <a href="{{ route('requisitions.show', $req->id) }}" class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#3478F6] hover:bg-blue-100 font-bold text-[10px] transition border border-blue-200">
                                        View Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-[#738198]">
                                <i data-lucide="clipboard-list" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                <p class="text-sm font-bold text-[#1B2B45]">No store requisitions submitted yet.</p>
                                <a href="{{ route('requisitions.create') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition shadow-xs">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Create First Requisition</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requisitions->hasPages())
            <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/30">
                {{ $requisitions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>