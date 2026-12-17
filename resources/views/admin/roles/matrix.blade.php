@extends('layouts.app')

@section('title', 'Role Permission Matrix: ' . $role->name . ' - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.roles.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Permission Matrix: {{ $role->name }}</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Check or uncheck individual module permissions to govern backend capabilities for this role.</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleAllCheckboxes(true)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                Select All
            </button>
            <button type="button" onclick="toggleAllCheckboxes(false)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                Deselect All
            </button>
        </div>
    </div>

    <!-- Matrix Form -->
    <form action="{{ route('admin.roles.matrix.update', $role) }}" method="POST">
        @csrf
        <div class="space-y-6">
            @foreach($permissionsByModule as $module => $permissions)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-800 text-sm">{{ $module }}</span>
                        <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-mono text-[10px]">{{ count($permissions) }} actions</span>
                    </div>
                    <button type="button" onclick="toggleModuleCheckboxes('{{ \Illuminate\Support\Str::slug($module) }}')" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Toggle Section
                    </button>
                </div>
                <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($permissions as $perm)
                    @php $checked = in_array($perm->id, $assignedPermissionIds); @endphp
                    <label class="perm-item flex items-start gap-3 p-3 rounded-lg border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50/20 cursor-pointer transition">
                        <input type="checkbox" name="permission_ids[]" value="{{ $perm->id }}" {{ $checked ? 'checked' : '' }} class="perm-checkbox mt-0.5 rounded text-indigo-600 focus:ring-indigo-500 module-{{ \Illuminate\Support\Str::slug($module) }}">
                        <div>
                            <span class="text-xs font-semibold text-slate-900 block">{{ $perm->name }}</span>
                            <span class="text-[10px] font-mono text-slate-500">{{ $perm->slug }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach

            <!-- Action Bar -->
            <div class="flex justify-end gap-3 sticky bottom-4 bg-white/90 backdrop-blur-md p-4 rounded-xl border border-slate-200 shadow-lg">
                <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow transition">
                    Save Permission Matrix
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function toggleAllCheckboxes(checked) {
    document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = checked);
}
function toggleModuleCheckboxes(slug) {
    const boxes = document.querySelectorAll('.module-' + slug);
    const anyUnchecked = Array.from(boxes).some(cb => !cb.checked);
    boxes.forEach(cb => cb.checked = anyUnchecked);
}
</script>
@endsection
