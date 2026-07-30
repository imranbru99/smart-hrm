<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="h-16 w-16 rounded-2xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-pink-500 text-white font-extrabold text-2xl flex items-center justify-center shadow-md shrink-0">
                    {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                </div>
                <div>
                    <div class="flex items-center space-x-2.5">
                        <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight">
                            {{ $employee->full_name }}
                        </h2>
                        <span class="text-sm font-mono font-bold text-gray-400">({{ $employee->employee_code }})</span>
                        <x-badge :variant="match($employee->employment_status) {
                            'Confirmed' => 'success',
                            'Probation' => 'info',
                            'Resigned'  => 'warning',
                            'Terminated'=> 'danger',
                            default     => 'gray'
                        }" size="sm">
                            {{ $employee->employment_status }}
                        </x-badge>
                    </div>
                    <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400 mt-0.5 flex items-center gap-2">
                        <span>{{ $employee->designation->name ?? 'No Designation' }}</span>
                        <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                        <span class="text-gray-600 dark:text-gray-300">{{ $employee->department->name ?? 'No Department' }}</span>
                        <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                        <span class="text-gray-500 dark:text-gray-400">{{ $employee->branch->name ?? 'No Branch' }}</span>
                    </p>
                </div>
            </div>

            @can('manage employees')
                <div class="flex items-center space-x-2">
                    <a href="{{ route('employees.edit', $employee) }}">
                        <x-button variant="primary" size="sm">
                            <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            Edit Profile
                        </x-button>
                    </a>
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Archive / soft-delete this employee record?');">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" size="sm">Archive</x-button>
                    </form>
                </div>
            @endcan
        </div>
    </x-slot>

    <div x-data="{ tab: '{{ request('tab', 'overview') }}' }">
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-700 mb-6 overflow-x-auto">
            <nav class="-mb-px flex space-x-8 min-w-max">
                <button @click="tab = 'overview'"
                        :class="tab === 'overview' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    Overview & Timeline
                </button>

                <button @click="tab = 'personal'"
                        :class="tab === 'personal' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Personal & Contact
                </button>

                <button @click="tab = 'bank'"
                        :class="tab === 'bank' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                    Bank & Tax
                </button>

                <button @click="tab = 'documents'"
                        :class="tab === 'documents' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Documents & Files ({{ $employee->documents->count() }})
                </button>

                @if($employee->directReports->count() > 0 || auth()->user()->can('manage employees'))
                    <button @click="tab = 'team'"
                            :class="tab === 'team' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                            class="pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        Direct Reports ({{ $employee->directReports->count() }})
                    </button>
                @endif
            </nav>
        </div>

        <!-- TAB 1: OVERVIEW -->
        <div x-show="tab === 'overview'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Timeline & Key Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Employment Timeline -->
                <x-card>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Employment Timeline & Milestones</h3>
                    <div class="relative pl-6 border-l-2 border-indigo-200 dark:border-indigo-800 space-y-6">
                        <div class="relative">
                            <span class="absolute -left-[31px] top-0.5 h-4 w-4 rounded-full bg-indigo-600 ring-4 ring-white dark:ring-gray-800"></span>
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white">Joined Company</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $employee->date_of_joining ? $employee->date_of_joining->format('M d, Y') : 'N/A' }} ({{ $employee->date_of_joining ? $employee->date_of_joining->diffForHumans() : '' }})</p>
                        </div>

                        @if($employee->date_of_confirmation)
                            <div class="relative">
                                <span class="absolute -left-[31px] top-0.5 h-4 w-4 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-gray-800"></span>
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">Probation Completed / Confirmed</h4>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $employee->date_of_confirmation->format('M d, Y') }}</p>
                            </div>
                        @endif

                        @if($employee->date_of_exit)
                            <div class="relative">
                                <span class="absolute -left-[31px] top-0.5 h-4 w-4 rounded-full bg-rose-500 ring-4 ring-white dark:ring-gray-800"></span>
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">Employment Ended ({{ $employee->employment_status }})</h4>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $employee->date_of_exit->format('M d, Y') }}</p>
                            </div>
                        @endif
                    </div>
                </x-card>

                <!-- Quick Attendance & Leave Overview Widget placeholder -->
                <x-card class="bg-gradient-to-br from-indigo-500/5 to-purple-500/5 border-indigo-100 dark:border-indigo-900/40">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Attendance & Leave Status</h3>
                        <span class="text-xs text-indigo-600 dark:text-indigo-400 font-semibold">Live Integration</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-center">
                        <div class="p-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-gray-400">Current Status</p>
                            <p class="text-sm font-bold text-emerald-600 mt-1">Checked In (9:02 AM)</p>
                        </div>
                        <div class="p-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-gray-400">Annual Leave Balance</p>
                            <p class="text-sm font-bold text-indigo-600 mt-1">14 Days</p>
                        </div>
                        <div class="p-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 col-span-2 sm:col-span-1">
                            <p class="text-xs text-gray-400">Sick Leave Balance</p>
                            <p class="text-sm font-bold text-violet-600 mt-1">8 Days</p>
                        </div>
                    </div>
                </x-card>
            </div>

            <!-- Right 1 Col: Reporting & Emergency Card -->
            <div class="space-y-6">
                <x-card>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-3 uppercase tracking-wider text-gray-500">Reporting Structure</h3>
                    @if($employee->manager)
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-900 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 font-bold text-sm flex items-center justify-center">
                                {{ substr($employee->manager->first_name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('employees.show', $employee->manager) }}" class="text-sm font-bold text-gray-900 dark:text-white hover:text-indigo-600 truncate block">
                                    {{ $employee->manager->full_name }}
                                </a>
                                <p class="text-xs text-gray-500 truncate">{{ $employee->manager->designation->name ?? 'Manager' }}</p>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">No supervisor assigned. Top level reports.</p>
                    @endif
                </x-card>

                <x-card>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-3 uppercase tracking-wider text-gray-500">Emergency Contact</h3>
                    @if($employee->emergency_contact_name)
                        <div class="space-y-2 text-xs">
                            <div>
                                <span class="text-gray-400 block">Contact Name:</span>
                                <span class="font-bold text-gray-900 dark:text-white text-sm">{{ $employee->emergency_contact_name }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Relationship:</span>
                                <span class="font-medium text-gray-700 dark:text-gray-300">{{ $employee->emergency_contact_relation ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Emergency Phone:</span>
                                <span class="font-mono font-bold text-rose-600 dark:text-rose-400">{{ $employee->emergency_contact_phone ?? 'N/A' }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">No emergency contact recorded.</p>
                    @endif
                </x-card>
            </div>
        </div>

        <!-- TAB 2: PERSONAL & CONTACT -->
        <div x-show="tab === 'personal'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-card>
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700/60 pb-2">Personal Details</h3>
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Full Name:</dt>
                        <dd class="font-bold text-gray-900 dark:text-white">{{ $employee->full_name }}</dd>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Gender:</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300">{{ $employee->gender }}</dd>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Date of Birth:</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300">{{ $employee->date_of_birth ? $employee->date_of_birth->format('F d, Y') : 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Marital Status:</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300">{{ $employee->marital_status ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between py-1">
                        <dt class="text-gray-400">System Login Account:</dt>
                        <dd class="font-medium text-indigo-600 dark:text-indigo-400">{{ $employee->user->email ?? 'Not Linked' }}</dd>
                    </div>
                </dl>
            </x-card>

            <x-card>
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700/60 pb-2">Contact & Addresses</h3>
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Work Phone:</dt>
                        <dd class="font-mono font-medium text-gray-900 dark:text-white">{{ $employee->work_phone ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Personal Phone:</dt>
                        <dd class="font-mono font-medium text-gray-900 dark:text-white">{{ $employee->personal_phone ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400">Personal Email:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">{{ $employee->personal_email ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-2 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400 mb-1">Current Residential Address:</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $employee->current_address ?: 'No address specified' }}</dd>
                    </div>
                    <div class="py-2">
                        <dt class="text-gray-400 mb-1">Permanent Address:</dt>
                        <dd class="font-medium text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $employee->permanent_address ?: 'Same as current' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        <!-- TAB 3: BANK & TAX -->
        <div x-show="tab === 'bank'" x-cloak>
            <x-card class="max-w-2xl mx-auto">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700/60 pb-2">Bank & Tax Account Information</h3>
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400 text-xs uppercase tracking-wider">Bank Name:</dt>
                        <dd class="font-bold text-gray-900 dark:text-white">{{ $employee->bank_name ?? 'Not Recorded' }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400 text-xs uppercase tracking-wider">Account Title:</dt>
                        <dd class="font-bold text-gray-900 dark:text-white">{{ $employee->bank_account_title ?? 'Not Recorded' }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400 text-xs uppercase tracking-wider">Account Number:</dt>
                        <dd class="font-mono font-bold text-indigo-600 dark:text-indigo-400">{{ $employee->bank_account_number ?? 'Not Recorded' }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-50 dark:border-gray-800">
                        <dt class="text-gray-400 text-xs uppercase tracking-wider">IBAN / Routing / IFSC:</dt>
                        <dd class="font-mono font-bold text-gray-900 dark:text-white">{{ $employee->bank_iban_ifsc ?? 'Not Recorded' }}</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-gray-400 text-xs uppercase tracking-wider">Tax ID / TIN / SSN:</dt>
                        <dd class="font-mono font-bold text-rose-600 dark:text-rose-400">{{ $employee->tax_id_number ?? 'Not Recorded' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        <!-- TAB 4: DOCUMENTS -->
        <div x-show="tab === 'documents'" x-cloak class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Uploaded Documents & Records</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Contracts, ID proofs, academic certificates, and verification files.</p>
                </div>
                @can('manage employees')
                    <x-button @click="$dispatch('open-modal', 'upload-doc-modal')" variant="primary" size="sm">
                        + Upload Document
                    </x-button>
                @endcan
            </div>

            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Document Title</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">File Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Uploaded Date</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Expiry Date</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Verification</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse($employee->documents as $doc)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white">
                                    {{ $doc->title }}
                                    @if($doc->notes)
                                        <p class="text-xs font-normal text-gray-400">{{ $doc->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap uppercase text-xs font-mono font-bold text-indigo-600">
                                    {{ $doc->file_type }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    {{ $doc->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs">
                                    @if($doc->expiry_date)
                                        <span class="{{ $doc->expiry_date->isPast() ? 'text-rose-600 font-bold' : 'text-gray-700 dark:text-gray-300' }}">
                                            {{ $doc->expiry_date->format('M d, Y') }}
                                            @if($doc->expiry_date->isPast()) (Expired) @endif
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic">No Expiry</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge :variant="$doc->is_verified ? 'success' : 'warning'" size="xs">
                                        {{ $doc->is_verified ? 'Verified' : 'Pending' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">View / Download</a>
                                    @can('manage employees')
                                        <form method="POST" action="{{ route('employees.documents.destroy', [$employee, $doc]) }}" class="inline-block" onsubmit="return confirm('Delete this document?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No documents uploaded for this employee yet.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
        </div>

        <!-- TAB 5: TEAM / DIRECT REPORTS -->
        @if($employee->directReports->count() > 0 || auth()->user()->can('manage employees'))
            <div x-show="tab === 'team'" x-cloak class="space-y-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Direct Reports ({{ $employee->directReports->count() }})</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($employee->directReports as $report)
                        <x-card class="flex items-center space-x-3 hover:shadow-md transition-shadow">
                            <div class="h-10 w-10 rounded-xl bg-indigo-600 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                {{ substr($report->first_name, 0, 1) }}{{ substr($report->last_name, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('employees.show', $report) }}" class="font-bold text-gray-900 dark:text-white hover:text-indigo-600 truncate block text-sm">
                                    {{ $report->full_name }}
                                </a>
                                <p class="text-xs text-gray-500 truncate">{{ $report->designation->name ?? 'No Designation' }}</p>
                                <span class="text-[10px] font-mono text-gray-400">{{ $report->employee_code }}</span>
                            </div>
                        </x-card>
                    @empty
                        <div class="col-span-full py-8 text-center text-gray-500">This employee does not currently supervise any direct reports.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    <!-- Upload Document Modal -->
    <x-modal name="upload-doc-modal" maxWidth="md">
        <form method="POST" action="{{ route('employees.documents.store', $employee) }}" enctype="multipart/form-data" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Upload Employee Document</h3>
            <div class="space-y-4">
                <x-input label="Document Title *" name="title" required placeholder="e.g. Employment Contract, National ID, Degree Certificate" />
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select File (PDF, JPG, PNG, DOCX) *</label>
                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-200">
                </div>
                <x-input label="Expiry Date (Optional)" type="date" name="expiry_date" />
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes / Remarks</label>
                    <textarea name="notes" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Optional notes..."></textarea>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary">Upload Document</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
