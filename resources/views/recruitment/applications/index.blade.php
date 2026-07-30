<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-pink-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    ATS Candidate Pipeline & Applications
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Manage recruitment pipeline stages from initial screening to interview and hiring.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('recruitment.postings.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    &larr; Job Postings
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Main Container with Alpine Tabs -->
    <div x-data="{ viewMode: 'kanban' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 dark:border-gray-700 mb-6 gap-4">
            <!-- Tab switch buttons -->
            <nav class="-mb-px flex space-x-8">
                <button @click="viewMode = 'kanban'"
                        :class="viewMode === 'kanban' ? 'border-pink-500 text-pink-600 dark:text-pink-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-3 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2z" /></svg>
                    Kanban Pipeline View
                </button>
                <button @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'border-pink-500 text-pink-600 dark:text-pink-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-3 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                    Table Archive & Filters
                </button>
            </nav>

            <!-- Filter form for Table View -->
            <form x-show="viewMode === 'table'" method="GET" action="{{ route('recruitment.applications.index') }}" class="flex items-center space-x-2 pb-2">
                <select name="job_posting_id" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-2.5 py-1 text-gray-900 dark:text-white">
                    <option value="">All Job Postings</option>
                    @foreach($postings as $jp)
                        <option value="{{ $jp->id }}" {{ request('job_posting_id') == $jp->id ? 'selected' : '' }}>{{ $jp->title }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-xs px-2.5 py-1 text-gray-900 dark:text-white">
                    <option value="">All Stages</option>
                    @foreach($stages as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                @if(request()->hasAny(['job_posting_id', 'status']))
                    <a href="{{ route('recruitment.applications.index') }}" class="text-xs text-gray-400 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <!-- TAB 1: KANBAN BOARD -->
        <div x-show="viewMode === 'kanban'" class="overflow-x-auto pb-6">
            <div class="flex space-x-4 min-w-[1300px]">
                @foreach($stages as $stage)
                    @php
                        // Filter applications for this stage
                        $stageApps = $applications->where('status', $stage);
                        $headerColor = match($stage) {
                            'Applied'   => 'bg-gray-500',
                            'Screening' => 'bg-amber-500',
                            'Interview' => 'bg-purple-600',
                            'Offered'   => 'bg-indigo-600',
                            'Hired'     => 'bg-emerald-600',
                            'Rejected'  => 'bg-rose-600',
                            default     => 'bg-gray-500'
                        };
                    @endphp
                    <div class="w-72 bg-gray-100 dark:bg-gray-800/80 rounded-2xl flex flex-col max-h-[750px] border border-gray-200 dark:border-gray-750 shrink-0 shadow-sm">
                        <!-- Column Header -->
                        <div class="p-3.5 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $headerColor }}"></span>
                                <h3 class="font-bold text-xs uppercase tracking-wider text-gray-700 dark:text-gray-200">{{ $stage }}</h3>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-extrabold text-xs shadow-sm">
                                {{ $stageCounts[$stage] ?? 0 }}
                            </span>
                        </div>

                        <!-- Cards Container -->
                        <div class="p-3 overflow-y-auto flex-1 space-y-3">
                            @forelse($stageApps as $app)
                                <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200/80 dark:border-gray-750 shadow-sm hover:shadow-md transition-shadow relative group">
                                    <div class="flex items-start justify-between mb-2">
                                        <a href="{{ route('recruitment.applications.show', $app) }}" class="font-extrabold text-sm text-gray-900 dark:text-white hover:text-pink-600 transition-colors">
                                            {{ $app->full_name }}
                                        </a>
                                        @if($app->rating)
                                            <span class="flex items-center text-amber-500 font-bold text-xs" title="Rating: {{ $app->rating }}/5">
                                                ★ {{ $app->rating }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs font-semibold text-pink-600 dark:text-pink-400 mb-2 line-clamp-1">
                                        {{ $app->jobPosting->title }}
                                    </p>

                                    <div class="text-[11px] text-gray-500 dark:text-gray-400 space-y-1 font-mono mb-3">
                                        <div class="truncate">&✉ {{ $app->email }}</div>
                                        <div>&📞 {{ $app->phone }}</div>
                                        @if($app->interviews->count() > 0)
                                            <div class="text-purple-600 dark:text-purple-400 font-bold">
                                                📅 {{ $app->interviews->count() }} Interview(s)
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Footer actions inside card -->
                                    <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-xs">
                                        <span class="text-[10px] text-gray-400">{{ $app->created_at->format('M d') }}</span>
                                        <a href="{{ route('recruitment.applications.show', $app) }}" class="font-bold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">View Profile &rarr;</a>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-xs text-gray-400 italic">No candidates in {{ $stage }} stage.</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 2: TABLE VIEW -->
        <div x-show="viewMode === 'table'" x-cloak class="space-y-4">
            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Candidate Name</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Applied Position</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact Info</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Stage</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Applied Date</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse($applications as $app)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-xl bg-pink-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ substr($app->first_name, 0, 1) }}{{ substr($app->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('recruitment.applications.show', $app) }}" class="font-bold text-gray-900 dark:text-white hover:text-pink-600 text-sm block">
                                                {{ $app->full_name }}
                                            </a>
                                            @if($app->linkedin_url)
                                                <a href="{{ $app->linkedin_url }}" target="_blank" class="text-[10px] text-blue-600 hover:underline">LinkedIn &nearr;</a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-800 dark:text-gray-200 text-sm">
                                    {{ $app->jobPosting->title }}
                                    <span class="block text-[11px] font-normal text-gray-400">{{ $app->jobPosting->department->name ?? 'General' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600 dark:text-gray-400 font-mono">
                                    {{ $app->email }}<br>
                                    {{ $app->phone }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-amber-500">
                                    {{ $app->rating ? str_repeat('★', $app->rating) : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <x-badge :variant="match($app->status) {
                                        'Hired'     => 'success',
                                        'Offered'   => 'info',
                                        'Interview' => 'warning',
                                        'Rejected'  => 'danger',
                                        default     => 'gray'
                                    }" size="xs">
                                        {{ $app->status }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-mono">
                                    {{ $app->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    <a href="{{ route('recruitment.applications.show', $app) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-bold text-xs">Manage Candidate</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">No applications found in the pipeline.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
            <div class="mt-4">{{ $applications->links() }}</div>
        </div>
    </div>
</x-app-layout>
