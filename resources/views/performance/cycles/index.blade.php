<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Appraisal Review Cycles
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Configure quarterly, mid-year, or annual performance evaluation periods.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('performance.goals.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    KPIs & Goals &rarr;
                </a>
                <a href="{{ route('performance.reviews.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    Appraisal Scorecards &rarr;
                </a>
                <x-button @click="$dispatch('open-modal', 'create-cycle-modal')" variant="primary" size="sm" class="bg-amber-600 hover:bg-amber-700">
                    + Open Appraisal Cycle
                </x-button>
            </div>
        </div>
    </x-slot>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cycle Title</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Evaluation Period</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Linked KPIs</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Scorecards Opened</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($cycles as $cycle)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $cycle->title }}</span>
                            @if($cycle->description)
                                <span class="text-[11px] text-gray-400 block truncate max-w-xs">{{ $cycle->description }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-600 dark:text-gray-400">
                            {{ $cycle->start_date->format('M d, Y') }} &rarr; {{ $cycle->end_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-bold font-mono text-sm text-gray-800 dark:text-gray-200">
                            {{ $cycle->goals_count }} Goals
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <a href="{{ route('performance.reviews.index', ['appraisal_cycle_id' => $cycle->id]) }}" class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 font-extrabold text-xs hover:bg-amber-100 transition-colors">
                                {{ $cycle->reviews_count }} Reviews &rarr;
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="match($cycle->status) {
                                'Active' => 'success',
                                'Closed' => 'danger',
                                'Draft'  => 'warning',
                                default  => 'gray'
                            }" size="xs">
                                {{ $cycle->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <button @click="$dispatch('open-modal', 'edit-cycle-modal-{{ $cycle->id }}')" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">Edit</button>
                            @if($cycle->reviews_count == 0 && $cycle->goals_count == 0)
                                <form method="POST" action="{{ route('performance.cycles.destroy', $cycle) }}" class="inline-block" onsubmit="return confirm('Delete this review cycle?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <x-modal name="edit-cycle-modal-{{ $cycle->id }}" maxWidth="md">
                        <form method="POST" action="{{ route('performance.cycles.update', $cycle) }}" class="p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Appraisal Cycle</h3>

                            <div class="space-y-4">
                                <x-input label="Cycle Title *" name="title" value="{{ old('title', $cycle->title) }}" required />

                                <div class="grid grid-cols-2 gap-4">
                                    <x-input label="Start Date *" type="date" name="start_date" value="{{ old('start_date', $cycle->start_date->format('Y-m-d')) }}" required />
                                    <x-input label="End Date *" type="date" name="end_date" value="{{ old('end_date', $cycle->end_date->format('Y-m-d')) }}" required />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                    <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                        <option value="Active" {{ $cycle->status === 'Active' ? 'selected' : '' }}>Active (Employees & Managers can evaluate)</option>
                                        <option value="Closed" {{ $cycle->status === 'Closed' ? 'selected' : '' }}>Closed (Archived & Read-Only)</option>
                                        <option value="Draft" {{ $cycle->status === 'Draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description / Guidelines</label>
                                    <textarea name="description" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">{{ old('description', $cycle->description) }}</textarea>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700">Save Changes</x-button>
                            </div>
                        </form>
                    </x-modal>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No appraisal review cycles created yet. Click "+ Open Appraisal Cycle" to start one.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $cycles->links() }}</div>

    <!-- Create Cycle Modal -->
    <x-modal name="create-cycle-modal" maxWidth="md">
        <form method="POST" action="{{ route('performance.cycles.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Open New Appraisal Cycle</h3>

            <div class="space-y-4">
                <x-input label="Cycle Title *" name="title" value="{{ old('title', 'Q3 ' . date('Y') . ' Performance Review') }}" required placeholder="e.g. Annual Appraisal 2026, Q3 Objectives" />

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Start Date *" type="date" name="start_date" value="{{ old('start_date', date('Y-m-01')) }}" required />
                    <x-input label="End Date *" type="date" name="end_date" value="{{ old('end_date', date('Y-m-t', strtotime('+2 months'))) }}" required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                    <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                        <option value="Active">Active</option>
                        <option value="Draft">Draft</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description / Guidelines</label>
                    <textarea name="description" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white" placeholder="Outline focus areas, KPI weightage, and submission deadlines...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-6">Create Review Period</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
