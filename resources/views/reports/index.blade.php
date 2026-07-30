<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-purple-600 text-white shadow-md">📈</span>
                    Enterprise HR Analytics & Reports Center
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Generate organization-wide attendance summaries, salary expense breakdowns, and leave utilization audits.</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all print:hidden">
                    🖨 Print Report / Export PDF
                </button>
            </div>
        </div>
    </x-slot>

    <!-- TAB BAR -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 mb-6 space-x-8 print:hidden">
        <a href="{{ route('reports.index', ['tab' => 'attendance', 'month' => $month, 'year' => $year, 'department_id' => $departmentId]) }}"
           class="pb-3 text-sm font-extrabold transition-colors border-b-2 flex items-center gap-2 {{ $tab === 'attendance' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
            <span>⏰ Monthly Attendance Summary</span>
        </a>
        <a href="{{ route('reports.index', ['tab' => 'payroll', 'month' => $month, 'year' => $year, 'department_id' => $departmentId]) }}"
           class="pb-3 text-sm font-extrabold transition-colors border-b-2 flex items-center gap-2 {{ $tab === 'payroll' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
            <span>💵 Payroll & Expense Breakdown</span>
        </a>
        <a href="{{ route('reports.index', ['tab' => 'leaves', 'year' => $year, 'department_id' => $departmentId]) }}"
           class="pb-3 text-sm font-extrabold transition-colors border-b-2 flex items-center gap-2 {{ $tab === 'leaves' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-300' }}">
            <span>🏖 Leave Balances & Utilization</span>
        </a>
    </div>

    <!-- FILTER FORM -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 shadow-sm mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-4">
            <input type="hidden" name="tab" value="{{ $tab }}">
            
            @if($tab !== 'leaves')
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Month</label>
                    <select name="month" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 10)) }}</option>
                        @endfor
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Year</label>
                <select name="year" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                    @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Department Scope</label>
                <select name="department_id" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white w-48">
                    <option value="">-- All Departments --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-button type="submit" variant="primary" class="bg-purple-600 hover:bg-purple-700 font-bold px-6 py-2">
                    ⚡ Filter Analytics
                </x-button>
            </div>
        </form>
    </div>

    <!-- REPORT TABLE -->
    <x-card class="p-0 overflow-hidden">
        @if($tab === 'attendance')
            <div class="p-6 bg-purple-50 dark:bg-purple-950/20 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">⏰ Attendance & Work Hours Summary Report</h3>
                    <p class="text-xs text-gray-500 font-mono">Period: {{ date('F', mktime(0,0,0,$month,10)) }} {{ $year }} &bull; Total Staff Processed: {{ count($data) }}</p>
                </div>
            </div>
            <x-table>
                <x-slot name="head">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Employee Name & ID</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Department</th>
                    <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Present Days</th>
                    <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Late Arrivals</th>
                    <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Half Days</th>
                    <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Absent Days</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Total Hours Logged</th>
                </x-slot>
                <x-slot name="body">
                    @forelse($data as $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white text-sm">
                                {{ $row->employee->full_name }} <span class="text-xs text-gray-400 font-mono">({{ $row->employee->employee_id }})</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-mono">{{ $row->employee->department->name ?? 'General' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-emerald-600 font-mono">{{ $row->presents }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-amber-500 font-mono">{{ $row->lates }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-indigo-500 font-mono">{{ $row->halfDays }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-rose-500 font-mono">{{ $row->absents }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-extrabold font-mono text-purple-600 dark:text-purple-400 text-sm">{{ $row->totalHours }} hrs</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No attendance records found for this period.</td></tr>
                    @endforelse
                </x-slot>
            </x-table>

        @elseif($tab === 'payroll')
            <div class="p-6 bg-emerald-50 dark:bg-emerald-950/20 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">💵 Payroll Breakdown & Expense Report</h3>
                    <p class="text-xs text-gray-500 font-mono">Period: {{ date('F', mktime(0,0,0,$month,10)) }} {{ $year }} &bull; Total Payslips: {{ count($data) }}</p>
                </div>
                <div class="font-mono font-extrabold text-sm text-emerald-700 dark:text-emerald-300">
                    Total Net Payout: ${{ number_format($data->sum('net_salary'), 2) }}
                </div>
            </div>
            <x-table>
                <x-slot name="head">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Employee & Dept</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Basic Pay</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Allowances</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Gross Pay</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Deductions</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Net Salary</th>
                    <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                </x-slot>
                <x-slot name="body">
                    @forelse($data as $pay)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 font-mono text-xs">
                            <td class="px-6 py-4 whitespace-nowrap font-sans">
                                <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $pay->employee->full_name }}</span>
                                <span class="text-[11px] text-gray-400 font-mono">{{ $pay->employee->department->name ?? 'General' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-700 dark:text-gray-300">${{ number_format($pay->basic_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-emerald-600">+${{ number_format($pay->total_allowances, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-gray-900 dark:text-white">${{ number_format($pay->gross_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-rose-500">-${{ number_format($pay->total_deductions, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-extrabold text-indigo-600 dark:text-indigo-400 text-sm">${{ number_format($pay->net_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-sans">
                                <x-badge :variant="$pay->status === 'Paid' ? 'success' : 'warning'" size="xs">{{ $pay->status }}</x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500 font-sans">No payslips generated for this period. Run batch payroll to view salaries.</td></tr>
                    @endforelse
                </x-slot>
            </x-table>

        @elseif($tab === 'leaves')
            <div class="p-6 bg-indigo-50 dark:bg-indigo-950/20 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🏖 Annual Leave Balances & Utilization Audit</h3>
                    <p class="text-xs text-gray-500 font-mono">Year: {{ $year }} &bull; Active Workforce: {{ count($data) }}</p>
                </div>
            </div>
            <x-table>
                <x-slot name="head">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Employee Name & Dept</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Leave Balances (Remaining / Total)</th>
                </x-slot>
                <x-slot name="body">
                    @forelse($data as $emp)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $emp->full_name }}</span>
                                <span class="text-[11px] text-gray-400 font-mono">{{ $emp->department->name ?? 'General' }} &bull; {{ $emp->designation->name ?? 'Staff' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @forelse($emp->leaveBalances as $bal)
                                        <span class="inline-flex items-center px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg text-xs font-mono border border-gray-200 dark:border-gray-700">
                                            <strong class="text-gray-700 dark:text-gray-300 mr-1.5">{{ $bal->leaveType->name }}:</strong>
                                            <span class="font-extrabold text-indigo-600 dark:text-indigo-400">{{ $bal->remaining }}</span>
                                            <span class="text-gray-400 ml-0.5">/ {{ $bal->total_allocated }}d</span>
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">No leave quota assigned.</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-6 py-8 text-center text-gray-500">No active employees found.</td></tr>
                    @endforelse
                </x-slot>
            </x-table>
        @endif
    </x-card>
</x-app-layout>
