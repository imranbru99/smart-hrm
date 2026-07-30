<aside :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-20 lg:hover:w-64'"
       class="fixed inset-y-0 left-0 z-40 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700/60 transition-all duration-300 ease-in-out flex flex-col group overflow-x-hidden">
    
    <!-- Brand Header -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-100 dark:border-gray-700/60 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 overflow-hidden">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold text-lg shadow-md shrink-0">
                A
            </div>
            <span class="text-lg font-bold bg-gradient-to-r from-indigo-600 to-violet-500 bg-clip-text text-transparent truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                Antigravity HRM
            </span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto custom-scrollbar">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 font-semibold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
            <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Dashboard</span>
        </a>

        <!-- Employee Management -->
        @canany(['view employees', 'manage organization'])
        <div x-data="{ open: {{ request()->routeIs('employees.*', 'departments.*', 'designations.*', 'branches.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Employees</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                @can('view employees')
                <a href="{{ route('employees.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('employees.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Directory</a>
                @endcan
                @can('manage organization')
                <a href="{{ route('departments.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('departments.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Departments</a>
                <a href="{{ route('designations.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('designations.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Designations</a>
                <a href="{{ route('branches.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('branches.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Branches</a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Attendance -->
        @canany(['view attendance', 'manage attendance'])
        <div x-data="{ open: {{ request()->routeIs('attendance.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Attendance</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <a href="{{ route('attendance.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('attendance.index') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Daily Log</a>
                <a href="{{ route('attendance.calendar') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('attendance.calendar') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Calendar View</a>
                <a href="{{ route('attendance.regularizations') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('attendance.regularizations') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Regularizations</a>
                @can('manage attendance')
                <a href="{{ route('attendance.import') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('attendance.import') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Bulk Import</a>
                <a href="{{ route('attendance.report') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('attendance.report') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Monthly Report</a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Leave Management -->
        @canany(['view leaves', 'manage leaves'])
        <div x-data="{ open: {{ request()->routeIs('leaves.*', 'leave-types.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Leaves</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <a href="{{ route('leaves.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('leaves.index') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Applications</a>
                <a href="{{ route('leaves.calendar') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('leaves.calendar') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Team Calendar</a>
                @can('manage leaves')
                <a href="{{ route('leave-types.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('leave-types.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Leave Types & Quotas</a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Payroll Management -->
        @canany(['view payroll', 'manage payroll'])
        <div x-data="{ open: {{ request()->routeIs('payroll.*', 'salary-structures.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v97.5c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Payroll</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <a href="{{ route('payroll.my-payslips') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('payroll.my-payslips') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">My Payslips</a>
                @can('manage payroll')
                <a href="{{ route('payroll.runs') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('payroll.runs') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Payroll Runs</a>
                <a href="{{ route('salary-structures.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('salary-structures.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Salary Structures</a>
                <a href="{{ route('payroll.bank-transfer') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('payroll.bank-transfer') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Bank Sheet Export</a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Recruitment / ATS -->
        @canany(['view recruitment', 'manage recruitment'])
        <div x-data="{ open: {{ request()->routeIs('recruitment.*', 'jobs.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Recruitment (ATS)</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <a href="{{ route('jobs.index') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('jobs.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Job Postings</a>
                <a href="{{ route('recruitment.pipeline') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('recruitment.pipeline') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Candidate Pipeline</a>
                <a href="{{ route('recruitment.interviews') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('recruitment.interviews') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Interviews</a>
            </div>
        </div>
        @endcanany

        <!-- Performance -->
        @canany(['view performance', 'manage performance'])
        <div x-data="{ open: {{ request()->routeIs('performance.*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="flex items-center">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C19.496 3 20 3.504 20 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                    <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Performance</span>
                </div>
                <svg class="h-4 w-4 shrink-0 transition-transform duration-200 lg:opacity-0 lg:group-hover:opacity-100" :class="{'rotate-180': open, 'opacity-100': sidebarOpen}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
            </button>
            <div x-show="open" x-collapse class="pl-9 pr-2 space-y-1 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <a href="{{ route('performance.goals') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('performance.goals') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">KPIs & Goals</a>
                <a href="{{ route('performance.reviews') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('performance.reviews') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Appraisals</a>
                @can('manage performance')
                <a href="{{ route('performance.cycles') }}" class="block py-1.5 text-xs font-medium rounded-lg text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 {{ request()->routeIs('performance.cycles') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Appraisal Cycles</a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Notice Board & Documents -->
        @canany(['view announcements', 'view documents'])
        <a href="{{ route('announcements.index') }}"
           class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ request()->routeIs('announcements.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 font-semibold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" /></svg>
            <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Notice Board</span>
        </a>

        <a href="{{ route('documents.index') }}"
           class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ request()->routeIs('documents.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 font-semibold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
            <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Company Documents</span>
        </a>
        @endcanany

        <!-- Assets Management -->
        @canany(['view assets', 'manage assets'])
        <a href="{{ route('assets.index') }}"
           class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ request()->routeIs('assets.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 font-semibold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" /></svg>
            <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Asset Management</span>
        </a>
        @endcanany

        <!-- Role & Access Control -->
        @can('manage roles')
        <div class="pt-4 mt-4 border-t border-gray-100 dark:border-gray-700/60">
            <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Administration</span>
            <a href="{{ route('roles.index') }}"
               class="mt-2 flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 {{ request()->routeIs('roles.*', 'permissions.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 font-semibold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                <span class="ml-3 truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">Roles & Permissions</span>
            </a>
        </div>
        @endcan
    </nav>

    <!-- Sidebar Footer (User Info / Logout) -->
    <div class="p-3 border-t border-gray-100 dark:border-gray-700/60 shrink-0">
        <div class="flex items-center space-x-3 overflow-hidden">
            <div class="h-9 w-9 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 flex items-center justify-center font-bold text-sm shrink-0">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
            <div class="flex-1 min-w-0 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->roles->first()->name ?? 'Employee' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300" :class="{'opacity-100': sidebarOpen}">
                @csrf
                <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-rose-600 dark:text-gray-400 dark:hover:text-rose-400 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors" title="Log Out">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
