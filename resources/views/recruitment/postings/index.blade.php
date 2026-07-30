<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="h-6 w-6 text-pink-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    Job Postings & Vacancy Management
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Publish job requisitions to the public career portal and track applicant counts.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('careers.index') }}" target="_blank" class="inline-flex items-center px-3 py-1.5 border border-purple-500 text-purple-600 dark:text-purple-400 rounded-lg text-xs font-bold hover:bg-purple-50 dark:hover:bg-purple-950/30 transition-colors shadow-sm">
                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    Public Career Portal &nearr;
                </a>
                <a href="{{ route('recruitment.applications.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    ATS Candidate Pipeline &rarr;
                </a>
                <x-button @click="$dispatch('open-modal', 'create-posting-modal')" variant="primary" size="sm" class="bg-pink-600 hover:bg-pink-700">
                    + Create Job Posting
                </x-button>
            </div>
        </div>
    </x-slot>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Job Title & Dept</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Location & Type</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Vacancies</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Applicants</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Closing Date</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($postings as $job)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('careers.show', $job) }}" target="_blank" class="font-bold text-gray-900 dark:text-white hover:text-pink-600 text-sm block flex items-center gap-1">
                                {{ $job->title }}
                                <svg class="h-3 w-3 text-gray-400 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                            <span class="text-[11px] text-gray-400 font-mono">{{ $job->department->name ?? 'General' }} &bull; {{ $job->designation->name ?? 'Staff' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs font-medium text-gray-700 dark:text-gray-300">
                            {{ $job->location }}<br>
                            <span class="inline-block mt-0.5 px-2 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 rounded font-bold text-[10px]">{{ $job->employment_type }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-mono font-bold text-sm text-gray-800 dark:text-gray-200">
                            {{ $job->vacancies }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <a href="{{ route('recruitment.applications.index', ['job_posting_id' => $job->id]) }}" class="inline-flex items-center px-2.5 py-1 rounded-full bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 font-extrabold text-xs hover:bg-pink-100 transition-colors">
                                {{ $job->applications_count }} Candidates &rarr;
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                            {{ $job->closing_date ? $job->closing_date->format('M d, Y') : 'No Limit' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="match($job->status) {
                                'Open'   => 'success',
                                'Closed' => 'danger',
                                'Draft'  => 'warning',
                                default  => 'gray'
                            }" size="xs">
                                {{ $job->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <button @click="$dispatch('open-modal', 'edit-posting-modal-{{ $job->id }}')" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">Edit</button>
                            @if($job->applications_count == 0)
                                <form method="POST" action="{{ route('recruitment.postings.destroy', $job) }}" class="inline-block" onsubmit="return confirm('Delete this job posting?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <x-modal name="edit-posting-modal-{{ $job->id }}" maxWidth="lg">
                        <form method="POST" action="{{ route('recruitment.postings.update', $job) }}" class="p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Job Posting</h3>

                            <div class="space-y-4">
                                <x-input label="Job Title *" name="title" value="{{ old('title', $job->title) }}" required />

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                                        <select name="department_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            <option value="">-- No Department --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ old('department_id', $job->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Designation</label>
                                        <select name="designation_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            <option value="">-- No Designation --</option>
                                            @foreach($designations as $desig)
                                                <option value="{{ $desig->id }}" {{ old('designation_id', $job->designation_id) == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <x-input label="Location *" name="location" value="{{ old('location', $job->location) }}" required />
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Type *</label>
                                        <select name="employment_type" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            @foreach(['Full-time', 'Part-time', 'Contract', 'Internship'] as $type)
                                                <option value="{{ $type }}" {{ old('employment_type', $job->employment_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input label="Vacancies *" type="number" name="vacancies" value="{{ old('vacancies', $job->vacancies) }}" required min="1" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <x-input label="Salary Range (Optional)" name="salary_range" value="{{ old('salary_range', $job->salary_range) }}" placeholder="e.g. $80k - $100k / year" />
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                        <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            <option value="Open" {{ old('status', $job->status) === 'Open' ? 'selected' : '' }}>Open (Publicly Visible)</option>
                                            <option value="Closed" {{ old('status', $job->status) === 'Closed' ? 'selected' : '' }}>Closed (No New Applications)</option>
                                            <option value="Draft" {{ old('status', $job->status) === 'Draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Description & Responsibilities *</label>
                                    <textarea name="description" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">{{ old('description', $job->description) }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Requirements & Qualifications</label>
                                    <textarea name="requirements" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">{{ old('requirements', $job->requirements) }}</textarea>
                                </div>

                                <x-input label="Application Closing Date (Optional)" type="date" name="closing_date" value="{{ old('closing_date', $job->closing_date?->format('Y-m-d')) }}" />
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                <x-button type="submit" variant="primary" class="bg-pink-600 hover:bg-pink-700">Update Posting</x-button>
                            </div>
                        </form>
                    </x-modal>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">No job postings created. Click "+ Create Job Posting" to open requisitions.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $postings->links() }}</div>

    <!-- Create Posting Modal -->
    <x-modal name="create-posting-modal" maxWidth="lg">
        <form method="POST" action="{{ route('recruitment.postings.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create Job Posting</h3>

            <div class="space-y-4">
                <x-input label="Job Title *" name="title" value="{{ old('title') }}" required placeholder="e.g. Senior Laravel Engineer, HR Manager" />

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                        <select name="department_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="">-- No Department --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Designation</label>
                        <select name="designation_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="">-- No Designation --</option>
                            @foreach($designations as $desig)
                                <option value="{{ $desig->id }}" {{ old('designation_id') == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <x-input label="Location *" name="location" value="{{ old('location', 'On-site / Headquarters') }}" required />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Type *</label>
                        <select name="employment_type" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Contract">Contract</option>
                            <option value="Internship">Internship</option>
                        </select>
                    </div>
                    <x-input label="Vacancies *" type="number" name="vacancies" value="{{ old('vacancies', '1') }}" required min="1" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Salary Range (Optional)" name="salary_range" value="{{ old('salary_range') }}" placeholder="e.g. $80k - $100k / year" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                        <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="Open">Open (Publicly Visible)</option>
                            <option value="Draft">Draft (Hidden)</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Description & Responsibilities *</label>
                    <textarea name="description" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white" placeholder="Outline primary responsibilities and daily tasks...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Requirements & Qualifications</label>
                    <textarea name="requirements" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white" placeholder="Required experience, skills, and education...">{{ old('requirements') }}</textarea>
                </div>

                <x-input label="Application Closing Date (Optional)" type="date" name="closing_date" value="{{ old('closing_date') }}" min="{{ date('Y-m-d') }}" />
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-pink-600 hover:bg-pink-700 font-bold px-6">Publish Posting</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
