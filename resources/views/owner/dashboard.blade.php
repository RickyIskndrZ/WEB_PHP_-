<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Executive Overview</h1>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card p-6 bg-gradient-to-br from-indigo-500/10 to-purple-600/10">
            <div class="text-sm font-medium text-slate-600 dark:text-slate-300">Total Revenue</div>
            <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">${{ number_format($stats['revenue'], 2) }}</div>
        </div>
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Occupancy Rate</div>
            <div class="mt-2 text-3xl font-bold text-emerald-500">{{ $stats['occupancy_rate'] }}%</div>
        </div>
        <div class="glass-card p-6 border-l-4 border-l-red-500">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Pending Approvals</div>
            <div class="mt-2 text-3xl font-bold text-red-500">{{ $stats['pending_approvals'] }}</div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Revenue Chart (Mock)</h2>
            <div class="h-48 w-full bg-slate-100 dark:bg-slate-700/50 rounded-lg flex items-center justify-center border border-slate-200 dark:border-slate-600">
                <span class="text-slate-400 text-sm">Chart rendering area</span>
            </div>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Action Items</h2>
            @if($stats['pending_approvals'] > 0)
                <div class="p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-lg">
                    <p class="text-red-700 dark:text-red-400 font-medium">You have {{ $stats['pending_approvals'] }} pending approval requests.</p>
                    <button hx-get="/owner/approvals" hx-target="#main-content" class="mt-2 text-sm bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 px-3 py-1 rounded hover:bg-red-200 dark:hover:bg-red-500/30 transition">Review Now</button>
                </div>
            @else
                <p class="text-slate-500">All caught up! No pending approvals.</p>
            @endif
        </div>
    </div>
</div>
