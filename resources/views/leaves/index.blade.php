<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Leave Management & Approvals
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Track personal leave allowances, apply for time off, and review team requests.</p>
            </div>

            <div class="flex items-center space-x-2">
                @can('manage leaves')
                    <a href="{{ route('leaves.types.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                        <svg class="h-4 w-4 mr-1.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Configure Leave Types
                    </a>
                @endcan
                @if(Auth::user()->employee)
                    <x-button @click="$dispatch('open-modal', 'apply-leave-modal')" variant="primary" size="sm">
                        + Apply for Leave
                    </x-button>
                @endif
            </div>
        </div>
    </x-slot>

    <!-- Top Section: Personal Leave Balances Cards (for current employee) -->
    @if($myBalances->count() > 0)
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">My {{ date('Y') }} Leave Balances</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($myBalances as $bal)
                    <x-card class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-850 border border-gray-200 dark:border-gray-700 shadow-sm relative overflow-hidden">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $bal->leaveType->name }}</p>
                                <p class="text-xs text-gray-400">{{ $bal->leaveType->is_paid ? 'Paid Leave' : 'Unpaid' }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-extrabold text-sm">
                                {{ $bal->remaining_days }} <span class="text-[10px] font-normal">Left</span>
                            </span>
                        </div>

                        <!-- Progress bar -->
                        @php
                            $usedPercent = $bal->total_days > 0 ? min(100, round(($bal->used_days / $bal->total_days) * 100)) : 0;
                            $pendingPercent = $bal->total_days > 0 ? min(100 - $usedPercent, round(($bal->pending_days / $bal->total_days) * 100)) : 0;
                        @endphp
                        <div class="mt-4 w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full overflow-hidden flex">
                            <div class="bg-indigo-600 h-2 transition-all" style="width: {{ $usedPercent }}%" title="Used: {{ $bal->used_days }} days"></div>
                            <div class="bg-amber-400 h-2 transition-all" style="width: {{ $pendingPercent }}%" title="Pending: {{ $bal->pending_days }} days"></div>
                        </div>

                        <div class="mt-2 flex justify-between text-[11px] text-gray-500">
                            <span>Used: <strong>{{ $bal->used_days }}d</strong></span>
                            @if($bal->pending_days > 0)
                                <span class="text-amber-600 font-semibold">Pending: {{ $bal->pending_days }}d</span>
                            @endif
                            <span>Quota: <strong>{{ $bal->total_days }}d</strong></span>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Main Content with Tabs (Requests vs Calendar) -->
    <div x-data="{ tab: 'requests' }">
        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 mb-6">
            <nav class="-mb-px flex space-x-8">
                <button @click="tab = 'requests'"
                        :class="tab === 'requests' ? 'border-purple-500 text-purple-600 dark:text-purple-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    Leave Requests & Approvals
                </button>
                <button @click="tab = 'calendar'; $nextTick(() => { window.dispatchEvent(new Event('resize')); });"
                        :class="tab === 'calendar' ? 'border-purple-500 text-purple-600 dark:text-purple-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Team Leave Calendar
                </button>
            </nav>

            <!-- Filter Status Pill Link in Tab Bar -->
            <div class="hidden sm:flex items-center space-x-2 text-xs">
                <a href="{{ route('leaves.index') }}" class="px-2.5 py-1 rounded-lg font-bold {{ !request('status') ? 'bg-purple-600 text-white' : 'text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800' }}">All</a>
                <a href="{{ route('leaves.index', ['status' => 'Pending']) }}" class="px-2.5 py-1 rounded-lg font-bold {{ request('status') === 'Pending' ? 'bg-amber-500 text-white' : 'text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800' }}">Pending</a>
                <a href="{{ route('leaves.index', ['status' => 'Approved']) }}" class="px-2.5 py-1 rounded-lg font-bold {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white' : 'text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800' }}">Approved</a>
                <a href="{{ route('leaves.index', ['status' => 'Rejected']) }}" class="px-2.5 py-1 rounded-lg font-bold {{ request('status') === 'Rejected' ? 'bg-rose-600 text-white' : 'text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800' }}">Rejected</a>
            </div>
        </div>

        <!-- TAB 1: REQUESTS TABLE -->
        <div x-show="tab === 'requests'" class="space-y-4">
            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Leave Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reason & Docs</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reviewed By</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action / Review</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse($leaveRequests as $req)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-xl bg-purple-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ substr($req->employee->first_name, 0, 1) }}{{ substr($req->employee->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('employees.show', $req->employee) }}" class="font-bold text-gray-900 dark:text-white hover:text-purple-600 text-sm block">
                                                {{ $req->employee->full_name }}
                                            </a>
                                            <span class="text-[11px] text-gray-400 font-mono">{{ $req->employee->employee_code }} &bull; {{ $req->employee->department->name ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white text-sm">
                                    {{ $req->leaveType->name }}
                                    <span class="block text-[11px] font-normal text-gray-400">{{ $req->leaveType->is_paid ? 'Paid' : 'Unpaid' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-medium text-gray-700 dark:text-gray-300">
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $req->start_date->format('M d, Y') }}</span> to <span class="font-bold text-gray-900 dark:text-white">{{ $req->end_date->format('M d, Y') }}</span><br>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded font-bold">{{ $req->total_days }} Working Days</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-700 dark:text-gray-300 max-w-xs">
                                    <p class="truncate" title="{{ $req->reason }}">{{ $req->reason }}</p>
                                    @if($req->attachment_path)
                                        <a href="{{ Storage::url($req->attachment_path) }}" target="_blank" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold mt-1 text-[11px]">
                                            <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13l-3 3m0 0l-3-3m3 3V8m0 13a9 9 0 110-18 9 9 0 010 18z" /></svg>
                                            View Attachment
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge :variant="match($req->status) {
                                        'Approved' => 'success',
                                        'Pending'  => 'warning',
                                        'Rejected' => 'danger',
                                        default    => 'gray'
                                    }" size="xs">
                                        {{ $req->status }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    @if($req->reviewer)
                                        <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $req->reviewer->name }}</span><br>
                                        <span class="text-[10px]">{{ $req->updated_at->format('M d, Y') }}</span>
                                        @if($req->review_notes)
                                            <p class="text-[11px] italic text-gray-400 mt-0.5">"{{ $req->review_notes }}"</p>
                                        @endif
                                    @else
                                        <span class="text-gray-400 italic">Not reviewed yet</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    @if($req->status === 'Pending' && (Auth::user()->can('approve leaves') || Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager'])))
                                        <div class="flex items-center justify-end space-x-2">
                                            <form method="POST" action="{{ route('leaves.updateStatus', $req) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="Approved">
                                                <button type="submit" class="px-2.5 py-1 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg font-bold text-xs shadow transition-colors">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('leaves.updateStatus', $req) }}" class="inline" onsubmit="return confirm('Reject this leave application?');">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="submit" class="px-2.5 py-1 bg-rose-500 hover:bg-rose-600 text-white rounded-lg font-bold text-xs shadow transition-colors">Reject</button>
                                            </form>
                                        </div>
                                    @elseif($req->status === 'Pending')
                                        <span class="text-gray-400 italic">Awaiting Manager</span>
                                    @else
                                        <span class="text-gray-400 text-xs font-semibold">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">No leave applications found.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
            <div class="mt-4">{{ $leaveRequests->links() }}</div>
        </div>

        <!-- TAB 2: CALENDAR VIEW -->
        <div x-show="tab === 'calendar'" x-cloak class="space-y-4">
            <x-card>
                <div id="leave-calendar" class="min-h-[600px]"></div>
            </x-card>
        </div>
    </div>

    <!-- Apply Leave Modal -->
    <x-modal name="apply-leave-modal" maxWidth="md">
        <form method="POST" action="{{ route('leaves.store') }}" enctype="multipart/form-data" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Apply for Time Off</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Select your leave type and dates. Working days (excluding weekends) will be deducted from your balance upon approval.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Leave Type *</label>
                    <select name="leave_type_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500">
                        <option value="">-- Select Leave Type --</option>
                        @foreach($leaveTypes as $lt)
                            <option value="{{ $lt->id }}" {{ old('leave_type_id') == $lt->id ? 'selected' : '' }}>
                                {{ $lt->name }} ({{ $lt->is_paid ? 'Paid' : 'Unpaid' }}@if($lt->requires_attachment), Docs Required@endif)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Start Date *" type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}" />
                    <x-input label="End Date *" type="date" name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason / Explanation *</label>
                    <textarea name="reason" rows="3" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500" placeholder="Explain why time off is requested...">{{ old('reason') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Supporting Document (Optional / If Required)</label>
                    <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-gray-700 dark:file:text-gray-200">
                    <p class="text-[11px] text-gray-400 mt-1">Medical certificate or proof (max 5 MB).</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-purple-600 hover:bg-purple-700">Submit Application</x-button>
            </div>
        </form>
    </x-modal>

    <!-- FullCalendar Integration Script -->
    <script type="module">
        import { Calendar } from '@fullcalendar/core';
        import dayGridPlugin from '@fullcalendar/daygrid';
        import interactionPlugin from '@fullcalendar/interaction';

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('leave-calendar');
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
                        url: "{{ route('leaves.index') }}",
                        method: 'GET',
                        extraParams: { calendar_events: 1 },
                        failure: function() {
                            console.error('Failed to fetch leave calendar events.');
                        }
                    },
                    eventClick: function(info) {
                        const props = info.event.extendedProps;
                        alert(`Employee: ${info.event.title}\nDates: ${info.event.startStr} to ${info.event.endStr}\nType: ${props.type || 'N/A'} (${props.days} days)\nStatus: ${props.status}\nReason: ${props.reason || 'N/A'}`);
                    }
                });
                calendar.render();
            }
        });
    </script>
</x-app-layout>
