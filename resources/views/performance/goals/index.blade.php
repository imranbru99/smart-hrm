<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    Employee KPIs & Objectives (OKRs)
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Track key performance indicators, project targets, and personal growth milestones.</p>
            </div>
            <div class="flex items-center space-x-2">
                @can('manage performance')
                    <a href="{{ route('performance.cycles.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                        &larr; Appraisal Cycles
                    </a>
                @endcan
                <a href="{{ route('performance.reviews.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    Appraisal Reviews &rarr;
                </a>
                <x-button @click="$dispatch('open-modal', 'create-goal-modal')" variant="primary" size="sm" class="bg-amber-600 hover:bg-amber-700">
                    + Assign Goal / KPI
                </x-button>
            </div>
        </div>
    </x-slot>

    <!-- Progress Overview Banner -->
    <div class="bg-gradient-to-r from-amber-600 to-orange-600 rounded-2xl p-6 text-white shadow-lg mb-6 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-200">Overall Goal Attainment</span>
            <h3 class="text-2xl font-extrabold mt-0.5">{{ $progressPct }}% Objectives Completed</h3>
            <p class="text-xs text-amber-100 mt-1 font-light">Based on goals currently scoped to your permission level ({{ $goals->total() }} Total Assigned).</p>
        </div>
        <div class="w-full sm:w-64 bg-white/20 rounded-full h-4 p-0.5 overflow-hidden shadow-inner">
            <div class="bg-white h-full rounded-full transition-all duration-500 shadow-sm" style="width: {{ $progressPct }}%"></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('performance.goals.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="appraisal_cycle_id" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-2.5 py-1 text-gray-900 dark:text-white">
                <option value="">All Review Cycles</option>
                @foreach($cycles as $c)
                    <option value="{{ $c->id }}" {{ request('appraisal_cycle_id') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                @endforeach
            </select>
            @if(Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager']))
                <select name="employee_id" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-2.5 py-1 text-gray-900 dark:text-white">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                    @endforeach
                </select>
            @endif
            <select name="category" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-2.5 py-1 text-gray-900 dark:text-white">
                <option value="">All Categories</option>
                @foreach(['KPI', 'OKRs', 'Personal Development', 'Project Target'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @if(request()->hasAny(['appraisal_cycle_id', 'employee_id', 'category']))
                <a href="{{ route('performance.goals.index') }}" class="text-xs text-gray-400 hover:underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Goals Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Goal / Objective Title</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned Employee</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category & Cycle</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Weightage</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Target vs Actual</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($goals as $goal)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $goal->title }}</span>
                            @if($goal->description)
                                <span class="text-[11px] text-gray-400 block truncate max-w-xs" title="{{ $goal->description }}">{{ $goal->description }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-800 dark:text-gray-200 text-sm block">{{ $goal->employee->full_name }}</span>
                            <span class="text-[11px] text-gray-400 font-mono">{{ $goal->employee->department->name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs font-medium">
                            <span class="inline-block px-2 py-0.5 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded font-bold">{{ $goal->category }}</span>
                            <span class="block text-[11px] text-gray-400 mt-1">{{ $goal->appraisalCycle->title ?? 'General' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-mono font-bold text-sm text-amber-600 dark:text-amber-400">
                            {{ $goal->weightage }}%
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-xs">
                            <div class="font-mono">
                                <span class="text-gray-400">Target:</span> <strong>{{ $goal->target_value ?? '100%' }}</strong><br>
                                <span class="text-gray-400">Actual:</span> <strong class="text-indigo-600 dark:text-indigo-400">{{ $goal->current_value ?? '0%' }}</strong>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="match($goal->status) {
                                'Completed', 'Exceeded' => 'success',
                                'In Progress'           => 'info',
                                'Missed'                => 'danger',
                                default                 => 'gray'
                            }" size="xs">
                                {{ $goal->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <button @click="$dispatch('open-modal', 'edit-goal-modal-{{ $goal->id }}')" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">Update Progress</button>
                            @can('manage performance')
                                <form method="POST" action="{{ route('performance.goals.destroy', $goal) }}" class="inline-block" onsubmit="return confirm('Delete this goal/KPI?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <x-modal name="edit-goal-modal-{{ $goal->id }}" maxWidth="md">
                        <form method="POST" action="{{ route('performance.goals.update', $goal) }}" class="p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Update KPI / Objective Progress</h3>

                            <div class="space-y-4">
                                <x-input label="Goal Title *" name="title" value="{{ old('title', $goal->title) }}" required />

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category *</label>
                                        <select name="category" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            @foreach(['KPI', 'OKRs', 'Personal Development', 'Project Target'] as $cat)
                                                <option value="{{ $cat }}" {{ $goal->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input label="Weightage (%) *" type="number" name="weightage" value="{{ old('weightage', $goal->weightage) }}" required min="1" max="100" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <x-input label="Target Value" name="target_value" value="{{ old('target_value', $goal->target_value) }}" placeholder="e.g. 100% or $50k" />
                                    <x-input label="Current Actual Value *" name="current_value" value="{{ old('current_value', $goal->current_value) }}" required placeholder="e.g. 85% or $42k" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                        <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            @foreach(['Not Started', 'In Progress', 'Completed', 'Exceeded', 'Missed'] as $st)
                                                <option value="{{ $st }}" {{ $goal->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input label="Due Date" type="date" name="due_date" value="{{ old('due_date', $goal->due_date?->format('Y-m-d')) }}" />
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700">Save Progress</x-button>
                            </div>
                        </form>
                    </x-modal>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">No KPIs or goals assigned yet. Click "+ Assign Goal / KPI" to add objectives.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $goals->links() }}</div>

    <!-- Create Goal Modal -->
    <x-modal name="create-goal-modal" maxWidth="md">
        <form method="POST" action="{{ route('performance.goals.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Assign New Objective (KPI / OKR)</h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assign to Employee *</label>
                        <select name="employee_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->department->name ?? 'General' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Appraisal Cycle</label>
                        <select name="appraisal_cycle_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="">-- Ongoing / General --</option>
                            @foreach($cycles as $c)
                                <option value="{{ $c->id }}">{{ $c->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <x-input label="Objective / KPI Title *" name="title" value="{{ old('title') }}" required placeholder="e.g. Achieve 98% Customer Satisfaction, Ship Mobile Release" />

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category *</label>
                        <select name="category" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="KPI">KPI (Key Performance Indicator)</option>
                            <option value="OKRs">OKRs (Objectives & Key Results)</option>
                            <option value="Personal Development">Personal Development</option>
                            <option value="Project Target">Project Target</option>
                        </select>
                    </div>
                    <x-input label="Weightage in Review (%) *" type="number" name="weightage" value="{{ old('weightage', '20') }}" required min="1" max="100" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Target Value" name="target_value" value="{{ old('target_value', '100% completion') }}" placeholder="e.g. $100,000 or 100%" />
                    <x-input label="Due Date" type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+3 months'))) }}" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description / Metrics How-to-Measure</label>
                    <textarea name="description" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white" placeholder="Outline specific criteria and evaluation benchmarks...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-6">Assign Objective</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
