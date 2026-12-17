<x-app-layout>
    <x-slot name="title">Central Approvals Hub - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Executive Approvals & Workflow Queue</x-slot>

    <div x-data="{
        selectedReq: null,
        reviewDrawer: false,
        actionType: 'approve',
        actionModal: false,
        openReview(req) {
            this.selectedReq = req;
            this.reviewDrawer = true;
        },
        confirmAction(type) {
            this.actionType = type;
            this.actionModal = true;
        }
    }">
        <!-- Top KPI Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Pending My Approval</span>
                    <h3 class="text-2xl font-black text-[#E7A33E] mt-1">{{ number_format($metrics['total_pending']) }}</h3>
                    <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Requires manager sign-off</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-[#E7A33E]">
                    <i data-lucide="clock-4" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Approved Today</span>
                    <h3 class="text-2xl font-black text-[#16A36A] mt-1">{{ number_format($metrics['approved_today']) }}</h3>
                    <span class="text-[11px] text-[#16A36A] font-semibold mt-0.5 inline-block">Active & executing</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#16A36A]">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Rejected / Returned</span>
                    <h3 class="text-2xl font-black text-[#E5484D] mt-1">{{ number_format($metrics['total_rejected']) }}</h3>
                    <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Revision requested</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-[#E5484D]">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Total Requests</span>
                    <h3 class="text-2xl font-black text-[#1B2B45] mt-1">{{ number_format($metrics['total_all']) }}</h3>
                    <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">All approval lifecycles</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Filter Tabs & Controls -->
        <div class="bg-white rounded-xl p-4 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <!-- Type Tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto w-full lg:w-auto pb-1 lg:pb-0">
                    <a href="{{ route('approvals.index', array_merge(request()->except('type', 'page'))) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ !request('type') ? 'bg-[#3478F6] text-white shadow-xs' : 'text-[#738198] hover:bg-[#F4F7FB] hover:text-[#1B2B45]' }}">
                        All Requests
                    </a>
                    <a href="{{ route('approvals.index', array_merge(request()->except('page'), ['type' => 'requisition'])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ request('type') === 'requisition' ? 'bg-[#3478F6] text-white shadow-xs' : 'text-[#738198] hover:bg-[#F4F7FB] hover:text-[#1B2B45]' }}">
                        Store Requisitions
                    </a>
                    <a href="{{ route('approvals.index', array_merge(request()->except('page'), ['type' => 'purchase_order'])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ request('type') === 'purchase_order' ? 'bg-[#3478F6] text-white shadow-xs' : 'text-[#738198] hover:bg-[#F4F7FB] hover:text-[#1B2B45]' }}">
                        Purchase Orders
                    </a>
                    <a href="{{ route('approvals.index', array_merge(request()->except('page'), ['type' => 'expense'])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ request('type') === 'expense' ? 'bg-[#3478F6] text-white shadow-xs' : 'text-[#738198] hover:bg-[#F4F7FB] hover:text-[#1B2B45]' }}">
                        Expenses & Capex
                    </a>
                </div>

                <!-- Search & Filters -->
                <form method="GET" action="{{ route('approvals.index') }}" class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    <div class="relative flex-1 sm:w-64">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#738198]">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ref, dept, subject..."
                               class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-[#E5EAF1] text-xs font-medium focus:ring-2 focus:ring-[#3478F6]/20 focus:border-[#3478F6] bg-[#F4F7FB]/50 text-[#1B2B45]">
                    </div>

                    <select name="status" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Action</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="revision_requested" {{ request('status') === 'revision_requested' ? 'selected' : '' }}>Revision Requested</option>
                    </select>

                    <select name="priority" onchange="this.form.submit()" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs font-medium bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20">
                        <option value="">All Priorities</option>
                        <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Approvals Main Table -->
        <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F4F7FB]/70 border-b border-[#E5EAF1] text-[11px] uppercase tracking-wider text-[#738198] font-bold">
                            <th class="py-3 px-4">Ref #</th>
                            <th class="py-3 px-4">Subject & Department</th>
                            <th class="py-3 px-4">Approval Type</th>
                            <th class="py-3 px-4">Requester</th>
                            <th class="py-3 px-4 text-center">Priority</th>
                            <th class="py-3 px-4 text-right">Value / Amount</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4">Submitted</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                        @forelse($requests as $req)
                            @php
                                $reqData = [
                                    'id' => $req->id,
                                    'reference_no' => $req->reference_no,
                                    'title' => $req->title,
                                    'department' => $req->department ?? 'General Operations',
                                    'approval_type' => $req->approval_type,
                                    'type_label' => ucwords(str_replace('_', ' ', $req->approval_type)),
                                    'requester' => $req->requester?->name ?? 'System Staff',
                                    'priority' => $req->priority ?? 'normal',
                                    'amount' => $req->amount ? number_format($req->amount, 2) : null,
                                    'status' => $req->status,
                                    'comments' => $req->comments,
                                    'date' => $req->created_at->format('M d, Y H:i'),
                                    'action_url' => route('approvals.action', $req->id),
                                ];
                            @endphp
                            <tr class="hover:bg-[#F4F7FB]/50 transition group">
                                <td class="py-3 px-4 font-mono font-bold text-[#3478F6]">
                                    <button type="button" @click='openReview(@json($reqData))' class="hover:underline">
                                        {{ $req->reference_no }}
                                    </button>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-[#1B2B45] group-hover:text-[#3478F6] transition">{{ $req->title }}</div>
                                    <div class="text-[10px] text-[#738198] font-medium">{{ $req->department ?? 'General Operations' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-[#F4F7FB] text-[#1B2B45] border border-[#E5EAF1]">
                                        {{ str_replace('_', ' ', $req->approval_type) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-[#738198] font-medium">
                                    {{ $req->requester?->name ?? 'Staff' }}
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
                                <td class="py-3 px-4 text-right font-bold text-[#1B2B45]">
                                    @if($req->amount)
                                        <span x-text="currencySymbol">$</span>{{ number_format($req->amount, 2) }}
                                    @else
                                        <span class="text-[#738198] font-normal">—</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($req->status === 'approved')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#16A36A]/10 text-[#16A36A] border border-[#16A36A]/20">Approved</span>
                                    @elseif($req->status === 'rejected')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E5484D]/10 text-[#E5484D] border border-[#E5484D]/20">Rejected</span>
                                    @elseif($req->status === 'revision_requested')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-[#E7A33E] border border-amber-200">Revision</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E7A33E]/10 text-[#E7A33E] border border-[#E7A33E]/20">Pending Action</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-[#738198] font-mono text-[11px]">
                                    {{ $req->created_at->format('M d, H:i') }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" @click='openReview(@json($reqData))'
                                                class="px-2.5 py-1 rounded-lg border border-[#E5EAF1] hover:bg-[#F4F7FB] text-[#1B2B45] font-bold text-[10px] transition flex items-center gap-1 shadow-2xs">
                                            <i data-lucide="eye" class="w-3 h-3 text-[#3478F6]"></i>
                                            <span>Review</span>
                                        </button>
                                        @if($req->status === 'pending')
                                            <form method="POST" action="{{ route('approvals.action', $req->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" onclick="return confirm('Authorize request #{{ $req->reference_no }}?')"
                                                        class="px-2.5 py-1 rounded-lg bg-[#16A36A] text-white hover:bg-emerald-700 font-bold text-[10px] transition shadow-xs">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 text-center text-[#738198]">
                                    <i data-lucide="shield-check" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40"></i>
                                    <p class="text-sm font-bold text-[#1B2B45]">No pending approval requests in this queue.</p>
                                    <p class="text-xs text-[#738198] mt-1">All departmental requisitions and purchase orders are processed.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/30">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>

        <!-- REVIEW SLIDE DRAWER / MODAL -->
        <div x-show="reviewDrawer" x-cloak class="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" @click="reviewDrawer = false"></div>

            <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
                <div class="w-screen max-w-md bg-white border-l border-[#E5EAF1] shadow-2xl flex flex-col justify-between"
                     x-show="reviewDrawer"
                     x-transition:enter="transform transition ease-in-out duration-300 sm:duration-400"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in-out duration-300 sm:duration-400"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full">

                    <!-- Drawer Header -->
                    <div class="p-5 border-b border-[#E5EAF1] bg-[#F4F7FB]/50 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#3478F6]" x-text="selectedReq?.type_label"></span>
                            <h3 class="text-base font-black text-[#1B2B45] mt-0.5 flex items-center gap-2">
                                <span x-text="selectedReq?.reference_no"></span>
                            </h3>
                        </div>
                        <button type="button" @click="reviewDrawer = false" class="text-[#738198] hover:text-[#1B2B45] p-1 rounded-lg hover:bg-white border border-transparent hover:border-[#E5EAF1] transition">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Drawer Body -->
                    <div class="p-5 overflow-y-auto space-y-5 flex-1 text-xs">
                        <!-- Key Metadata Card -->
                        <div class="bg-[#F4F7FB]/70 rounded-xl p-4 border border-[#E5EAF1] space-y-2.5">
                            <div class="flex justify-between items-center">
                                <span class="text-[#738198] font-medium">Department</span>
                                <span class="font-bold text-[#1B2B45]" x-text="selectedReq?.department"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[#738198] font-medium">Requester</span>
                                <span class="font-bold text-[#1B2B45]" x-text="selectedReq?.requester"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[#738198] font-medium">Submitted Date</span>
                                <span class="font-mono text-[#1B2B45]" x-text="selectedReq?.date"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[#738198] font-medium">Priority</span>
                                <span class="font-bold uppercase text-[10px] px-2 py-0.5 rounded"
                                      :class="{
                                          'bg-rose-50 text-[#E5484D] border border-rose-200': selectedReq?.priority === 'urgent',
                                          'bg-amber-50 text-[#E7A33E] border border-amber-200': selectedReq?.priority === 'high',
                                          'bg-slate-100 text-[#738198]': selectedReq?.priority === 'normal'
                                      }"
                                      x-text="selectedReq?.priority"></span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-[#E5EAF1]" x-show="selectedReq?.amount">
                                <span class="text-[#738198] font-medium">Total Value</span>
                                <span class="text-sm font-black text-[#1B2B45]"><span x-text="currencySymbol">$</span><span x-text="selectedReq?.amount"></span></span>
                            </div>
                        </div>

                        <!-- Description & Purpose -->
                        <div>
                            <h4 class="font-bold text-[#1B2B45] mb-1.5 uppercase text-[10px] tracking-wider text-[#738198]">Subject & Justification</h4>
                            <div class="bg-white p-3.5 rounded-xl border border-[#E5EAF1] text-[#1B2B45] font-medium leading-relaxed" x-text="selectedReq?.title"></div>
                        </div>

                        <!-- Notes / Existing Comments -->
                        <div x-show="selectedReq?.comments">
                            <h4 class="font-bold text-[#1B2B45] mb-1.5 uppercase text-[10px] tracking-wider text-[#738198]">Audit Trail / Notes</h4>
                            <div class="bg-amber-50/60 p-3 rounded-xl border border-amber-200/60 text-[#1B2B45]" x-text="selectedReq?.comments"></div>
                        </div>

                        <!-- Fast Action Form -->
                        <div class="border-t border-[#E5EAF1] pt-4" x-show="selectedReq?.status === 'pending'">
                            <h4 class="font-bold text-[#1B2B45] mb-2 uppercase text-[10px] tracking-wider text-[#738198]">Manager Decision</h4>
                            <form :action="selectedReq?.action_url" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-[11px] font-bold text-[#1B2B45] mb-1">Approval Notes / Reason (Optional)</label>
                                    <textarea name="comments" rows="2" placeholder="Add approval remarks or instructions..."
                                              class="w-full p-2.5 rounded-lg border border-[#E5EAF1] text-xs bg-[#F4F7FB]/50 text-[#1B2B45] focus:ring-2 focus:ring-[#3478F6]/20"></textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <button type="submit" name="action" value="approve"
                                            class="w-full py-2.5 rounded-lg bg-[#16A36A] hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-xs">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        <span>Authorize / Approve</span>
                                    </button>
                                    <button type="submit" name="action" value="reject"
                                            class="w-full py-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-[#E5484D] border border-rose-200 font-bold text-xs transition flex items-center justify-center gap-1.5">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                        <span>Reject Request</span>
                                    </button>
                                </div>
                                <button type="submit" name="action" value="revision"
                                        class="w-full py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-[#E7A33E] border border-amber-200 font-bold text-xs transition flex items-center justify-center gap-1.5">
                                    <i data-lucide="corner-up-left" class="w-3.5 h-3.5"></i>
                                    <span>Return for Revision</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Drawer Footer -->
                    <div class="p-4 border-t border-[#E5EAF1] bg-[#F4F7FB]/50 flex justify-end">
                        <button type="button" @click="reviewDrawer = false" class="px-4 py-1.5 rounded-lg border border-[#E5EAF1] bg-white text-[#1B2B45] font-bold text-xs hover:bg-[#F4F7FB] transition">
                            Close Review
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
