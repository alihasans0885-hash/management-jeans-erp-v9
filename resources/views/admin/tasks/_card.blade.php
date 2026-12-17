<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition">
    <div class="flex items-center justify-between">
        <span class="font-mono text-[10px] font-bold text-slate-500">{{ $task->task_no }}</span>
        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase
            {{ $task->priority === 'urgent' ? 'bg-rose-100 text-rose-700' : ($task->priority === 'high' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
            {{ $task->priority }}
        </span>
    </div>
    <h4 class="text-xs font-bold text-slate-900 mt-2 leading-snug">{{ $task->title }}</h4>
    @if($task->description)
    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $task->description }}</p>
    @endif
    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
        <span>To: <strong class="text-slate-800">{{ $task->assignedTo?->name ?? 'Unassigned' }}</strong></span>
        <span>{{ $task->due_date?->format('M d') ?? 'No date' }}</span>
    </div>
    <div class="mt-2 flex items-center justify-between text-[11px]">
        <div class="w-24 bg-slate-100 rounded-full h-1.5 overflow-hidden">
            <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $task->progress_percent }}%"></div>
        </div>
        <form action="{{ route('admin.tasks.status', $task) }}" method="POST" class="inline-flex">
            @csrf
            <select name="status" onchange="this.form.submit()" class="text-[10px] py-0 px-2 rounded border-slate-200 bg-slate-50 text-slate-700 font-medium cursor-pointer">
                <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="on_hold" {{ $task->status === 'on_hold' ? 'selected' : '' }}>On Hold</option>
                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Done</option>
            </select>
        </form>
    </div>
</div>
