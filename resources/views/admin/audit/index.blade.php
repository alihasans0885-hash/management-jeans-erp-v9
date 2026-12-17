<x-app-layout>
    <x-slot name="title">Activity Audit Timeline</x-slot>
    <x-slot name="headerTitle">System Activity &amp; Audit Log</x-slot>

    <div class="space-y-6">
        <div class="bg-white p-4 rounded-2xl border border-[#DEE4EE] shadow-xs">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or description..." class="px-3 py-2 rounded-lg border border-slate-200 bg-slate-50">
                <select name="user_id" class="px-3 py-2 rounded-lg border border-slate-200 bg-slate-50">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ request('date') }}" class="px-3 py-2 rounded-lg border border-slate-200 bg-slate-50">
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-lg bg-[#254B85] text-white font-bold hover:bg-[#1B3A6B]">Filter Logs</button>
                    @if(request()->hasAny(['search', 'user_id', 'date']))
                        <a href="{{ route('admin.audit.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-[#DEE4EE] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Action</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-4 py-3 font-mono text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                                <td class="px-4 py-3 font-bold text-[#172A4A]">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#E7EEF9] text-[#254B85]">{{ $log->action }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                                <td class="px-4 py-3 font-mono text-slate-400">{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No activity logs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
