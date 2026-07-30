<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Employee Payslips Archive
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">View and download monthly payslip statements and salary breakups.</p>
            </div>
            @can('manage payroll')
                <div class="flex items-center space-x-2">
                    <a href="{{ route('payroll.runs.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                        Manage Payroll Runs &rarr;
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <!-- Filter Bar -->
    <x-card class="mb-6 bg-gray-50 dark:bg-gray-800/50 border-0 shadow-none">
        <form method="GET" action="{{ route('payroll.payslips.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Month</label>
                <select name="month" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-1.5 text-gray-900 dark:text-white">
                    <option value="">All Months</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ sprintf('%02d', $m) }}" {{ request('month') == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Year</label>
                <select name="year" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-1.5 text-gray-900 dark:text-white">
                    <option value="">All Years</option>
                    @for($y = date('Y') - 2; $y <= date('Y'); $y++)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <x-button type="submit" variant="primary" size="sm" class="bg-indigo-600 hover:bg-indigo-700">Filter Payslips</x-button>
                @if(request()->hasAny(['month', 'year']))
                    <a href="{{ route('payroll.payslips.index') }}" class="ml-2 text-xs text-gray-500 hover:underline">Reset</a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payslip No</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Period</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Gross Pay (Basic+Alw)</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Deductions (Inc. LOP)</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Net Payable</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($payslips as $ps)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-xs text-indigo-600 dark:text-indigo-400">
                            <a href="{{ route('payroll.payslips.show', $ps) }}" class="hover:underline">{{ $ps->payslip_number }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 rounded-xl bg-indigo-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ substr($ps->employee->first_name, 0, 1) }}{{ substr($ps->employee->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <a href="{{ route('employees.show', $ps->employee) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 text-sm block">
                                        {{ $ps->employee->full_name }}
                                    </a>
                                    <span class="text-[11px] text-gray-400 font-mono">{{ $ps->employee->employee_code }} &bull; {{ $ps->employee->department->name ?? '' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-700 dark:text-gray-300 text-sm">
                            {{ Carbon\Carbon::create()->month((int)$ps->month)->format('F') }} {{ $ps->year }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono text-sm text-emerald-600 dark:text-emerald-400 font-semibold">
                            ${{ number_format($ps->basic_salary + $ps->total_allowances, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono text-sm text-rose-600 dark:text-rose-400 font-semibold">
                            -${{ number_format($ps->total_deductions + $ps->loss_of_pay_deduction, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-extrabold text-indigo-600 dark:text-indigo-400 text-base">
                            ${{ number_format($ps->net_payable, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="$ps->payment_status === 'Paid' ? 'success' : 'warning'" size="xs">
                                {{ $ps->payment_status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold space-x-3">
                            <a href="{{ route('payroll.payslips.show', $ps) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">View Statement</a>
                            <a href="{{ route('payroll.payslips.downloadPdf', $ps) }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-900 dark:text-emerald-400 font-bold">
                                <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">No payslips found matching your filters.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $payslips->links() }}</div>
</x-app-layout>
