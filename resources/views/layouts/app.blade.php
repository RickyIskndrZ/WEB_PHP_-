<!DOCTYPE html>
@php
    $initialRoute = $initial_route ?? 'fo/dashboard';
    $role = 'Front Office';
    if (str_starts_with($initialRoute, 'owner')) $role = 'Owner';
    elseif (str_starts_with($initialRoute, 'hk')) $role = 'Housekeeping';
    elseif (str_starts_with($initialRoute, 'fnb')) $role = 'Food & Beverage';
@endphp
<html lang="en" x-data="{ darkMode: false, sidebarOpen: true, currentRole: '{{ $role }}' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOMS | Hotel Operations Management System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="glass-panel flex-shrink-0 w-64 m-4 mr-0 flex flex-col transition-all duration-300 relative z-20"
           :class="{'w-64': sidebarOpen, 'w-20': !sidebarOpen}">
        
        <!-- Logo -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-200/50 dark:border-slate-700/50">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg flex-shrink-0">
                    H
                </div>
                <span class="font-outfit font-bold text-xl tracking-wide whitespace-nowrap" x-show="sidebarOpen">HOMS</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto no-scrollbar py-6 px-3 space-y-1" id="main-nav">
            <!-- Front Office -->
            <template x-if="currentRole === 'Front Office'">
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider" x-show="sidebarOpen">Operations</div>
                    <a href="#" hx-get="/fo/dashboard" hx-target="#main-content" class="nav-item active">
                        <i class="fa-solid fa-gauge w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Dashboard</span>
                    </a>
                    <a href="#" hx-get="/fo/reservations" hx-target="#main-content" class="nav-item">
                        <i class="fa-solid fa-calendar-check w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Reservations</span>
                    </a>
                </div>
            </template>

            <!-- Housekeeping -->
            <template x-if="currentRole === 'Housekeeping'">
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider" x-show="sidebarOpen">Management</div>
                    <a href="#" hx-get="/hk/dashboard" hx-target="#main-content" class="nav-item active">
                        <i class="fa-solid fa-broom w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">HK Dashboard</span>
                    </a>
                    <a href="#" hx-get="/hk/tasks" hx-target="#main-content" class="nav-item">
                        <i class="fa-solid fa-clipboard-list w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Task Board</span>
                    </a>
                </div>
            </template>
            
            <!-- Owner -->
            <template x-if="currentRole === 'Owner'">
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider" x-show="sidebarOpen">Executive</div>
                    <a href="#" hx-get="/owner/dashboard" hx-target="#main-content" class="nav-item active">
                        <i class="fa-solid fa-chart-pie w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Overview</span>
                    </a>
                    <a href="#" hx-get="/owner/approvals" hx-target="#main-content" class="nav-item">
                        <i class="fa-solid fa-file-invoice-dollar w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Approvals</span>
                    </a>
                </div>
            </template>

            <!-- Food & Beverage -->
            <template x-if="currentRole === 'Food & Beverage'">
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider" x-show="sidebarOpen">Outlets</div>
                    <a href="#" hx-get="/fnb/dashboard" hx-target="#main-content" class="nav-item active">
                        <i class="fa-solid fa-utensils w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">Overview</span>
                    </a>
                    <a href="#" hx-get="/fnb/pos" hx-target="#main-content" class="nav-item">
                        <i class="fa-solid fa-cash-register w-6 text-center"></i>
                        <span class="ml-3" x-show="sidebarOpen">POS Terminal</span>
                    </a>
                </div>
            </template>
        </nav>

        <!-- Profile -->
        <div class="p-4 border-t border-slate-200/50 dark:border-slate-700/50">
            <div class="flex items-center" :class="{'justify-center': !sidebarOpen}">
                <img :src="`https://ui-avatars.com/api/?name=${currentRole}&background=6366f1&color=fff`" class="h-10 w-10 rounded-full border-2 border-white dark:border-slate-700 shadow-sm">
                <div class="ml-3 overflow-hidden" x-show="sidebarOpen">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200 whitespace-nowrap" x-text="currentRole + ' User'"></p>
                    <p class="text-xs text-slate-500 truncate" x-text="currentRole"></p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        <!-- Header -->
        <header class="h-20 px-8 flex items-center justify-between z-10">
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-slate-500 hover:bg-white/50 dark:hover:bg-slate-800/50 transition-colors focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                
                <!-- Role Switcher -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 bg-white/40 dark:bg-slate-800/40 backdrop-blur-sm border border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-700 transition-colors">
                        <i class="fa-solid fa-user-tie text-indigo-500"></i>
                        <span x-text="'Viewing as: ' + currentRole"></span>
                        <i class="fa-solid fa-chevron-down text-xs ml-2"></i>
                    </button>
                    
                    <div x-show="open" x-transition class="absolute top-full left-0 mt-2 w-48 glass-panel py-2 z-50">
                        <template x-for="role in ['Owner', 'Front Office', 'Housekeeping', 'Food & Beverage']">
                            <button @click="
                                        currentRole = role; 
                                        open = false;
                                        // Trigger HTMX reload of dashboard for new role
                                        let route = '/fo/dashboard';
                                        if(role === 'Owner') route = '/owner/dashboard';
                                        if(role === 'Housekeeping') route = '/hk/dashboard';
                                        if(role === 'Food & Beverage') route = '/fnb/dashboard';
                                        htmx.ajax('GET', route, '#main-content');
                                    " 
                                    class="w-full text-left px-4 py-2 text-sm hover:bg-indigo-50 dark:hover:bg-slate-700/50 transition-colors"
                                    :class="{'text-indigo-600 dark:text-indigo-400 font-medium': currentRole === role}">
                                <span x-text="role"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <button @click="darkMode = !darkMode" class="p-2 rounded-full w-10 h-10 flex items-center justify-center bg-white/40 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:shadow-md transition-all">
                    <i class="fa-solid" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon text-indigo-500'"></i>
                </button>
                <div class="relative" x-data="{ notifOpen: false }">
                    <button @click="notifOpen = !notifOpen" @click.away="notifOpen = false" class="relative p-2 rounded-full w-10 h-10 flex items-center justify-center bg-white/40 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:shadow-md transition-all">
                        <i class="fa-solid fa-bell"></i>
                        <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-slate-50 dark:border-slate-900"></span>
                    </button>
                    
                    <div x-show="notifOpen" x-transition class="absolute top-full right-0 mt-2 w-80 glass-panel z-50 overflow-hidden shadow-2xl">
                        <div class="px-4 py-3 border-b border-slate-200/50 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/50 flex justify-between items-center">
                            <span class="font-bold text-slate-800 dark:text-slate-100">Notifications</span>
                            <span class="text-xs text-indigo-600 dark:text-indigo-400 font-medium cursor-pointer hover:underline">Mark all read</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto no-scrollbar p-2 space-y-1">
                            <div class="px-3 py-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition-colors border-l-2 border-indigo-500">
                                <div class="text-sm font-semibold text-slate-800 dark:text-slate-200">System Online</div>
                                <div class="text-xs text-slate-500 mt-1">HOMS has successfully initialized all modules.</div>
                                <div class="text-xs text-slate-400 mt-1"><i class="fa-regular fa-clock"></i> Just now</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-y-auto px-8 pb-8 pt-2 no-scrollbar" id="main-content" hx-get="/{{ ltrim($initialRoute, '/') }}" hx-trigger="load">
            <div class="h-full flex items-center justify-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
            </div>
        </main>
    </div>

    <!-- Active Navigation JS Helper for HTMX -->
    <script>
        document.body.addEventListener('htmx:configRequest', (event) => {
            event.detail.headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        });

        document.body.addEventListener('htmx:afterOnLoad', function(evt) {
            const path = evt.detail.pathInfo.requestPath;
            document.querySelectorAll('.nav-item').forEach(el => {
                if(el.getAttribute('hx-get') === path) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
