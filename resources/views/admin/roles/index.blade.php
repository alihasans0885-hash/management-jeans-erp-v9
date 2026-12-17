@extends('layouts.app')

@section('title', 'Roles & Permission Matrix - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Enterprise Roles & Access Matrix</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Configure functional job profiles, clone role configurations, and audit permissions across all manufacturing modules.</p>
        </div>
        <div>
            <button onclick="document.getElementById('createRoleModal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create New Role
            </button>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded bg-indigo-50 text-indigo-700 font-mono text-xs font-bold">{{ $role->slug }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                        {{ $role->users_count }} Users Assigned
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 mt-3">{{ $role->name }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $role->description ?: 'Standard factory operational role.' }}</p>
                
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-600">Permissions Granted:</span>
                    <strong class="text-indigo-600 font-semibold">{{ $role->permissions_count }} Permissions</strong>
                </div>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">ID: #{{ $role->id }}</span>
                <a href="{{ route('admin.roles.matrix', $role) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Edit Matrix &rarr;
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Create Role Modal -->
    <div id="createRoleModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Define New Role Profile</h3>
                <button onclick="document.getElementById('createRoleModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Role Title *</label>
                    <input type="text" name="name" placeholder="e.g. Laser Department Specialist" required
                           oninput="document.getElementById('role-slug-input').value = this.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')"
                           class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-[#254B85] focus:ring-[#254B85]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">System Slug *</label>
                    <input id="role-slug-input" type="text" name="slug" placeholder="e.g. laser-specialist" required class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-[#254B85] focus:ring-[#254B85]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Clone Permissions From Existing Role</label>
                    <select name="clone_role_id" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Start with empty permissions</option>
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }} ({{ $r->permissions_count }} perms)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase">Description</label>
                    <textarea name="description" rows="2" class="mt-1 w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('createRoleModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold">Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
