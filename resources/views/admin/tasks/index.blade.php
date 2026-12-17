@extends('layouts.app')

@section('title', 'Task Assignments & Kanban - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Employee Task Assignments & Kanban Tracker</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Assign operational floor directives, track completion milestones, and inspect department deliverables.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createTaskModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Assign New Task
            </button>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-start">
        <!-- Pending Column -->
        <div class="bg-slate-100/70 p-4 rounded-xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                    <h3 class="text-xs font-bold text-slate-700 uppercase">Pending Directive</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">{{ count($kanban['pending']) }}</span>
            </div>
            <div class="space-y-3">
                @forelse($kanban['pending'] as $task)
                @include('admin.tasks._card', ['task' => $task])
                @empty
                <div class="p-4 text-center text-xs text-slate-400">No pending tasks.</div>
                @endforelse
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="bg-indigo-50/50 p-4 rounded-xl border border-indigo-100">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-indigo-100">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                    <h3 class="text-xs font-bold text-indigo-900 uppercase">In Progress</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-indigo-200 text-indigo-800 text-xs font-bold">{{ count($kanban['in_progress']) }}</span>
            </div>
            <div class="space-y-3">
                @forelse($kanban['in_progress'] as $task)
                @include('admin.tasks._card', ['task' => $task])
                @empty
                <div class="p-4 text-center text-xs text-indigo-300">No in-progress tasks.</div>
                @endforelse
            </div>
        </div>

        <!-- On Hold Column -->
        <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-100">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-amber-100">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h3 class="text-xs font-bold text-amber-900 uppercase">On Hold / Blocked</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-800 text-xs font-bold">{{ count($kanban['on_hold']) }}</span>
            </div>
            <div class="space-y-3">
                @forelse($kanban['on_hold'] as $task)
                @include('admin.tasks._card', ['task' => $task])
                @empty
                <div class="p-4 text-center text-xs text-amber-300">No tasks on hold.</div>
                @endforelse
            </div>
        </div>

        <!-- Completed Column -->
        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-emerald-100">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <h3 class="text-xs font-bold text-emerald-900 uppercase">Completed</h3>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-emerald-200 text-emerald-800 text-xs font-bold">{{ count($kanban['completed']) }}</span>
            </div>
            <div class="space-y-3">
                @forelse($kanban['completed'] as $task)
                @include('admin.tasks._card', ['task' => $task])
                @empty
                <div class="p-4 text-center text-xs text-emerald-300">No completed tasks yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Assign Task Modal -->
    <div id="createTaskModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Assign Operational Task</h3>
                <button onclick="document.getElementById('createTaskModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.tasks.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Task Title *</label>
                    <input type="text" name="title" placeholder="e.g. Inspect Fabric Roll Lot #8493 for Selvedge Defect" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Department</label>
                        <select name="department_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Assignee *</label>
                        <select name="assigned_to" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Employee</option>
                            @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Priority *</label>
                        <select name="priority" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent / Critical</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase">Due Date</label>
                        <input type="date" name="due_date" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Description & Specifications</label>
                    <textarea name="description" rows="3" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createTaskModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Assign Directive</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
