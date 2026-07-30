<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('performance.reviews.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    360 Appraisal Scorecard &mdash; {{ $review->employee->full_name }}
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Review Cycle: <strong class="text-amber-600 dark:text-amber-400">{{ $review->appraisalCycle->title }}</strong> &bull; Period: {{ $review->appraisalCycle->start_date->format('M d, Y') }} to {{ $review->appraisalCycle->end_date->format('M d, Y') }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="window.print()" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    🖨 Print Scorecard
                </button>
                <x-badge :variant="match($review->status) {
                    'Acknowledged', 'Completed' => 'success',
                    'Manager Review Pending'    => 'info',
                    'Self Review Pending'       => 'warning',
                    default                     => 'gray'
                }" size="sm">
                    Status: {{ $review->status }}
                </x-badge>
            </div>
        </div>
    </x-slot>

    <!-- Scorecard Main Container -->
    <div class="max-w-5xl mx-auto space-y-8 print:space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-200 text-sm font-semibold flex items-center justify-between">
                <span>✓ {{ session('success') }}</span>
            </div>
        @endif

        <!-- Employee Info Summary Card -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 shadow-sm grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="block text-gray-400 font-bold uppercase">Employee Name</span>
                <span class="font-extrabold text-gray-900 dark:text-white text-sm mt-0.5 block">{{ $review->employee->full_name }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Department & Designation</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200 text-sm mt-0.5 block">{{ $review->employee->department->name ?? 'N/A' }} &bull; {{ $review->employee->designation->name ?? 'Staff' }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Evaluating Manager</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200 text-sm mt-0.5 block">{{ $review->reviewer->name ?? 'Pending Assignment' }}</span>
            </div>
            <div>
                <span class="block text-gray-400 font-bold uppercase">Final Weighted Score</span>
                <span class="font-extrabold text-amber-600 dark:text-amber-400 font-mono text-base mt-0.5 block">{{ $review->final_score ? number_format($review->final_score, 2) . ' / 5.00' : 'In Progress' }}</span>
            </div>
        </div>

        <!-- SECTION 1: Linked KPIs & Objectives -->
        <x-card>
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-4">
                <h3 class="font-extrabold text-base text-gray-900 dark:text-white flex items-center gap-2">
                    🎯 Section 1: Assigned KPIs & OKRs Performance
                </h3>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-200 font-extrabold text-xs">
                    {{ $goals->count() }} Objectives
                </span>
            </div>

            @if($goals->count() > 0)
                <div class="space-y-4">
                    @foreach($goals as $goal)
                        <div class="p-4 rounded-xl border border-gray-200/80 dark:border-gray-800 bg-gray-50/60 dark:bg-gray-800/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 rounded text-[10px] font-extrabold uppercase">{{ $goal->category }}</span>
                                    <span class="text-xs font-mono font-bold text-amber-600 dark:text-amber-400">{{ $goal->weightage }}% Weightage</span>
                                </div>
                                <h4 class="font-bold text-sm text-gray-900 dark:text-white">{{ $goal->title }}</h4>
                                @if($goal->description)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $goal->description }}</p>
                                @endif
                            </div>

                            <div class="flex items-center space-x-6 shrink-0 text-xs font-mono">
                                <div class="text-right">
                                    <span class="text-gray-400 block text-[10px]">Target vs Actual</span>
                                    <strong>{{ $goal->target_value ?? '100%' }}</strong> &rarr; <strong class="text-indigo-600 dark:text-indigo-400">{{ $goal->current_value ?? '0%' }}</strong>
                                </div>
                                <x-badge :variant="match($goal->status) {
                                    'Completed', 'Exceeded' => 'success',
                                    'In Progress'           => 'info',
                                    'Missed'                => 'danger',
                                    default                 => 'gray'
                                }" size="xs">
                                    {{ $goal->status }}
                                </x-badge>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-xs text-gray-400 italic">No specific KPIs or OKRs linked to this review period. General evaluation will apply.</div>
            @endif
        </x-card>

        <!-- SECTION 2: Employee Self-Evaluation -->
        <x-card class="border-t-4 border-t-indigo-500">
            <h3 class="font-extrabold text-base text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex items-center justify-between">
                <span>📝 Section 2: Employee Self-Evaluation</span>
                @if($review->self_rating)
                    <span class="text-amber-500 font-mono text-sm font-bold">{{ str_repeat('★', $review->self_rating) }} ({{ $review->self_rating }} / 5)</span>
                @endif
            </h3>

            @if(Auth::user()->id == $review->employee->user_id && in_array($review->status, ['Self Review Pending', 'Manager Review Pending']))
                <!-- Editable form for the employee -->
                <form method="POST" action="{{ route('performance.reviews.updateSelfReview', $review) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Self Rating (1 to 5 Stars) *</label>
                        <select name="self_rating" required class="w-full sm:w-64 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-bold px-3 py-2 text-amber-500">
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ $review->self_rating == $r ? 'selected' : '' }}>{{ str_repeat('★', $r) }} ({{ $r }} Stars)</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Self Commentary & Achievements Summary *</label>
                        <textarea name="self_comment" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-sm px-4 py-3 text-gray-900 dark:text-white" placeholder="Summarize your major milestones, challenges overcome, and areas where you exceeded expectations during this period...">{{ old('self_comment', $review->self_comment) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">
                            Submit Self-Evaluation &rarr;
                        </x-button>
                    </div>
                </form>
            @else
                <!-- Static Display -->
                <div class="space-y-3 text-sm">
                    @if($review->self_comment)
                        <div class="p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-gray-200/60 dark:border-gray-750 text-gray-700 dark:text-gray-300 italic whitespace-pre-wrap leading-relaxed">
                            "{{ $review->self_comment }}"
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">Self-evaluation has not been submitted by the employee yet.</p>
                    @endif
                </div>
            @endif
        </x-card>

        <!-- SECTION 3: Manager Appraisal & Final Score -->
        <x-card class="border-t-4 border-t-amber-500">
            <h3 class="font-extrabold text-base text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-4 flex items-center justify-between">
                <span>⭐ Section 3: Manager Evaluation & Final Scorecard</span>
                @if($review->reviewer_rating)
                    <span class="text-amber-500 font-mono text-sm font-bold">{{ str_repeat('★', $review->reviewer_rating) }} ({{ $review->reviewer_rating }} / 5)</span>
                @endif
            </h3>

            @if(Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager']) && $review->status !== 'Acknowledged')
                <!-- Manager Evaluation Form -->
                <form method="POST" action="{{ route('performance.reviews.updateManagerReview', $review) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Manager Rating (1 to 5 Stars) *</label>
                            <select name="reviewer_rating" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-bold px-3 py-2 text-amber-500">
                                @for($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}" {{ $review->reviewer_rating == $r ? 'selected' : '' }}>{{ str_repeat('★', $r) }} ({{ $r }} Stars)</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Final Weighted Overall Score (1.00 to 5.00) *</label>
                            <input type="number" step="0.01" min="1.00" max="5.00" name="final_score" value="{{ old('final_score', $review->final_score ?? $review->self_rating ?? '4.00') }}" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-mono font-bold px-3 py-2 text-amber-600 dark:text-amber-400">
                            <span class="text-[10px] text-gray-400 mt-0.5 block">Factor in goal attainment, self-review, and team contributions.</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Manager Commentary & Development Feedback *</label>
                        <textarea name="reviewer_comment" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-sm px-4 py-3 text-gray-900 dark:text-white" placeholder="Provide constructive feedback, praise exceptional performance, and outline next growth objectives...">{{ old('reviewer_comment', $review->reviewer_comment) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-8 py-3 text-sm">
                            Finalize Manager Appraisal Scorecard &rarr;
                        </x-button>
                    </div>
                </form>
            @else
                <!-- Static Manager Display -->
                <div class="space-y-4 text-sm">
                    @if($review->reviewer_comment)
                        <div class="p-4 bg-amber-50/50 dark:bg-amber-950/20 rounded-xl border border-amber-200/60 dark:border-amber-800/40 text-gray-800 dark:text-gray-200 italic whitespace-pre-wrap leading-relaxed">
                            "{{ $review->reviewer_comment }}"
                        </div>
                        <div class="flex items-center justify-between text-xs font-mono text-gray-500 pt-2 border-t border-gray-100 dark:border-gray-800">
                            <span>Evaluated by: <strong>{{ $review->reviewer->name ?? 'HR Admin' }}</strong></span>
                            <span>Final Rating: <strong class="text-amber-600 text-sm">{{ number_format($review->final_score, 2) }} / 5.00</strong></span>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">Manager appraisal pending evaluation.</p>
                    @endif
                </div>
            @endif
        </x-card>

        <!-- SECTION 4: Final Sign-off / Acknowledgement Banner -->
        @if($review->status === 'Completed' && Auth::user()->id == $review->employee->user_id)
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-200">Official Sign-Off Required</span>
                    <h3 class="text-xl font-extrabold mt-0.5">Your appraisal review is ready for acknowledgement</h3>
                    <p class="text-xs text-emerald-100 mt-1 font-light">By clicking acknowledge, you confirm that you have reviewed your appraisal results and discussed feedback with your manager.</p>
                </div>
                <form method="POST" action="{{ route('performance.reviews.acknowledge', $review) }}" class="shrink-0">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="px-6 py-3 bg-white text-emerald-900 hover:bg-emerald-50 font-extrabold text-sm rounded-xl shadow-lg transition-all">
                        ✓ I Acknowledge Review Results
                    </button>
                </form>
            </div>
        @elseif($review->status === 'Acknowledged')
            <div class="bg-emerald-50 dark:bg-emerald-900/30 rounded-2xl p-6 border border-emerald-200 dark:border-emerald-800 text-center space-y-1">
                <span class="inline-block px-3 py-1 bg-emerald-600 text-white font-extrabold text-xs uppercase tracking-wider rounded-full mb-1">
                    ✓ Official Appraisal Complete
                </span>
                <p class="text-sm font-bold text-emerald-900 dark:text-emerald-100">This performance review scorecard has been formally completed and acknowledged by the employee.</p>
                <p class="text-xs text-emerald-700 dark:text-emerald-300 font-mono">Last updated on {{ $review->updated_at->format('M d, Y @ h:i A') }}</p>
            </div>
        @endif
    </div>
</x-app-layout>
