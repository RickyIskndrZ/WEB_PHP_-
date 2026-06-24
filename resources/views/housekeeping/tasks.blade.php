<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Housekeeping Task Board</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Pending Column -->
        <div class="glass-card p-4 min-h-[400px]">
            <h3 class="font-semibold text-slate-700 dark:text-slate-200 mb-4 pb-2 border-b border-slate-200 dark:border-slate-700 flex justify-between">
                <span>Pending</span>
                <span class="bg-slate-200 dark:bg-slate-700 text-xs px-2 py-1 rounded-full">{{ $tasks->where('status', 'Pending')->count() }}</span>
            </h3>
            <div class="space-y-3">
                @foreach($tasks->where('status', 'Pending') as $task)
                <div class="bg-white/80 dark:bg-slate-800/80 p-4 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/30 px-2 py-1 rounded">Room {{ $task->room_number }}</span>
                        <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($task->scheduled_date)->format('M d') }}</span>
                    </div>
                    <p class="text-sm text-slate-700 dark:text-slate-300 mb-3">Assigned to: {{ $task->assigned_to ?? 'Unassigned' }}</p>
                    <button hx-post="/hk/tasks/{{ $task->id }}/start" hx-on::after-request="htmx.ajax('GET', '/hk/tasks', '#main-content')" class="w-full text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-400 dark:hover:bg-indigo-900/50 py-2 rounded transition-colors">Start Cleaning</button>
                </div>
                @endforeach
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="glass-card p-4 min-h-[400px]">
            <h3 class="font-semibold text-slate-700 dark:text-slate-200 mb-4 pb-2 border-b border-slate-200 dark:border-slate-700 flex justify-between">
                <span>In Progress</span>
                <span class="bg-slate-200 dark:bg-slate-700 text-xs px-2 py-1 rounded-full">{{ $tasks->where('status', 'In Progress')->count() }}</span>
            </h3>
            <div class="space-y-3">
                @foreach($tasks->where('status', 'In Progress') as $task)
                <div class="bg-white/80 dark:bg-slate-800/80 p-4 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 border-l-4 border-l-yellow-500 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold text-yellow-600 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-900/30 px-2 py-1 rounded">Room {{ $task->room_number }}</span>
                        <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($task->scheduled_date)->format('M d') }}</span>
                    </div>
                    <p class="text-sm text-slate-700 dark:text-slate-300 mb-3">Assigned to: {{ $task->assigned_to ?? 'Unassigned' }}</p>
                    <button hx-post="/hk/tasks/{{ $task->id }}/complete" hx-on::after-request="htmx.ajax('GET', '/hk/tasks', '#main-content')" class="w-full text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-400 dark:hover:bg-emerald-900/50 py-2 rounded transition-colors">Mark Completed</button>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Completed Column -->
        <div class="glass-card p-4 min-h-[400px]">
            <h3 class="font-semibold text-slate-700 dark:text-slate-200 mb-4 pb-2 border-b border-slate-200 dark:border-slate-700 flex justify-between">
                <span>Completed</span>
                <span class="bg-slate-200 dark:bg-slate-700 text-xs px-2 py-1 rounded-full">{{ $tasks->where('status', 'Completed')->count() }}</span>
            </h3>
            <div class="space-y-3">
                @foreach($tasks->where('status', 'Completed') as $task)
                <div class="bg-white/50 dark:bg-slate-800/50 p-4 rounded-lg border border-emerald-200 dark:border-emerald-900/50 opacity-75">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">Room {{ $task->room_number }}</span>
                    </div>
                    <p class="text-xs text-slate-500 line-through">Task completed by {{ $task->assigned_to }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
