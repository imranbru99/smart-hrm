<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('recruitment.applications.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    Candidate Profile: {{ $application->full_name }}
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Applied for: <strong class="text-pink-600 dark:text-pink-400">{{ $application->jobPosting->title }}</strong> &bull; Applied on {{ $application->created_at->format('M d, Y') }}</p>
            </div>
            <div class="flex items-center space-x-2">
                @if($application->resume_path)
                    <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 border border-purple-500 text-purple-600 dark:text-purple-400 rounded-lg text-xs font-bold hover:bg-purple-50 dark:hover:bg-purple-950/30 transition-colors shadow-sm">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Download Resume
                    </a>
                @endif
                <x-button @click="$dispatch('open-modal', 'schedule-interview-modal')" variant="primary" size="sm" class="bg-indigo-600 hover:bg-indigo-700">
                    + Schedule Interview
                </x-button>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Candidate Info & Stage Pipeline -->
        <div class="space-y-6">
            <!-- Stage Transition Card -->
            <x-card class="border-t-4 border-t-pink-500">
                <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200 mb-3">Pipeline Stage</h3>
                <form method="POST" action="{{ route('recruitment.applications.updateStatus', $application) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-bold px-3 py-2 text-gray-900 dark:text-white">
                        @foreach(['Applied', 'Screening', 'Interview', 'Offered', 'Hired', 'Rejected'] as $st)
                            <option value="{{ $st }}" {{ $application->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <x-button type="submit" variant="primary" class="w-full justify-center bg-pink-600 hover:bg-pink-700">
                        Update Candidate Stage
                    </x-button>
                </form>

                @if($application->status === 'Hired')
                    <div class="mt-4 p-3 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl border border-emerald-200 dark:border-emerald-800 text-xs text-emerald-800 dark:text-emerald-200">
                        <p class="font-bold flex items-center gap-1.5 mb-2">
                            <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Candidate Hired!
                        </p>
                        <a href="{{ route('employees.index') }}" class="block text-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-sm">
                            &rarr; Onboard as New Employee
                        </a>
                    </div>
                @endif
            </x-card>

            <!-- Contact & Links -->
            <x-card>
                <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200 mb-3 border-b border-gray-100 dark:border-gray-750 pb-2">Contact Details</h3>
                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-gray-400 block">Email Address</span>
                        <a href="mailto:{{ $application->email }}" class="font-mono font-bold text-indigo-600 dark:text-indigo-400 hover:underline">{{ $application->email }}</a>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Phone Number</span>
                        <span class="font-mono font-bold text-gray-800 dark:text-gray-200">{{ $application->phone }}</span>
                    </div>
                    @if($application->linkedin_url)
                        <div>
                            <span class="text-gray-400 block">LinkedIn Profile</span>
                            <a href="{{ $application->linkedin_url }}" target="_blank" class="text-blue-600 hover:underline font-semibold break-all">{{ $application->linkedin_url }} &nearr;</a>
                        </div>
                    @endif
                    @if($application->portfolio_url)
                        <div>
                            <span class="text-gray-400 block">Portfolio / Website</span>
                            <a href="{{ $application->portfolio_url }}" target="_blank" class="text-purple-600 hover:underline font-semibold break-all">{{ $application->portfolio_url }} &nearr;</a>
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- HR Evaluation & Notes Card -->
            <x-card>
                <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200 mb-3 border-b border-gray-100 dark:border-gray-750 pb-2">HR Evaluation & Rating</h3>
                <form method="POST" action="{{ route('recruitment.applications.updateNotes', $application) }}" class="space-y-4 text-left">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Candidate Rating (1 to 5 Stars)</label>
                        <select name="rating" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-bold px-3 py-1.5 text-amber-500">
                            <option value="">-- No Rating --</option>
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ $application->rating == $r ? 'selected' : '' }}>{{ str_repeat('★', $r) }} ({{ $r }} Stars)</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Interviewer / HR Notes</label>
                        <textarea name="notes" rows="4" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white" placeholder="Document background check, technical assessment notes, salary expectations...">{{ old('notes', $application->notes) }}</textarea>
                    </div>

                    <x-button type="submit" variant="secondary" size="sm" class="w-full justify-center font-bold">
                        Save Evaluation
                    </x-button>
                </form>
            </x-card>
        </div>

        <!-- Right Column: Cover Letter & Interview Schedule -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Cover Letter -->
            @if($application->cover_letter)
                <x-card>
                    <h3 class="font-bold text-sm text-gray-800 dark:text-gray-200 mb-3 border-b border-gray-100 dark:border-gray-750 pb-2">Cover Letter / Candidate Statement</h3>
                    <div class="prose dark:prose-invert text-xs text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">{{ $application->cover_letter }}</div>
                </x-card>
            @endif

            <!-- Interviews Timeline -->
            <x-card>
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-750 pb-3 mb-4">
                    <h3 class="font-bold text-base text-gray-800 dark:text-gray-200 flex items-center gap-2">
                        📅 Interview Schedules & Feedback
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-bold text-xs">
                        {{ $application->interviews->count() }} Sessions
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($application->interviews as $interview)
                        <div class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/40 relative">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <div>
                                    <span class="font-bold text-sm text-gray-900 dark:text-white">{{ $interview->scheduled_at->format('l, M d, Y @ h:i A') }}</span>
                                    <span class="block text-xs text-gray-500">Interviewer: <strong>{{ $interview->interviewer->name ?? 'Unassigned' }}</strong> &bull; Location: <span class="font-mono">{{ $interview->location_or_link }}</span></span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <x-badge :variant="match($interview->status) {
                                        'Completed' => 'success',
                                        'Scheduled' => 'info',
                                        'Cancelled' => 'danger',
                                        default     => 'gray'
                                    }" size="xs">
                                        {{ $interview->status }}
                                    </x-badge>
                                    @if($interview->rating)
                                        <span class="text-amber-500 font-bold text-xs">★ {{ $interview->rating }}/5</span>
                                    @endif
                                </div>
                            </div>

                            @if($interview->feedback)
                                <div class="mt-3 p-3 bg-white dark:bg-gray-900 rounded-lg border border-gray-200/60 dark:border-gray-750 text-xs text-gray-700 dark:text-gray-300 italic">
                                    "{{ $interview->feedback }}"
                                </div>
                            @endif

                            <!-- Update status & feedback button -->
                            <div class="mt-3 pt-2 border-t border-gray-200/60 dark:border-gray-700 flex justify-end">
                                <button @click="$dispatch('open-modal', 'edit-interview-modal-{{ $interview->id }}')" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">
                                    Record Feedback & Status &rarr;
                                </button>
                            </div>

                            <!-- Edit Interview Modal -->
                            <x-modal name="edit-interview-modal-{{ $interview->id }}" maxWidth="sm">
                                <form method="POST" action="{{ route('recruitment.interviews.update', $interview) }}" class="p-6 text-left">
                                    @csrf
                                    @method('PUT')
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Interview Feedback & Status</h3>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Interview Status</label>
                                            <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                                <option value="Scheduled" {{ $interview->status === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                                <option value="Completed" {{ $interview->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="Cancelled" {{ $interview->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Interviewer Rating (1 to 5 Stars)</label>
                                            <select name="rating" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-bold px-3 py-1.5 text-amber-500">
                                                <option value="">-- No Rating --</option>
                                                @for($r = 5; $r >= 1; $r--)
                                                    <option value="{{ $r }}" {{ $interview->rating == $r ? 'selected' : '' }}>{{ str_repeat('★', $r) }} ({{ $r }} Stars)</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Interviewer Feedback</label>
                                            <textarea name="feedback" rows="4" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-3 py-2 text-gray-900 dark:text-white" placeholder="Summarize technical strength, cultural fit, communication skills...">{{ old('feedback', $interview->feedback) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex justify-end space-x-3">
                                        <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                        <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700">Save Feedback</x-button>
                                    </div>
                                </form>
                            </x-modal>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-gray-400 italic">No interviews scheduled yet. Click "+ Schedule Interview" above to set one up.</div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <!-- Schedule Interview Modal -->
    <x-modal name="schedule-interview-modal" maxWidth="sm">
        <form method="POST" action="{{ route('recruitment.applications.interviews.store', $application) }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Schedule Candidate Interview</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Scheduling an interview will automatically transition this candidate to the 'Interview' pipeline stage.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assign Interviewer *</label>
                    <select name="interviewer_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                        <option value="">-- Select HR / Manager --</option>
                        @foreach($interviewers as $usr)
                            <option value="{{ $usr->id }}" {{ Auth::id() == $usr->id ? 'selected' : '' }}>{{ $usr->name }} ({{ $usr->email }})</option>
                        @endforeach
                    </select>
                </div>

                <x-input label="Date & Time *" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', date('Y-m-d\TH:i', strtotime('+2 days 10:00'))) }}" required />

                <x-input label="Location / Video Call Link *" name="location_or_link" value="{{ old('location_or_link', 'Google Meet / Online') }}" required placeholder="e.g. Google Meet link or Room 302" />
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">Schedule Session</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
