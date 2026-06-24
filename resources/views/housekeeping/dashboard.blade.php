<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Housekeeping Dashboard</h1>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card p-6 border-l-4 border-l-red-500">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Dirty Rooms</div>
            <div class="mt-2 text-3xl font-bold text-red-500">{{ $stats['dirty_rooms'] }}</div>
        </div>
        <div class="glass-card p-6 border-l-4 border-l-yellow-500">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Cleaning in Progress</div>
            <div class="mt-2 text-3xl font-bold text-yellow-500">{{ $stats['cleaning_rooms'] }}</div>
        </div>
        <div class="glass-card p-6 border-l-4 border-l-blue-500">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Pending Tasks</div>
            <div class="mt-2 text-3xl font-bold text-blue-500">{{ $stats['pending_tasks'] }}</div>
        </div>
    </div>

    <div class="glass-card p-6 mt-6">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Housekeeping Status</h2>
        <p class="text-slate-600 dark:text-slate-400">Use the Task Board to assign cleaning schedules and manage room inspections.</p>
        <button hx-get="/hk/tasks" hx-target="#main-content" class="mt-4 btn-primary">Go to Task Board</button>
    </div>
</div>
