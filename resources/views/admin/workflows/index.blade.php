@extends('layouts.app')

@section('title', 'Approval Workflows Builder - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Multi-Stage Approval Workflows</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Configure sequential endorsement and approval stages for store requisitions, high-value purchase orders, and stock adjustments.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createWorkflowModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Design New Workflow
            </button>
        </div>
    </div>

    <!-- Workflows List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($workflows as $wf)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 hover:border-indigo-400 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded bg-indigo-50 text-indigo-700 font-mono text-xs font-bold uppercase">{{ $wf->module }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $wf->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $wf->is_active ? 'Active' : 'Disabled' }}
                </span>
            </div>
            <h3 class="text-base font-bold text-slate-900 mt-3">{{ $wf->name }}</h3>
            <div class="mt-2 text-xs text-slate-500 flex items-center gap-4">
                <span>Dept: <strong class="text-slate-700">{{ $wf->department?->name ?? 'All Departments' }}</strong></span>
                <span>Threshold: <strong class="text-slate-700">${{ number_format($wf->min_amount, 2) }} {{ $wf->max_amount ? '- $' . number_format($wf->max_amount, 2) : '+' }}</strong></span>
            </div>

            <!-- Stages Sequence -->
            <div class="mt-5 pt-4 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Sequential Approval Stages:</h4>
                <div class="space-y-2">
                    @foreach($wf->stages as $stage)
                    <div class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                        <span class="w-5 h-5 rounded-full bg-indigo-600 text-white font-bold text-[10px] flex items-center justify-center">
                            {{ $stage->stage_order }}
                        </span>
                        <div class="flex-1">
                            <span class="font-semibold text-slate-900">{{ $stage->stage_name }}</span>
                            <span class="text-slate-500 block text-[11px]">
                                Approver: {{ $stage->role?->name ?? ($stage->user?->name ?? 'Department Head') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">
            No custom approval workflows configured.
        </div>
        @endforelse
    </div>

    <!-- Create Workflow Modal -->
    <div id="createWorkflowModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Define Multi-Stage Workflow</h3>
                <button onclick="document.getElementById('createWorkflowModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.workflows.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Workflow Name *</label>
                    <input type="text" name="name" placeholder="e.g. Denim Store Requisition Approval" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Module *</label>
                        <select name="module" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="store_requisition">Store Requisition</option>
                            <option value="purchase_order">Purchase Order</option>
                            <option value="stock_adjustment">Stock Adjustment</option>
                            <option value="expense">Expense Voucher</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Department</label>
                        <select name="department_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200">
                    <h4 class="text-xs font-bold text-slate-700 uppercase mb-2">Stage 1: Floor / Officer Verification</h4>
                    <input type="text" name="stages[0][stage_name]" value="Initial Verification" required class="w-full text-xs rounded-lg border-slate-300 mb-2">
                    <input type="hidden" name="stages[0][approver_type]" value="role">
                    <select name="stages[0][role_id]" class="w-full text-xs rounded-lg border-slate-300">
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-3 border-t border-slate-200">
                    <h4 class="text-xs font-bold text-slate-700 uppercase mb-2">Stage 2: Department Manager Signoff</h4>
                    <input type="text" name="stages[1][stage_name]" value="Managerial Endorsement" required class="w-full text-xs rounded-lg border-slate-300 mb-2">
                    <input type="hidden" name="stages[1][approver_type]" value="role">
                    <select name="stages[1][role_id]" class="w-full text-xs rounded-lg border-slate-300">
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createWorkflowModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Create Workflow</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
