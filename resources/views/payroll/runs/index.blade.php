<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    Monthly Payroll Runs & Batches
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Generate monthly employee payslips with automatic loss of pay (LOP) deductions from attendance logs.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('payroll.structures.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    &larr; Salary Structures
                </a>
                <x-button @click="$dispatch('open-modal', 'generate-run-modal')" variant="primary" size="sm">
                    + Generate Monthly Payroll Batch
                </x-button>
            </div>
        </div>
    </x-slot>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payroll Title & Period</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Payslips Count</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Basic</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Allowances</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Deductions & LOP</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Net Payable</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($runs as $run)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('payroll.runs.show', $run) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 text-sm block">
                                {{ $run->title }}
                            </a>
                            <span class="text-[11px] text-gray-400 font-mono">{{ Carbon\Carbon::create()->month((int)$run->month)->format('F') }} {{ $run->year }} &bull; By {{ $run->processor->name ?? 'System' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2.5 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-bold text-xs">
                                {{ $run->payslips_count }} Employees
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-semibold text-gray-700 dark:text-gray-300 text-sm">
                            ${{ number_format($run->total_basic, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-semibold text-emerald-600 dark:text-emerald-400 text-sm">
                            +${{ number_format($run->total_allowances, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-semibold text-rose-600 dark:text-rose-400 text-sm">
                            -${{ number_format($run->total_deductions, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-extrabold text-indigo-600 dark:text-indigo-400 text-base">
                            ${{ number_format($run->total_net, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="match($run->status) {
                                'Paid'      => 'success',
                                'Processed' => 'info',
                                'Draft'     => 'warning',
                                default     => 'gray'
                            }" size="xs">
                                {{ $run->status }}
                            </x-badge>
                            @if($run->paid_date)
                                <span class="block text-[10px] text-gray-400 mt-0.5">Paid: {{ $run->paid_date->format('M d, Y') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <a href="{{ route('payroll.runs.show', $run) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">View Batch</a>
                            @if($run->status !== 'Paid')
                                <form method="POST" action="{{ route('payroll.runs.destroy', $run) }}" class="inline-block" onsubmit="return confirm('Delete this draft payroll run and all generated payslips?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">No payroll runs generated yet. Click "+ Generate Monthly Payroll Batch" above to start.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $runs->links() }}</div>

    <!-- Generate Modal -->
    <x-modal name="generate-run-modal" maxWidth="sm">
        <form method="POST" action="{{ route('payroll.runs.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Generate Monthly Payroll Batch</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">This process checks attendance logs for the selected month and automatically computes loss of pay (LOP) deductions for unpaid absent days.</p>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Month *</label>
                        <select name="month" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ sprintf('%02d', $m) }}" {{ date('m') == sprintf('%02d', $m) ? 'selected' : '' }}>
                                    {{ Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Year *</label>
                        <select name="year" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                                <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <x-input label="Batch Title *" name="title" value="{{ old('title', Carbon\Carbon::now()->format('F Y') . ' Payroll') }}" required placeholder="e.g. July 2026 Payroll" />

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remarks / Notes</label>
                    <textarea name="notes" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Optional batch remarks..."></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">Generate Batch</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
