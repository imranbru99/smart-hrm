<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('attendance.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    Monthly Attendance Matrix Report
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $startDate->format('F Y') }} Attendance Overview for All Active Employees</p>
            </div>

            <form method="GET" action="{{ route('attendance.report') }}" class="flex items-center space-x-2">
                <select name="month" class="py-1 px-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-200">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>

                <select name="year" class="py-1 px-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-200">
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <x-button type="submit" variant="primary" size="sm">View Matrix</x-button>
            </form>
        </div>
    </x-slot>

    <!-- Legend -->
    <div class="mb-4 flex flex-wrap items-center gap-3 text-xs bg-white dark:bg-gray-800 p-3 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <span class="font-bold text-gray-500 uppercase">Legend:</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> P = Present</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> L = Late</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span> A = Absent</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> HD = Half Day</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-purple-500"></span> LV = Leave</span>
        <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span> H = Holiday / Off</span>
    </div>

    <!-- Matrix Table -->
    <x-card class="p-0 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-center text-xs">
            <thead class="bg-gray-50 dark:bg-gray-900 font-semibold text-gray-500 uppercase tracking-wider sticky top-0 z-10">
                <tr>
                    <th class="px-4 py-3 text-left sticky left-0 bg-gray-50 dark:bg-gray-900 z-20 min-w-[200px]">Employee</th>
                    @for($d = 1; $d <= $daysInMonth; $d++)
                        @php
                            $currentDay = Carbon\Carbon::createFromDate($year, $month, $d);
                            $isWeekend = $currentDay->isWeekend();
                        @endphp
                        <th class="px-1.5 py-3 min-w-[32px] {{ $isWeekend ? 'bg-rose-50 dark:bg-rose-950/30 text-rose-600' : '' }}" title="{{ $currentDay->format('l, M d') }}">
                            <div>{{ $d }}</div>
                            <div class="text-[9px] font-normal lowercase">{{ $currentDay->format('D') }}</div>
                        </th>
                    @endfor
                    <th class="px-3 py-3 font-extrabold text-emerald-600 bg-gray-100 dark:bg-gray-800">P</th>
                    <th class="px-3 py-3 font-extrabold text-amber-600 bg-gray-100 dark:bg-gray-800">L</th>
                    <th class="px-3 py-3 font-extrabold text-rose-600 bg-gray-100 dark:bg-gray-800">A</th>
                    <th class="px-3 py-3 font-extrabold text-purple-600 bg-gray-100 dark:bg-gray-800">LV</th>
                    <th class="px-3 py-3 font-extrabold text-indigo-600 bg-gray-100 dark:bg-gray-800">Hrs</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 font-medium text-gray-900 dark:text-white">
                @forelse($employees as $emp)
                    @php
                        $empRecords = $attendanceRecords->get($emp->id, collect());
                        $presentCount = 0;
                        $lateCount = 0;
                        $absentCount = 0;
                        $leaveCount = 0;
                        $totalHours = 0;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <!-- Employee Info Column -->
                        <td class="px-4 py-3 text-left whitespace-nowrap sticky left-0 bg-white dark:bg-gray-800 z-10 border-r border-gray-100 dark:border-gray-700 shadow-sm">
                            <div class="flex items-center space-x-2.5">
                                <div class="h-7 w-7 rounded-lg bg-indigo-500 text-white font-bold text-[10px] flex items-center justify-center shrink-0">
                                    {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('employees.show', $emp) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 truncate block">
                                        {{ $emp->full_name }}
                                    </a>
                                    <span class="text-[10px] text-gray-400 font-mono">{{ $emp->employee_code }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Daily Cells -->
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $cellDate = Carbon\Carbon::createFromDate($year, $month, $d);
                                $isWeekend = $cellDate->isWeekend();
                                $record = $empRecords->get($d);
                                $statusCode = '-';
                                $bgClass = '';
                                $textClass = 'text-gray-300 dark:text-gray-600';

                                if ($record) {
                                    $totalHours += $record->work_hours;
                                    switch ($record->status) {
                                        case 'Present':
                                            $statusCode = 'P';
                                            $bgClass = 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-extrabold';
                                            $presentCount++;
                                            break;
                                        case 'Late':
                                            $statusCode = 'L';
                                            $bgClass = 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 font-extrabold';
                                            $lateCount++;
                                            break;
                                        case 'Absent':
                                            $statusCode = 'A';
                                            $bgClass = 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 font-extrabold';
                                            $absentCount++;
                                            break;
                                        case 'Half Day':
                                            $statusCode = 'HD';
                                            $bgClass = 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-extrabold';
                                            $presentCount += 0.5;
                                            break;
                                        case 'Leave':
                                            $statusCode = 'LV';
                                            $bgClass = 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 font-extrabold';
                                            $leaveCount++;
                                            break;
                                        case 'Holiday':
                                        case 'On Duty':
                                            $statusCode = 'H';
                                            $bgClass = 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300';
                                            break;
                                    }
                                } elseif ($isWeekend) {
                                    $statusCode = 'W';
                                    $bgClass = 'bg-gray-50 dark:bg-gray-900/40 text-gray-400';
                                }
                            @endphp
                            <td class="px-1 py-2 text-[11px] border-r border-gray-100 dark:border-gray-800 {{ $bgClass ?: $textClass }}"
                                title="{{ $emp->full_name }} - {{ $cellDate->format('M d') }}: {{ $record ? $record->status . ' (' . $record->work_hours . 'h)' : ($isWeekend ? 'Weekend' : 'No Record') }}">
                                {{ $statusCode }}
                            </td>
                        @endfor

                        <!-- Summary Columns -->
                        <td class="px-2 py-3 font-extrabold text-emerald-600 bg-gray-50 dark:bg-gray-850 border-l border-gray-200 dark:border-gray-700">{{ $presentCount }}</td>
                        <td class="px-2 py-3 font-extrabold text-amber-600 bg-gray-50 dark:bg-gray-850">{{ $lateCount }}</td>
                        <td class="px-2 py-3 font-extrabold text-rose-600 bg-gray-50 dark:bg-gray-850">{{ $absentCount }}</td>
                        <td class="px-2 py-3 font-extrabold text-purple-600 bg-gray-50 dark:bg-gray-850">{{ $leaveCount }}</td>
                        <td class="px-2 py-3 font-mono font-bold text-indigo-600 dark:text-indigo-400 bg-gray-50 dark:bg-gray-850">{{ $totalHours }}h</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $daysInMonth + 6 }}" class="px-6 py-8 text-center text-gray-500">No active employees found to generate attendance matrix.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
</x-app-layout>
