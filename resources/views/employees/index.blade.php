<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                Employee Directory
            </h2>
            <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total: {{ $employees->total() }} records</span>
        </div>
    </x-slot>

    <x-slot name="headerActions">
        @can('manage employees')
            <div class="flex items-center space-x-2.5">
                <button @click="$dispatch('open-modal', 'import-employees-modal')" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    Import Excel
                </button>

                <a href="{{ route('employees.export', request()->query()) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                    Export Excel
                </a>

                <a href="{{ route('employees.create') }}">
                    <x-button variant="primary" size="sm">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Add Employee Profile
                    </x-button>
                </a>
            </div>
        @endcan
    </x-slot>

    <!-- Filters Bar -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('employees.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 items-end">
            <!-- Search Input -->
            <div class="sm:col-span-2 lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Search Directory</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, Code, Email or Phone..."
                           class="w-full pl-9 pr-4 py-1.5 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Department Filter -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Department</label>
                <select name="department_id" class="w-full py-1.5 px-3 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Branch Filter -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Branch Location</label>
                <select name="branch_id" class="w-full py-1.5 px-3 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit & Reset -->
            <div class="flex items-center space-x-2">
                <x-button type="submit" variant="primary" size="sm" class="w-full justify-center py-2">Filter</x-button>
                @if(request()->hasAny(['search', 'department_id', 'branch_id', 'status']))
                    <a href="{{ route('employees.index') }}" class="px-2.5 py-2 text-xs font-semibold text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-gray-100 dark:bg-gray-800 rounded-lg transition-colors" title="Clear Filters">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Employee Directory Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse($employees as $employee)
            <x-card class="relative flex flex-col justify-between hover:shadow-md transition-shadow duration-200">
                <!-- Top Actions & Status Badge -->
                <div class="flex items-start justify-between mb-3">
                    <span class="text-xs font-mono font-bold text-gray-400 dark:text-gray-500">{{ $employee->employee_code }}</span>
                    <x-badge :variant="match($employee->employment_status) {
                        'Confirmed' => 'success',
                        'Probation' => 'info',
                        'Resigned'  => 'warning',
                        'Terminated'=> 'danger',
                        default     => 'gray'
                    }" size="xs">
                        {{ $employee->employment_status }}
                    </x-badge>
                </div>

                <!-- Profile Info -->
                <div class="flex items-center space-x-3.5 mb-4">
                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-600 text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">
                        {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('employees.show', $employee) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 truncate block transition-colors text-base">
                            {{ $employee->full_name }}
                        </a>
                        <p class="text-xs font-medium text-indigo-600 dark:text-indigo-400 truncate">{{ $employee->designation->name ?? 'No Designation' }}</p>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate mt-0.5">{{ $employee->department->name ?? 'No Department' }}</p>
                    </div>
                </div>

                <!-- Details & Footer -->
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700/60 text-xs space-y-1.5 text-gray-600 dark:text-gray-300">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Branch:</span>
                        <span class="font-medium truncate max-w-[140px]">{{ $employee->branch->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Manager:</span>
                        <span class="font-medium truncate max-w-[140px]">{{ $employee->manager->full_name ?? 'Self / None' }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-2.5 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <a href="{{ route('employees.show', $employee) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 flex items-center gap-1">
                        View Profile &rarr;
                    </a>
                    @can('manage employees')
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('employees.edit', $employee) }}" class="text-xs text-gray-400 hover:text-indigo-600 transition-colors" title="Edit">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </a>
                        </div>
                    @endcan
                </div>
            </x-card>
        @empty
            <div class="col-span-full">
                <x-card class="py-12 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <p class="text-base font-semibold text-gray-700 dark:text-gray-300">No employees found matching your filters.</p>
                    <p class="text-xs text-gray-400 mt-1">Try resetting your search query or department filters above.</p>
                </x-card>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $employees->links() }}
    </div>

    <!-- Excel Import Modal -->
    <x-modal name="import-employees-modal" maxWidth="md">
        <form method="POST" action="{{ route('employees.import') }}" enctype="multipart/form-data" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Import Employees from Excel</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">
                Upload an Excel (.xlsx, .xls) or CSV file with headers: <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">first_name</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">last_name</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">department</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">designation</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">branch</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">work_phone</code>, <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">personal_email</code>.
            </p>

            <div class="mb-4">
                <input type="file" name="file" required accept=".xlsx,.xls,.csv" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-200">
            </div>

            <div class="flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary">Start Import</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
