@extends('layouts.app')

@section('title', 'Security & Audit Logs - JMCL ERP')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Security Audit Logs & Access Events</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Immutable security tracking of logins, role updates, permission overrides, and unauthorized access attempts.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.security.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <select name="event_type" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Event Types</option>
                    @foreach($eventTypes as $et)
                    <option value="{{ $et }}" {{ request('event_type') == $et ? 'selected' : '' }}>{{ $et }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="severity" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Severities</option>
                    <option value="info" {{ request('severity') == 'info' ? 'selected' : '' }}>Info</option>
                    <option value="warning" {{ request('severity') == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="danger" {{ request('severity') == 'danger' ? 'selected' : '' }}>Critical / Danger</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold transition">Filter</button>
                @if(request()->hasAny(['event_type', 'severity']))
                <a href="{{ route('admin.security.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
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
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-800">{{ $log->user?->name ?? 'System Guest' }}</td>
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
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">No security audit logs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
