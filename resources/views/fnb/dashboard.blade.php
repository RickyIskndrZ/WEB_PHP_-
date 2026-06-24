<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">F&B Dashboard</h1>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Active Orders</div>
            <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['active_orders'] }}</div>
        </div>
        <div class="glass-card p-6">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Menu Items</div>
            <div class="mt-2 text-3xl font-bold text-slate-800 dark:text-slate-100">{{ $stats['menu_items'] }}</div>
        </div>
        <div class="glass-card p-6 border-l-4 border-l-orange-500">
            <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Low Stock Alerts</div>
            <div class="mt-2 text-3xl font-bold text-orange-500">{{ $stats['low_stock'] }}</div>
        </div>
    </div>

    <div class="glass-card p-6 mt-6">
        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-4">Terminal Access</h2>
        <p class="text-slate-600 dark:text-slate-400">Access the Point of Sale terminal to place dine-in or room service orders.</p>
        <button hx-get="/fnb/pos" hx-target="#main-content" class="mt-4 btn-primary flex items-center"><i class="fa-solid fa-cash-register mr-2"></i> Launch POS</button>
    </div>
</div>
