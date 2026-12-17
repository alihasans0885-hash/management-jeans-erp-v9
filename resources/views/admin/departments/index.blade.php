@extends('layouts.app')

@section('title', 'Dynamic Departments Manager - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dynamic Department & Roster Management</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Configure manufacturing units, assign designated Department Heads, and organize operational personnel rosters.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createDeptModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Department
            </button>
        </div>
    </div>

    <!-- Departments Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($departments as $dept)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded bg-slate-100 text-slate-800 font-mono text-xs font-bold">{{ $dept->code }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $dept->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $dept->is_active ? 'Active' : 'Archived' }}
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 mt-3">{{ $dept->name }}</h3>
                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $dept->description ?: 'No operational description provided.' }}</p>
                
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Head of Dept:</span>
                        <strong class="text-slate-900">{{ $dept->head?->name ?? 'None' }}</strong>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Personnel Count:</span>
                        <strong class="text-indigo-600">{{ $dept->users_count }} Assigned</strong>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Active Tasks:</span>
                        <strong class="text-amber-600">{{ $dept->tasks_count }} Directive(s)</strong>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400 font-mono text-[10px]">ID: #{{ $dept->id }}</span>
                <button onclick="openEditDeptModal({{ $dept->toJson() }})" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    Edit Structure &rarr;
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">
            No departments found. Seed default factory departments from the terminal or create one now.
        </div>
        @endforelse
    </div>

    <!-- Create Department Modal -->
    <div id="createDeptModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Add New Department</h3>
                <button onclick="document.getElementById('createDeptModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.departments.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Department Name *</label>
                    <input type="text" name="name" placeholder="e.g. Laser Whisker & Dry Process" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Department Code *</label>
                    <input type="text" name="code" placeholder="e.g. LASER" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Designated Head of Department</label>
                    <select name="head_user_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Select Employee / Incharge</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Description & Responsibilities</label>
                    <textarea name="description" rows="3" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Operational duties, manufacturing line assignment..."></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createDeptModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
