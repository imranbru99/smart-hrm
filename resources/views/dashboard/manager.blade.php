<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-emerald-600 text-white shadow-md">👔</span>
                    Department Manager Team Hub
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Monitor direct reports attendance, evaluate objectives, and approve team leave requests.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('performance.goals.index') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all">
                    + Assign Team KPI / Goal
                </a>
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all">
                    Team Attendance Roster &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- 4 TOP METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Team Size -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-emerald-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">My Team Headcount</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $teamSize }}</h3>
                        <span class="inline-block mt-2 text-[11px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-md">Direct Reports</span>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        👥
                    </div>
                </div>
            </div>

            <!-- Today Attendance Rate -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-indigo-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Team Present Today</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $teamAttendanceRate }}%</h3>
                        <p class="text-[11px] text-gray-500 mt-2">{{ $todayTeamPresent }} / {{ $teamSize }} Clocked In</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        ⏰
                    </div>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1.5 mt-4 overflow-hidden">
                    <div class="bg-indigo-500 h-full rounded-full transition-all duration-500" style="width: {{ $teamAttendanceRate }}%"></div>
                </div>
            </div>

            <!-- Team Pending Leaves -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-amber-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Team Leave Requests</span>
                        <h3 class="text-3xl font-extrabold text-amber-500 mt-1">{{ $teamPendingLeaves }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">Awaiting Your Approval</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        📋
                    </div>
                </div>
            </div>

            <!-- Team Active Goals -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-purple-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Team Objectives</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $teamActiveGoals }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">Active KPIs in Progress</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        🎯
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 COLUMNS ROW: Team Leaves & Team Attendance Roster -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Team Pending Leave Approvals -->
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🚨 Direct Reports Leave Approvals</h3>
                        <a href="{{ route('leaves.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Manage All &rarr;</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($recentTeamLeaves as $leave)
                            <div class="p-3.5 bg-gray-50 dark:bg-gray-800/60 rounded-xl border border-gray-200/80 dark:border-gray-750 flex items-center justify-between gap-2">
                                <div class="text-xs">
                                    <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $leave->employee->full_name }}</span>
                                    <span class="text-gray-500">{{ $leave->leaveType->name }} &bull; <strong class="text-indigo-600 dark:text-indigo-400">{{ $leave->days }} Day(s)</strong></span>
                                    <span class="text-[10px] text-gray-400 block mt-0.5">Period: {{ $leave->start_date->format('M d, Y') }} - {{ $leave->end_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex items-center space-x-2 shrink-0">
                                    <form method="POST" action="{{ route('leaves.updateStatus', $leave) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm" title="Approve">✓ Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('leaves.updateStatus', $leave) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-sm" title="Reject">✕</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs text-gray-400 italic">No pending leave requests from your team! 🎉</p>
                        @endforelse
                    </div>
                </div>
            </x-card>

            <!-- Today's Team Attendance Roster -->
            <x-card>
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">📅 Today's Team Attendance Roster</h3>
                    <span class="text-xs font-bold text-emerald-600">{{ $todayTeamPresent }} Present</span>
                </div>
                <div class="space-y-3">
                    @forelse($todayTeamAttendance as $att)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50/60 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800 text-xs">
                            <div class="flex items-center space-x-3">
                                <span class="h-2.5 w-2.5 rounded-full {{ $att->status === 'Late' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                <div>
                                    <span class="font-bold text-gray-900 dark:text-white block">{{ $att->employee->full_name }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $att->employee->designation->name ?? 'Staff' }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-bold text-gray-800 dark:text-gray-200 block">In: {{ $att->clock_in ? Carbon\Carbon::parse($att->clock_in)->format('h:i A') : '--' }} | Out: {{ $att->clock_out ? Carbon\Carbon::parse($att->clock_out)->format('h:i A') : '--' }}</span>
                                <x-badge :variant="$att->status === 'Late' ? 'warning' : 'success'" size="xs">{{ $att->status }}</x-badge>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-gray-400 italic">No attendance records logged for your team today yet.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
