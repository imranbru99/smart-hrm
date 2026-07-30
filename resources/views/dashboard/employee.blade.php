<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-amber-600 text-white shadow-md">👋</span>
                    Welcome back, {{ $employee->first_name }}!
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $employee->designation->name ?? 'Staff' }} &bull; {{ $employee->department->name ?? 'General' }} &bull; Employee ID: <strong class="font-mono text-indigo-600">{{ $employee->employee_id }}</strong></p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('leaves.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all">
                    + Request Leave
                </a>
                <a href="{{ route('payroll.payslips.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-extrabold text-xs rounded-xl shadow-sm hover:bg-gray-50 transition-all">
                    My Payslips &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- HERO CLOCK IN / OUT ACTION BOX -->
        <div class="bg-gradient-to-r from-indigo-700 via-indigo-800 to-purple-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
            <div class="space-y-2 text-center md:text-left z-10">
                <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-[11px] font-bold tracking-wider uppercase text-indigo-200">
                    ⏱ Quick Attendance Punch
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold">Today's Shift Attendance</h3>
                <p class="text-xs sm:text-sm text-indigo-100 font-light max-w-md">Log your arrival and departure time. Your attendance timestamp is recorded in real-time.</p>
                @if($todayRecord)
                    <div class="pt-2 flex flex-wrap items-center justify-center md:justify-start gap-4 text-xs font-mono">
                        <span class="bg-black/30 px-3 py-1.5 rounded-lg border border-white/10">⏰ Clocked In @ <strong>{{ Carbon\Carbon::parse($todayRecord->clock_in)->format('h:i A') }}</strong></span>
                        @if($todayRecord->clock_out)
                            <span class="bg-emerald-950/80 text-emerald-300 px-3 py-1.5 rounded-lg border border-emerald-500/30">🏁 Clocked Out @ <strong>{{ Carbon\Carbon::parse($todayRecord->clock_out)->format('h:i A') }}</strong></span>
                        @else
                            <span class="bg-amber-500/20 text-amber-300 px-3 py-1.5 rounded-lg border border-amber-400/30 animate-pulse">⚡ Currently Active Shift</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center space-x-4 z-10">
                @if(!$todayRecord || !$todayRecord->clock_in)
                    <form method="POST" action="{{ route('attendance.clockIn') }}">
                        @csrf
                        <button type="submit" class="px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-black text-sm uppercase tracking-wider rounded-2xl shadow-2xl hover:scale-105 transition-all flex items-center gap-2">
                            <span>▶ Clock In Now</span>
                        </button>
                    </form>
                @elseif(!$todayRecord->clock_out)
                    <form method="POST" action="{{ route('attendance.clockOut') }}">
                        @csrf
                        <button type="submit" class="px-8 py-4 bg-rose-600 hover:bg-rose-700 text-white font-black text-sm uppercase tracking-wider rounded-2xl shadow-2xl hover:scale-105 transition-all flex items-center gap-2">
                            <span>■ Clock Out Shift</span>
                        </button>
                    </form>
                @else
                    <div class="px-6 py-3 bg-white/20 rounded-2xl text-center backdrop-blur-sm border border-white/20">
                        <span class="font-extrabold text-sm block">✓ Shift Completed</span>
                        <span class="text-[11px] text-indigo-200">See you tomorrow!</span>
                    </div>
                @endif
            </div>
            
            <!-- Background Decorative element -->
            <div class="absolute -right-10 -bottom-10 h-64 w-64 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
        </div>

        <!-- 4 TOP METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Month Present Days -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-emerald-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Present This Month</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $monthPresent }} Days</h3>
                        <span class="inline-block mt-2 text-[11px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-md">{{ date('F Y') }}</span>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        📆
                    </div>
                </div>
            </div>

            <!-- Leave Balances -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-indigo-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Available Leaves</span>
                        <h3 class="text-3xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-1">{{ $leaveBalances->sum('remaining') }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">Remaining Days in {{ date('Y') }}</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        🏖
                    </div>
                </div>
            </div>

            <!-- Latest Payslip -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-amber-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Latest Net Salary</span>
                        <h3 class="text-3xl font-extrabold text-amber-500 mt-1">{{ $latestPayslip ? '$' . number_format($latestPayslip->net_salary, 2) : 'N/A' }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">{{ $latestPayslip ? date('F Y', mktime(0, 0, 0, $latestPayslip->month, 10)) : 'No payslips generated' }}</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        💵
                    </div>
                </div>
            </div>

            <!-- Active Goals -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-purple-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">My Objectives</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $myGoals->count() }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">Active KPIs in Progress</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        🎯
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 COLUMNS ROW: Recent Attendance & Leave Balances -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Attendance Punch Logs -->
            <x-card>
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">📜 My Recent Attendance Log</h3>
                    <a href="{{ route('attendance.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">View History &rarr;</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentAttendance as $att)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50/60 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800 text-xs">
                            <div>
                                <span class="font-bold text-gray-900 dark:text-white block">{{ $att->date->format('l, M d, Y') }}</span>
                                <span class="text-[10px] text-gray-400 font-mono">Work Hours: <strong>{{ $att->total_hours }} hrs</strong></span>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-bold text-gray-800 dark:text-gray-200 block">{{ $att->clock_in ? Carbon\Carbon::parse($att->clock_in)->format('h:i A') : '--' }} &rarr; {{ $att->clock_out ? Carbon\Carbon::parse($att->clock_out)->format('h:i A') : '--' }}</span>
                                <x-badge :variant="match($att->status) {
                                    'Present' => 'success',
                                    'Late'    => 'warning',
                                    'Absent'  => 'danger',
                                    default   => 'info'
                                }" size="xs">{{ $att->status }}</x-badge>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400 italic">No attendance history logged yet.</p>
                    @endforelse
                </div>
            </x-card>

            <!-- Leave Balances & Upcoming Schedule -->
            <div class="space-y-6">
                <!-- Leave Balances Card -->
                <x-card>
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🏖 My Leave Balances ({{ date('Y') }})</h3>
                        <a href="{{ route('leaves.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Apply Leave &rarr;</a>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @forelse($leaveBalances as $bal)
                            <div class="p-3 bg-gray-50 dark:bg-gray-800/60 rounded-xl border border-gray-200/80 dark:border-gray-750 text-xs">
                                <span class="font-bold text-gray-700 dark:text-gray-300 block truncate" title="{{ $bal->leaveType->name }}">{{ $bal->leaveType->name }}</span>
                                <div class="mt-1 flex items-baseline justify-between">
                                    <span class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $bal->remaining }}</span>
                                    <span class="text-[10px] text-gray-400">/ {{ $bal->total_allocated }} Days</span>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 py-4 text-center text-xs text-gray-400 italic">No leave balances allocated for this calendar year yet.</div>
                        @endforelse
                    </div>
                </x-card>

                <!-- My Upcoming Approved Leaves -->
                <x-card>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                        📅 My Upcoming Approved Time Off
                    </h3>
                    <div class="space-y-2.5">
                        @forelse($upcomingLeaves as $uleave)
                            <div class="p-2.5 bg-emerald-50/50 dark:bg-emerald-950/20 rounded-xl border border-emerald-100 dark:border-emerald-900/30 text-xs flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-emerald-900 dark:text-emerald-100 block">{{ $uleave->leaveType->name }}</span>
                                    <span class="text-[10px] text-emerald-700 dark:text-emerald-300">{{ $uleave->start_date->format('M d') }} - {{ $uleave->end_date->format('M d, Y') }}</span>
                                </div>
                                <span class="font-extrabold font-mono text-emerald-800 dark:text-emerald-200 bg-white dark:bg-emerald-900 px-2 py-0.5 rounded shadow-sm">{{ $uleave->days }} Day(s)</span>
                            </div>
                        @empty
                            <p class="py-2 text-center text-xs text-gray-400 italic">No upcoming time off scheduled.</p>
                        @endforelse
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</x-app-layout>
