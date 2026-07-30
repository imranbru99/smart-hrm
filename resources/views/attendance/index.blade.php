<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Attendance Management
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Track daily check-ins, work hours, and team attendance logs.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if(Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager']))
                    <a href="{{ route('attendance.devices.index') }}" class="inline-flex items-center px-3 py-1.5 border border-teal-500/30 dark:border-teal-600 rounded-lg text-xs font-bold text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-950/40 hover:bg-teal-100 transition-colors shadow-sm">
                        <span>📟 Biometric Scanners</span>
                    </a>
                @endif
                <a href="{{ route('attendance.regularizations.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    Regularizations
                </a>
                <a href="{{ route('attendance.report') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Monthly Matrix Report
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Top Section: Self-Service Clock In / Clock Out Widget -->
    @if(Auth::user()->employee)
        <x-card class="mb-6 bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 text-white border-0 shadow-lg relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                <div class="flex items-center space-x-4">
                    <div class="h-14 w-14 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center border border-white/20 shrink-0">
                        <svg class="h-8 w-8 text-amber-300 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <span>Today's Shift: {{ Carbon::now()->format('l, F d, Y') }}</span>
                            @if($myAttendanceToday && $myAttendanceToday->check_in && !$myAttendanceToday->check_out)
                                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-emerald-500/30 text-emerald-300 border border-emerald-400/30 animate-pulse">Active Shift</span>
                            @elseif($myAttendanceToday && $myAttendanceToday->check_out)
                                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-blue-500/30 text-blue-200 border border-blue-400/30">Shift Completed</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-full bg-amber-500/30 text-amber-200 border border-amber-400/30">Not Clocked In</span>
                            @endif
                        </h3>
                        <p class="text-xs text-indigo-200 mt-1 flex items-center gap-4">
                            <span>Check-in: <strong class="text-white font-mono">{{ $myAttendanceToday->check_in ? Carbon::parse($myAttendanceToday->check_in)->format('h:i A') : '--:--' }}</strong></span>
                            <span>&bull;</span>
                            <span>Check-out: <strong class="text-white font-mono">{{ $myAttendanceToday->check_out ? Carbon::parse($myAttendanceToday->check_out)->format('h:i A') : '--:--' }}</strong></span>
                            @if($myAttendanceToday && $myAttendanceToday->work_hours > 0)
                                <span>&bull;</span>
                                <span>Hours: <strong class="text-emerald-300 font-mono">{{ $myAttendanceToday->work_hours }} hrs</strong></span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Clock In / Out Action Buttons -->
                <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
                    @if(!$myAttendanceToday || !$myAttendanceToday->check_in)
                        <form method="POST" action="{{ route('attendance.clockIn') }}">
                            @csrf
                            <button type="submit" class="w-full md:w-auto px-6 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm shadow-lg shadow-emerald-500/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                                Clock In Now
                            </button>
                        </form>
                    @elseif($myAttendanceToday->check_in && !$myAttendanceToday->check_out)
                        <form method="POST" action="{{ route('attendance.clockOut') }}">
                            @csrf
                            <button type="submit" class="w-full md:w-auto px-6 py-3 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-extrabold text-sm shadow-lg shadow-rose-500/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Clock Out Shift
                            </button>
                        </form>
                    @else
                        <div class="px-5 py-2.5 rounded-xl bg-white/10 text-indigo-100 text-xs font-semibold border border-white/20">
                            Shift Closed for Today
                        </div>
                    @endif
                </div>
            </div>
        </x-card>
    @endif

    <!-- Summary Stats Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-card class="bg-gradient-to-br from-emerald-500/10 to-transparent border-emerald-200 dark:border-emerald-800/40">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Present Today</p>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $presentToday }} <span class="text-xs font-normal text-gray-400">/ {{ $totalTeamEmployees }}</span></p>
        </x-card>
        <x-card class="bg-gradient-to-br from-amber-500/10 to-transparent border-amber-200 dark:border-amber-800/40">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Late Arrivals</p>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $lateToday }}</p>
        </x-card>
        <x-card class="bg-gradient-to-br from-purple-500/10 to-transparent border-purple-200 dark:border-purple-800/40">
            <p class="text-xs font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">On Leave / Duty</p>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $onLeaveToday }}</p>
        </x-card>
        <x-card class="bg-gradient-to-br from-blue-500/10 to-transparent border-blue-200 dark:border-blue-800/40">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Total Team</p>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalTeamEmployees }} <span class="text-xs font-normal text-gray-400">Members</span></p>
        </x-card>
    </div>

    <!-- Main Content with Tabs (Daily Log vs Calendar) -->
    <div x-data="{ tab: 'daily' }">
        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 mb-6">
            <nav class="-mb-px flex space-x-8">
                <button @click="tab = 'daily'"
                        :class="tab === 'daily' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    Daily Attendance Log
                </button>
                <button @click="tab = 'calendar'; $nextTick(() => { window.dispatchEvent(new Event('resize')); });"
                        :class="tab === 'calendar' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Monthly Calendar View
                </button>
            </nav>
        </div>

        <!-- TAB 1: DAILY LOG -->
        <div x-show="tab === 'daily'" class="space-y-6">
            <!-- Filter Form -->
            <x-card class="p-4">
                <form method="GET" action="{{ route('attendance.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Select Date</label>
                        <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="w-full py-1.5 px-3 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Employee</label>
                        <select name="employee_id" class="w-full py-1.5 px-3 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Team Members</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" class="w-full py-1.5 px-3 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Statuses</option>
                            @foreach(['Present', 'Late', 'Absent', 'Half Day', 'Leave', 'On Duty', 'Holiday'] as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center space-x-2">
                        <x-button type="submit" variant="primary" size="sm" class="w-full justify-center py-2">Filter Log</x-button>
                        @if(request()->hasAny(['date', 'employee_id', 'status']))
                            <a href="{{ route('attendance.index') }}" class="px-2.5 py-2 text-xs font-semibold text-gray-500 hover:text-gray-700 bg-gray-100 dark:bg-gray-800 rounded-lg transition-colors" title="Clear Filters">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </a>
                        @endif
                    </div>
                </form>
            </x-card>

            <!-- Table -->
            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Check In</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Check Out</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Work Hours</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Remarks</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse($attendances as $att)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-xl bg-indigo-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ substr($att->employee->first_name, 0, 1) }}{{ substr($att->employee->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('employees.show', $att->employee) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 text-sm block">
                                                {{ $att->employee->full_name }}
                                            </a>
                                            <span class="text-[11px] text-gray-400 font-mono">{{ $att->employee->employee_code }} &bull; {{ $att->employee->department->name ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-medium text-gray-700 dark:text-gray-300">
                                    {{ $att->date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ $att->check_in ? Carbon::parse($att->check_in)->format('h:i A') : '--:--' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-blue-600 dark:text-blue-400">
                                    {{ $att->check_out ? Carbon::parse($att->check_out)->format('h:i A') : '--:--' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-gray-900 dark:text-white">
                                    {{ $att->work_hours }} hrs
                                    @if($att->overtime_minutes > 0)
                                        <span class="text-[10px] text-purple-600 dark:text-purple-400 font-normal block">(+{{ round($att->overtime_minutes/60, 1) }}h OT)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge :variant="match($att->status) {
                                        'Present'  => 'success',
                                        'Late'     => 'warning',
                                        'Absent'   => 'danger',
                                        'Half Day' => 'info',
                                        'Leave'    => 'purple',
                                        default    => 'gray'
                                    }" size="xs">
                                        {{ $att->status }}
                                    </x-badge>
                                    @if($att->is_regularized)
                                        <span class="text-[10px] text-amber-600 font-bold ml-1" title="Regularized by Manager">&starf;</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    @if($att->late_minutes > 0)
                                        <span class="text-amber-600 font-semibold">Late by {{ $att->late_minutes }}m.</span>
                                    @endif
                                    {{ $att->notes }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">No attendance records logged for this filter date.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
            <div class="mt-4">{{ $attendances->links() }}</div>
        </div>

        <!-- TAB 2: CALENDAR VIEW -->
        <div x-show="tab === 'calendar'" x-cloak class="space-y-4">
            <x-card>
                <div id="attendance-calendar" class="min-h-[600px]"></div>
            </x-card>
        </div>
    </div>

    <!-- FullCalendar Integration Script -->
    <script type="module">
        import { Calendar } from '@fullcalendar/core';
        import dayGridPlugin from '@fullcalendar/daygrid';
        import interactionPlugin from '@fullcalendar/interaction';

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('attendance-calendar');
            if (calendarEl) {
                const calendar = new Calendar(calendarEl, {
                    plugins: [dayGridPlugin, interactionPlugin],
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,dayGridWeek'
                    },
                    events: {
                        url: "{{ route('attendance.index') }}",
                        method: 'GET',
                        extraParams: { calendar_events: 1 },
                        failure: function() {
                            console.error('Failed to fetch attendance calendar events.');
                        }
                    },
                    eventClick: function(info) {
                        const props = info.event.extendedProps;
                        alert(`Employee: ${info.event.title}\nDate: ${info.event.startStr}\nCheck In: ${props.checkIn || 'N/A'}\nCheck Out: ${props.checkOut || 'N/A'}\nWork Hours: ${props.workHours || 0} hrs`);
                    }
                });
                calendar.render();
            }
        });
    </script>
</x-app-layout>
