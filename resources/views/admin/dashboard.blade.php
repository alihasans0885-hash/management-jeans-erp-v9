@extends('layouts.app')

@section('title', 'Admin & Control Center - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center p-2 bg-indigo-50 text-indigo-700 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Administration & Control Center</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Centralized RBAC management, dynamic department rosters, workflow governance, and security audits.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#254B85] hover:bg-[#1B3A6B] text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Manage Users
            </a>
            <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Permission Matrix
            </a>
            <a href="{{ route('admin.backups.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#D9902F] hover:bg-[#b87621] text-white rounded-lg text-sm font-semibold shadow-sm transition">
                <i data-lucide="database-backup" class="w-4 h-4"></i>
                Backups
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Users</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ $stats['total_users'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">{{ $stats['active_users'] }} active</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Departments</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ $stats['total_departments'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-medium">Factory lines</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Enterprise Roles</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ $stats['total_roles'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-medium">{{ $stats['total_permissions'] }} perms</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pending Tasks</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-amber-600">{{ $stats['pending_tasks'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-medium">{{ $stats['in_progress_tasks'] }} active</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Overdue Tasks</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-rose-600">{{ $stats['overdue_tasks'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-medium">Critical</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">Workflows</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-indigo-600">{{ $stats['total_workflows'] }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-medium">Multi-stage</span>
            </div>
        </div>
    </div>

    <!-- Live Department Operations Monitor (Super Admin Real-Time Feed) -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5"
         x-data="jmclAdminLiveMonitor()"
         x-init="init()">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Live Department Operations Monitor</h2>
                    <p class="text-xs text-slate-500">Real-time form entries &amp; actions across all departments (5s live sync &bull; Last: <span class="font-mono" x-text="updatedAt"></span>)</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-1 text-[11px] font-semibold">
                <template x-for="tab in ['All', 'Store', 'Warehouse', 'Production', 'Purchase', 'Sales', 'Accounts', 'IT', 'HR', 'Admin']" :key="tab">
                    <button type="button" @click="deptFilter = tab"
                            :class="deptFilter === tab ? 'bg-[#1E40AF] text-white' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:text-slate-900'"
                            class="px-2.5 py-1 rounded-md transition" x-text="tab"></button>
                </template>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] uppercase text-slate-500">
                        <th class="py-2 px-3">Time</th>
                        <th class="py-2 px-3">Department</th>
                        <th class="py-2 px-3">Staff User</th>
                        <th class="py-2 px-3">Action / Module</th>
                        <th class="py-2 px-3">Submitted Data / Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-if="filteredFeed.length === 0">
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">Waiting for live department activity...</td></tr>
                    </template>
                    <template x-for="(item, idx) in filteredFeed" :key="item.title + '_' + item.ts + '_' + idx">
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono text-[11px] text-slate-500 whitespace-nowrap" x-text="item.time"></td>
                            <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#EFF6FF] text-[#1E40AF]" x-text="item.dept"></span></td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800" x-text="item.actor"></td>
                            <td class="py-2.5 px-3 font-bold text-slate-900"><a :href="item.url" class="hover:underline" x-text="item.title"></a></td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-md truncate" x-text="item.detail"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        window.jmclAdminLiveMonitor = function () {
            return {
                feed: [],
                lastSig: '',
                deptFilter: 'All',
                updatedAt: @json(now()->format('H:i:s')),
                init() {
                    this.load();
                    setInterval(() => { if (!document.hidden) this.load(); }, 5000);
                },
                async load() {
                    try {
                        const res = await fetch(@json(route('dashboard.live-pulse')), { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const d = await res.json();
                        const next = d.liveFeed || [];
                        const sig = JSON.stringify(next.map(i => i.title + i.ts));
                        if (sig !== this.lastSig) {
                            this.lastSig = sig;
                            this.feed = next;
                        }
                        this.updatedAt = d.updatedAt || this.updatedAt;
                    } catch {}
                },
                get filteredFeed() {
                    if (this.deptFilter === 'All') return this.feed;
                    return this.feed.filter(i => i.dept.toLowerCase().includes(this.deptFilter.toLowerCase()));
                }
            };
        };
    </script>

    <!-- Quick Module Navigation Hub -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.users.index') }}" class="group bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-400 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3 group-hover:bg-indigo-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-slate-900 group-hover:text-indigo-600 transition">User & Warehouse Access</h3>
            <p class="text-xs text-slate-500 mt-1">Configure credentials, warehouse restrictions, direct overrides, and lockouts.</p>
        </a>

        <a href="{{ route('admin.roles.index') }}" class="group bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-400 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-3 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-slate-900 group-hover:text-blue-600 transition">Roles & Permissions Matrix</h3>
            <p class="text-xs text-slate-500 mt-1">Dynamic visual matrix across Store, Cutting, Sewing, Barcode, Transport & Accounts.</p>
        </a>

        <a href="{{ route('admin.departments.index') }}" class="group bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-400 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 group-hover:bg-emerald-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h3 class="text-base font-semibold text-slate-900 group-hover:text-emerald-600 transition">Department Structure</h3>
            <p class="text-xs text-slate-500 mt-1">Hierarchical tree, designated Heads of Department, and team rosters.</p>
        </a>

        <a href="{{ route('admin.tasks.index') }}" class="group bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-400 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-3 group-hover:bg-amber-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <h3 class="text-base font-semibold text-slate-900 group-hover:text-amber-600 transition">Task Assignments & Kanban</h3>
            <p class="text-xs text-slate-500 mt-1">Assign floor priorities, track progress, and inspect deadline compliance.</p>
        </a>
    </div>

    <!-- Two Column Layout: Departments Summary & Recent Tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Dynamic Departments Activity -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Department Rosters & Active Units</h2>
                    <p class="text-xs text-slate-500">Distribution of operational personnel across manufacturing units</p>
                </div>
                <a href="{{ route('admin.departments.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View All &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                @forelse($departments as $dept)
                <div class="px-5 py-3.5 flex items-center justify-between hover:bg-slate-50 transition">
                    <div class="flex items-center gap-3">
                        <span class="min-w-[5.25rem] px-2 h-7 rounded-lg bg-slate-100 text-slate-700 font-mono text-[10px] font-bold flex items-center justify-center shrink-0">
                            {{ $dept->code }}
                        </span>
                        <div>
                            <span class="text-sm font-medium text-slate-900 block">{{ $dept->name }}</span>
                            <span class="text-xs text-slate-500">Head: {{ $dept->head?->name ?? 'Unassigned' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 text-xs">
                        <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-medium">{{ $dept->users_count }} personnel</span>
                        <span class="px-2 py-1 rounded bg-indigo-50 text-indigo-700 font-medium">{{ $dept->tasks_count }} tasks</span>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-sm text-slate-500">No departments configured yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Task Tracker Snapshot -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Urgent Floor Tasks & Deadlines</h2>
                    <p class="text-xs text-slate-500">Real-time operational directives across factory floors</p>
                </div>
                <a href="{{ route('admin.tasks.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Open Kanban &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                @forelse($recentTasks as $task)
                <div class="px-5 py-3.5 hover:bg-slate-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold text-slate-600">{{ $task->task_no }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $task->priority === 'urgent' ? 'bg-rose-100 text-rose-700' : ($task->priority === 'high' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $task->priority }}
                            </span>
                        </div>
                        <span class="text-xs text-slate-500">Due: {{ $task->due_date?->format('M d, Y') ?? 'No date' }}</span>
                    </div>
                    <h4 class="text-sm font-semibold text-slate-900 mt-1">{{ $task->title }}</h4>
                    <div class="flex items-center justify-between mt-2 text-xs text-slate-500">
                        <span>Assigned to: <strong class="text-slate-700">{{ $task->assignedTo?->name ?? 'Unassigned' }}</strong></span>
                        <div class="flex items-center gap-2">
                            <div class="w-20 bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $task->progress_percent }}%"></div>
                            </div>
                            <span class="font-medium text-slate-700">{{ $task->progress_percent }}%</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-sm text-slate-500">No active tasks logged.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Security Events & Audit Trail -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Security Audit Trail & Access Events</h2>
                <p class="text-xs text-slate-500">Real-time log of administrative logins, permission changes, and role reassignments</p>
            </div>
            <a href="{{ route('admin.security.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Full Security Log &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Timestamp</th>
                        <th class="px-5 py-3">User</th>
                        <th class="px-5 py-3">Event Type</th>
                        <th class="px-5 py-3">IP Address</th>
                        <th class="px-5 py-3">Description</th>
                        <th class="px-5 py-3">Severity</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($securityLogs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-800">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-5 py-3 font-mono text-slate-700">{{ $log->event_type }}</td>
                        <td class="px-5 py-3 text-slate-500 font-mono">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $log->description }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $log->severity === 'danger' ? 'bg-rose-100 text-rose-700' : ($log->severity === 'warning' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $log->severity }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-500">No security events logged yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
