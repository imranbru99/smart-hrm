<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-indigo-600 text-white shadow-md">🏛</span>
                    Enterprise HR Command Center
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">System overview, real-time attendance, payroll expense trends, and pending approvals.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('employees.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all">
                    + Onboard Employee
                </a>
                <a href="{{ route('payroll.runs.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all">
                    Run Payroll &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- 4 TOP METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Employees -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-indigo-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Headcount</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalEmployees }}</h3>
                        <span class="inline-block mt-2 text-[11px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-md">✓ Active Workforce</span>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        👥
                    </div>
                </div>
            </div>

            <!-- Today Attendance Rate -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-emerald-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Today's Attendance</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $attendanceRate }}%</h3>
                        <p class="text-[11px] text-gray-500 mt-2">{{ $todayPresent }} / {{ $totalEmployees }} Clocked In</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        ⏰
                    </div>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1.5 mt-4 overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $attendanceRate }}%"></div>
                </div>
            </div>

            <!-- Pending Leave Approvals -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-amber-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Pending Approvals</span>
                        <h3 class="text-3xl font-extrabold text-amber-500 mt-1">{{ $pendingLeaves + $pendingRegularizations }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">{{ $pendingLeaves }} Leaves | {{ $pendingRegularizations }} Regularizations</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        📋
                    </div>
                </div>
            </div>

            <!-- ATS Pipeline Candidates -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200/80 dark:border-gray-800 shadow-sm relative overflow-hidden group hover:border-pink-500 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Recruitment Pipeline</span>
                        <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1">{{ $totalCandidates }}</h3>
                        <p class="text-[11px] text-gray-500 mt-2">{{ $openJobs }} Active Job Requisition(s)</p>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-pink-50 dark:bg-pink-900/30 text-pink-600 dark:text-pink-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition-transform">
                        🚀
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 CHARTS ROW -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Chart 1: Department Doughnut -->
            <x-card class="lg:col-span-1 flex flex-col justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex items-center justify-between">
                        <span>🏷 Headcount by Dept</span>
                        <span class="text-xs text-gray-400 font-normal">Active Distribution</span>
                    </h3>
                    <div class="h-64 flex items-center justify-center relative">
                        <canvas id="deptChart"></canvas>
                    </div>
                </div>
            </x-card>

            <!-- Chart 2: Payroll Expense Bar Chart -->
            <x-card class="lg:col-span-2">
                <h3 class="font-extrabold text-base text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex items-center justify-between">
                    <span>💵 6-Month Payroll Expense Trend ($ USD)</span>
                    <span class="text-xs font-bold text-emerald-600">Gross vs Net Payable</span>
                </h3>
                <div class="h-64 w-full">
                    <canvas id="payrollChart"></canvas>
                </div>
            </x-card>
        </div>

        <!-- 3 LISTS & FEEDS ROW -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Actionable Pending Leaves -->
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🚨 Quick Leave Approvals</h3>
                        <a href="{{ route('leaves.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">View All &rarr;</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($recentLeaves as $leave)
                            <div class="p-3 bg-gray-50 dark:bg-gray-800/60 rounded-xl border border-gray-200/80 dark:border-gray-750 flex items-center justify-between gap-2">
                                <div class="text-xs">
                                    <span class="font-bold text-gray-900 dark:text-white block">{{ $leave->employee->full_name }}</span>
                                    <span class="text-gray-500">{{ $leave->leaveType->name }} &bull; <strong>{{ $leave->days }}d</strong></span>
                                    <span class="text-[10px] text-gray-400 block">{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d') }}</span>
                                </div>
                                <div class="flex items-center space-x-1.5 shrink-0">
                                    <form method="POST" action="{{ route('leaves.updateStatus', $leave) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="p-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[10px] font-bold" title="Approve">✓</button>
                                    </form>
                                    <form method="POST" action="{{ route('leaves.updateStatus', $leave) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="p-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-[10px] font-bold" title="Reject">✕</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-xs text-gray-400 italic">No pending leave requests! 🎉</p>
                        @endforelse
                    </div>
                </div>
            </x-card>

            <!-- Today's Attendance Live Feed -->
            <x-card>
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">⚡ Today's Live Clock-In Feed</h3>
                    <a href="{{ route('attendance.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">Monitor &rarr;</a>
                </div>
                <div class="space-y-3">
                    @forelse($todayAttendance as $att)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-gray-50/60 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800 text-xs">
                            <div class="flex items-center space-x-2.5">
                                <span class="h-2 w-2 rounded-full {{ $att->status === 'Late' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                <div>
                                    <span class="font-bold text-gray-900 dark:text-white block">{{ $att->employee->full_name }}</span>
                                    <span class="text-[10px] text-gray-400 font-mono">{{ $att->employee->department->name ?? 'General' }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-bold text-gray-800 dark:text-gray-200 block">{{ $att->clock_in ? Carbon\Carbon::parse($att->clock_in)->format('h:i A') : '--' }}</span>
                                <x-badge :variant="$att->status === 'Late' ? 'warning' : 'success'" size="xs">{{ $att->status }}</x-badge>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400 italic">No attendance clock-ins recorded today yet.</p>
                    @endforelse
                </div>
            </x-card>

            <!-- This Month's Birthdays -->
            <x-card>
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🎂 This Month's Birthdays</h3>
                    <span class="text-xs font-bold text-pink-600">{{ $upcomingBirthdays->count() }} Celebrations</span>
                </div>
                <div class="space-y-3">
                    @forelse($upcomingBirthdays as $bday)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-pink-50/50 to-purple-50/50 dark:from-pink-950/20 dark:to-purple-950/20 border border-pink-100 dark:border-pink-900/40 text-xs">
                            <div class="flex items-center space-x-3">
                                <span class="text-xl">🎈</span>
                                <div>
                                    <span class="font-bold text-gray-900 dark:text-white block">{{ $bday->full_name }}</span>
                                    <span class="text-[10px] text-gray-500">{{ $bday->department->name ?? 'General' }}</span>
                                </div>
                            </div>
                            <div class="text-right font-mono font-extrabold text-pink-600 dark:text-pink-400">
                                {{ Carbon\Carbon::parse($bday->date_of_birth)->format('M d') }}
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400 italic">No employee birthdays remaining this month.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Department Doughnut Chart
            const ctxDept = document.getElementById('deptChart').getContext('2d');
            new Chart(ctxDept, {
                type: 'doughnut',
                data: {
                    labels: {!! $deptNames !!},
                    datasets: [{
                        data: {!! $deptCounts !!},
                        backgroundColor: [
                            '#4F46E5', '#10B981', '#F59E0B', '#EC4899', '#8B5CF6', '#3B82F6', '#6366F1'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                    }
                }
            });

            // Payroll Trend Bar Chart
            const ctxPay = document.getElementById('payrollChart').getContext('2d');
            new Chart(ctxPay, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($payrollMonths) !!},
                    datasets: [
                        {
                            label: 'Total Gross Pay ($)',
                            data: {!! json_encode($grossTotals) !!},
                            backgroundColor: '#4F46E5',
                            borderRadius: 6
                        },
                        {
                            label: 'Net Payable ($)',
                            data: {!! json_encode($netTotals) !!},
                            backgroundColor: '#10B981',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(200, 200, 200, 0.1)' } },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } }
                    }
                }
            });
        });
    </script>
</x-app-layout>
