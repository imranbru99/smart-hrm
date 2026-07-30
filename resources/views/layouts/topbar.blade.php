<header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700/60 sticky top-0 z-30 flex items-center justify-between px-4 lg:px-6 transition-colors duration-200">
    
    <!-- Left Section: Sidebar Toggle & Search -->
    <div class="flex items-center space-x-4">
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700/50 transition-colors focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
        </button>

        <!-- Global Search -->
        <div x-data="{ searchOpen: false, query: '', results: [] }" class="relative hidden sm:block w-72 lg:w-96">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-gray-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                </span>
                <input type="text"
                       x-model="query"
                       @focus="searchOpen = true"
                       @click.away="searchOpen = false"
                       @keydown.escape="searchOpen = false"
                       placeholder="Search employees, departments, leave..."
                       class="w-full pl-9 pr-4 py-1.5 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg focus:bg-white dark:focus:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-150 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500">
            </div>

            <!-- Search Dropdown Results -->
            <div x-show="searchOpen && query.length > 1"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute left-0 right-0 mt-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-2 max-h-80 overflow-y-auto z-50">
                <div class="px-4 py-2 text-xs text-gray-400 dark:text-gray-500">Press Enter to search all records...</div>
            </div>
        </div>
    </div>

    <!-- Right Section: Theme Toggle, Notifications, Profile -->
    <div class="flex items-center space-x-3">
        
        <!-- Dark / Light Mode Toggle -->
        <button @click="toggleTheme()" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700/50 transition-colors focus:outline-none" title="Toggle Dark/Light Mode">
            <!-- Sun Icon (shown in dark mode) -->
            <svg x-show="isDark" x-cloak class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
            <!-- Moon Icon (shown in light mode) -->
            <svg x-show="!isDark" x-cloak class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
        </button>

        <!-- Real-Time Notification Bell Dropdown -->
        <div x-data="{
                open: false,
                unreadCount: 3,
                notifications: [
                    { id: 1, title: 'Leave Approved', message: 'Your Annual Leave request was approved by HR Admin.', time: '10m ago', icon: 'check', color: 'emerald', read: false },
                    { id: 2, title: 'Payroll Processed', message: 'Salary for July 2026 has been generated.', time: '2h ago', icon: 'currency', color: 'indigo', read: false },
                    { id: 3, title: 'Document Expiry Alert', message: 'Employee ID contract renewal due in 15 days.', time: '1d ago', icon: 'alert', color: 'amber', read: false }
                ],
                markAllRead() {
                    this.notifications.forEach(n => n.read = true);
                    this.unreadCount = 0;
                }
            }" class="relative">
            <button @click="open = !open" class="relative p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700/50 transition-colors focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute top-1.5 right-1.5 h-4 w-4 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white dark:ring-gray-800"></span>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-2 z-50 overflow-hidden">
                <div class="px-4 py-2.5 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Notifications</h4>
                    <button @click="markAllRead()" x-show="unreadCount > 0" class="text-xs text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">Mark all read</button>
                </div>
                <div class="max-h-80 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700/60 custom-scrollbar">
                    <template x-for="note in notifications" :key="note.id">
                        <div class="p-3.5 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors flex items-start space-x-3" :class="{'bg-indigo-50/30 dark:bg-indigo-900/10': !note.read}">
                            <div class="h-8 w-8 rounded-full shrink-0 flex items-center justify-center text-white text-xs font-bold"
                                 :class="{
                                     'bg-emerald-500': note.color === 'emerald',
                                     'bg-indigo-500': note.color === 'indigo',
                                     'bg-amber-500': note.color === 'amber'
                                 }">
                                <svg x-show="note.icon === 'check'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <svg x-show="note.icon === 'currency'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <svg x-show="note.icon === 'alert'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white truncate" x-text="note.title"></p>
                                    <span class="text-[10px] text-gray-400 dark:text-gray-500" x-text="note.time"></span>
                                </div>
                                <p class="text-xs text-gray-600 dark:text-gray-300 mt-0.5 line-clamp-2" x-text="note.message"></p>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="p-2 border-t border-gray-100 dark:border-gray-700/60 text-center">
                    <a href="{{ route('announcements.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">View Notice Board & Alerts &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center space-x-2.5 p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors focus:outline-none">
                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-indigo-600 to-violet-500 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <span class="hidden md:inline-block text-sm font-medium text-gray-700 dark:text-gray-200 max-w-[120px] truncate">
                    {{ Auth::user()->name ?? 'User' }}
                </span>
                <svg class="h-4 w-4 text-gray-400 dark:text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>

            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-1.5 z-50">
                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700/60 mb-1">
                    <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email ?? 'user@company.com' }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <svg class="h-4 w-4 mr-2.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                    My Profile
                </a>
                <div class="border-t border-gray-100 dark:border-gray-700/60 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/20 text-left">
                        <svg class="h-4 w-4 mr-2.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
