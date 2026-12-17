@extends('layouts.app')

@section('title', 'Direct Permission Overrides - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Custom Permission Overrides: {{ $user->name }}</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Configure user-specific exceptions. Explicit grants bypass role permissions; explicit denies block even if permitted by assigned role.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded bg-slate-100 text-slate-700 font-mono text-xs">
                Roles: {{ $user->roles->pluck('name')->join(', ') ?: 'None' }}
            </span>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.users.permissions.save', $user) }}" method="POST">
        @csrf
        <div class="space-y-6">
            @foreach($permissionsByModule as $module => $permissions)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">{{ $module }} Permissions</h3>
                    <span class="text-xs text-slate-500">{{ count($permissions) }} permissions</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($permissions as $perm)
                    @php
                        $hasFromRole = in_array($perm->id, $rolePermissionIds);
                        $overrideState = isset($userOverrides[$perm->id]) ? ($userOverrides[$perm->id] ? 'granted' : 'denied') : 'default';
                    @endphp
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <span class="text-xs font-semibold text-slate-900">{{ $perm->name }}</span>
                            <span class="ml-2 font-mono text-[10px] text-slate-500">({{ $perm->slug }})</span>
                            <div class="text-[11px] text-slate-500">
                                Inherited from role: 
                                <span class="font-semibold {{ $hasFromRole ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $hasFromRole ? 'Allowed' : 'Not Granted' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-xs">
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="overrides[{{ $perm->id }}]" value="default" {{ $overrideState === 'default' ? 'checked' : '' }} class="text-slate-600 focus:ring-slate-500">
                                <span class="text-slate-600">Default (Inherit)</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="overrides[{{ $perm->id }}]" value="granted" {{ $overrideState === 'granted' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                <span class="text-emerald-700 font-semibold">Force Grant</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="overrides[{{ $perm->id }}]" value="denied" {{ $overrideState === 'denied' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                                <span class="text-rose-700 font-semibold">Force Deny</span>
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="flex justify-end gap-3 sticky bottom-4 bg-white/90 backdrop-blur-md p-4 rounded-xl border border-slate-200 shadow-lg">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow transition">
                    Save Permission Overrides
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
