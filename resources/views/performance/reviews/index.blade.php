<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                    360 Appraisal Reviews & Scorecards
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Manage employee self-evaluations, managerial appraisals, and final performance ratings.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('performance.goals.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    &larr; KPIs & Goals
                </a>
                @can('manage performance')
                    <a href="{{ route('performance.cycles.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                        Appraisal Cycles &rarr;
                    </a>
                @endcan
                @if($activeCycle && Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager']))
                    <x-button @click="$dispatch('open-modal', 'initiate-review-modal')" variant="primary" size="sm" class="bg-amber-600 hover:bg-amber-700">
                        + Initiate Review Scorecard
                    </x-button>
                @endif
            </div>
        </div>
    </x-slot>

    <!-- Cycle Selector Banner -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 shadow-sm mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="h-12 w-12 rounded-2xl bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 flex items-center justify-center font-extrabold text-lg shrink-0">
                📊
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Current Active Review Period</span>
                <h3 class="text-lg font-extrabold text-gray-900 dark:text-white mt-0.5">{{ $activeCycle->title ?? 'No Active Cycle Selected' }}</h3>
                @if($activeCycle)
                    <p class="text-xs text-gray-500 font-mono mt-0.5">Period: {{ $activeCycle->start_date->format('M d, Y') }} &rarr; {{ $activeCycle->end_date->format('M d, Y') }}</p>
                @endif
            </div>
        </div>
        <div>
            <form method="GET" action="{{ route('performance.reviews.index') }}" class="flex items-center space-x-2">
                <select name="appraisal_cycle_id" onchange="this.form.submit()" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                    @foreach($cycles as $c)
                        <option value="{{ $c->id }}" {{ ($activeCycle?->id == $c->id) ? 'selected' : '' }}>{{ $c->title }} ({{ $c->status }})</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee Name & Dept</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Evaluating Manager</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Self Rating</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Manager Rating</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Final Score</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
            </x-slot>
            <x-slot name="body">
                @forelse($reviews as $rev)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('performance.reviews.show', $rev) }}" class="font-bold text-gray-900 dark:text-white hover:text-amber-600 text-sm block">
                                {{ $rev->employee->full_name }}
                            </a>
                            <span class="text-[11px] text-gray-400 font-mono">{{ $rev->employee->department->name ?? 'General' }} &bull; {{ $rev->employee->designation->name ?? 'Staff' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs font-semibold text-gray-700 dark:text-gray-300">
                            {{ $rev->reviewer->name ?? 'Pending Manager' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-amber-500 font-mono">
                            {{ $rev->self_rating ? str_repeat('★', $rev->self_rating) . " ({$rev->self_rating}/5)" : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-amber-500 font-mono">
                            {{ $rev->reviewer_rating ? str_repeat('★', $rev->reviewer_rating) . " ({$rev->reviewer_rating}/5)" : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($rev->final_score)
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-200 font-extrabold text-sm font-mono shadow-sm">
                                    {{ number_format($rev->final_score, 2) }} / 5.00
                                </span>
                            @else
                                <span class="text-xs text-gray-400 italic">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="match($rev->status) {
                                'Acknowledged', 'Completed' => 'success',
                                'Manager Review Pending'    => 'info',
                                'Self Review Pending'       => 'warning',
                                default                     => 'gray'
                            }" size="xs">
                                {{ $rev->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <a href="{{ route('performance.reviews.show', $rev) }}" class="inline-flex items-center px-3 py-1 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-lg transition-colors shadow-sm">
                                Open Scorecard &rarr;
                            </a>
                            @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                                <form method="POST" action="{{ route('performance.reviews.destroy', $rev) }}" class="inline-block" onsubmit="return confirm('Delete this review scorecard?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs ml-2">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">No appraisal scorecards initiated for this review cycle yet.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $reviews->links() }}</div>

    <!-- Initiate Review Modal -->
    @if($activeCycle)
        <x-modal name="initiate-review-modal" maxWidth="sm">
            <form method="POST" action="{{ route('performance.reviews.store') }}" class="p-6">
                @csrf
                <input type="hidden" name="appraisal_cycle_id" value="{{ $activeCycle->id }}">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Initiate Employee Appraisal Scorecard</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">This will open an evaluation scorecard for the employee in <strong>{{ $activeCycle->title }}</strong>, allowing them to submit their self-appraisal.</p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select Employee *</label>
                        <select name="employee_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="">-- Choose Employee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->department->name ?? 'General' }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-6">Open Scorecard</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
