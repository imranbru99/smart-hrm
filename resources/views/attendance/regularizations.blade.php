<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('attendance.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    Attendance Regularization Requests
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Request manual check-in / check-out adjustments for past dates.</p>
            </div>
            @if(Auth::user()->employee)
                <x-button @click="$dispatch('open-modal', 'apply-regularization-modal')" variant="primary" size="sm">
                    + Request Regularization
                </x-button>
            @endif
        </div>
    </x-slot>

    <!-- Filter Tabs -->
    <div class="mb-6 flex space-x-2 border-b border-gray-200 dark:border-gray-700 pb-3">
        <a href="{{ route('attendance.regularizations.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ !request('status') ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' }}">
            All Requests
        </a>
        <a href="{{ route('attendance.regularizations.index', ['status' => 'Pending']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status') === 'Pending' ? 'bg-amber-500 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' }}">
            Pending Review
        </a>
        <a href="{{ route('attendance.regularizations.index', ['status' => 'Approved']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' }}">
            Approved
        </a>
        <a href="{{ route('attendance.regularizations.index', ['status' => 'Rejected']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('status') === 'Rejected' ? 'bg-rose-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' }}">
            Rejected
        </a>
    </div>

    <!-- Requests Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requested Times</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reason</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reviewed By</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action / Review</th>
            </x-slot>
            <x-slot name="body">
                @forelse($regularizations as $reg)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 rounded-xl bg-indigo-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ substr($reg->employee->first_name, 0, 1) }}{{ substr($reg->employee->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $reg->employee->full_name }}</span>
                                    <span class="text-[11px] text-gray-400 font-mono">{{ $reg->employee->employee_code }} &bull; {{ $reg->employee->department->name ?? '' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $reg->date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-mono text-xs">
                            <span class="text-emerald-600 font-bold">In: {{ Carbon\Carbon::parse($reg->requested_check_in)->format('h:i A') }}</span><br>
                            <span class="text-blue-600 font-bold">Out: {{ Carbon\Carbon::parse($reg->requested_check_out)->format('h:i A') }}</span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-700 dark:text-gray-300 max-w-xs">
                            {{ $reg->reason }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="match($reg->status) {
                                'Approved' => 'success',
                                'Pending'  => 'warning',
                                'Rejected' => 'danger',
                                default    => 'gray'
                            }" size="xs">
                                {{ $reg->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                            @if($reg->reviewer)
                                <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $reg->reviewer->name }}</span><br>
                                <span class="text-[10px]">{{ $reg->updated_at->format('M d, Y') }}</span>
                                @if($reg->review_notes)
                                    <p class="text-[11px] italic text-gray-400 mt-0.5">"{{ $reg->review_notes }}"</p>
                                @endif
                            @else
                                <span class="text-gray-400 italic">Not reviewed yet</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                            @if($reg->status === 'Pending' && (Auth::user()->can('approve attendance') || Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager'])))
                                <div class="flex items-center justify-end space-x-2">
                                    <form method="POST" action="{{ route('attendance.regularizations.updateStatus', $reg) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg font-bold text-xs shadow transition-colors">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('attendance.regularizations.updateStatus', $reg) }}" class="inline" onsubmit="return confirm('Reject this regularization request?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-500 hover:bg-rose-600 text-white rounded-lg font-bold text-xs shadow transition-colors">Reject</button>
                                    </form>
                                </div>
                            @elseif($reg->status === 'Pending')
                                <span class="text-gray-400 italic">Awaiting Manager</span>
                            @else
                                <span class="text-gray-400 text-xs font-semibold">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">No regularization requests found.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $regularizations->links() }}</div>

    <!-- Apply Regularization Modal -->
    <x-modal name="apply-regularization-modal" maxWidth="md">
        <form method="POST" action="{{ route('attendance.regularizations.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Request Attendance Regularization</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Submit this form if you forgot to clock in/out or need your attendance times corrected for a past date.</p>

            <div class="space-y-4">
                <x-input label="Target Date *" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}" />
                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Requested Check-In *" type="time" name="requested_check_in" value="{{ old('requested_check_in', '09:00') }}" required />
                    <x-input label="Requested Check-Out *" type="time" name="requested_check_out" value="{{ old('requested_check_out', '17:00') }}" required />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason / Explanation *</label>
                    <textarea name="reason" rows="3" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Explain why regularization is needed..."></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary">Submit Request</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
