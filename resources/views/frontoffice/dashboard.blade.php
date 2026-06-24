<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Front Office Dashboard</h1>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Guests</div>
            <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['total_guests'] }}</div>
        </div>
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Rooms</div>
            <div class="mt-2 text-3xl font-bold text-slate-800 dark:text-slate-100">{{ $stats['total_rooms'] }}</div>
        </div>
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Occupied</div>
            <div class="mt-2 text-3xl font-bold text-emerald-500">{{ $stats['occupied_rooms'] }}</div>
        </div>
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Available</div>
            <div class="mt-2 text-3xl font-bold text-blue-500">{{ $stats['available_rooms'] }}</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-card p-6 mt-6">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Quick Actions</h2>
        <div class="flex space-x-4">
            <button class="btn-primary flex items-center"><i class="fa-solid fa-plus mr-2"></i> New Reservation</button>
            <button class="btn-secondary flex items-center"><i class="fa-solid fa-sign-in-alt mr-2"></i> Quick Check-In</button>
            <button class="btn-secondary flex items-center"><i class="fa-solid fa-sign-out-alt mr-2"></i> Check-Out</button>
        </div>
    </div>
</div>
