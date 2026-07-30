<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                <a href="{{ route('employees.show', $employee) }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                Edit Profile: <span class="text-indigo-600 dark:text-indigo-400">{{ $employee->full_name }}</span>
            </h2>
            <x-badge variant="info" size="sm">ID: {{ $employee->employee_code }}</x-badge>
        </div>
    </x-slot>

    <div x-data="{ tab: 'personal' }">
        <!-- Edit Tabs Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
            <nav class="-mb-px flex space-x-8">
                <button @click="tab = 'personal'"
                        :class="tab === 'personal' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors">
                    1. Personal Information
                </button>
                <button @click="tab = 'job'"
                        :class="tab === 'job' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors">
                    2. Job & Placement
                </button>
                <button @click="tab = 'contact'"
                        :class="tab === 'contact' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors">
                    3. Contact & Address
                </button>
                <button @click="tab = 'bank'"
                        :class="tab === 'bank' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-4 px-1 border-b-2 text-sm transition-colors">
                    4. Bank, Tax & Account Link
                </button>
            </nav>
        </div>

        @if($errors->any())
            <div class="max-w-4xl mx-auto mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-sm">
                <p class="font-bold mb-1">Please fix the following validation errors:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employees.update', $employee) }}" class="max-w-4xl mx-auto">
            @csrf
            @method('PUT')

            <!-- TAB 1: PERSONAL INFO -->
            <div x-show="tab === 'personal'">
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <x-input label="Employee Code *" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" required />
                        <div></div>
                        <x-input label="First Name" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required />
                        <x-input label="Last Name" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender *</label>
                            <select name="gender" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Male" {{ old('gender', $employee->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $employee->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $employee->gender) === 'Other' ? 'selected' : '' }}>Other / Non-binary</option>
                            </select>
                        </div>

                        <x-input label="Date of Birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}" />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Marital Status</label>
                            <select name="marital_status" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Single" {{ old('marital_status', $employee->marital_status) === 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ old('marital_status', $employee->marital_status) === 'Married' ? 'selected' : '' }}>Married</option>
                                <option value="Divorced" {{ old('marital_status', $employee->marital_status) === 'Divorced' ? 'selected' : '' }}>Divorced</option>
                            </select>
                        </div>

                        <div>
                            <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300 mt-6">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $employee->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="font-bold">Active Employee Status</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <x-button type="button" variant="primary" @click="tab = 'job'">Next &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- TAB 2: JOB & PLACEMENT -->
            <div x-show="tab === 'job'" x-cloak>
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Organizational Placement & Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department *</label>
                            <select name="department_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Department --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Designation Title *</label>
                            <select name="designation_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Designation --</option>
                                @foreach($designations as $desig)
                                    <option value="{{ $desig->id }}" {{ old('designation_id', $employee->designation_id) == $desig->id ? 'selected' : '' }}>{{ $desig->name }} ({{ $desig->level }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Office Branch *</label>
                            <select name="branch_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Branch --</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reporting Manager / Supervisor</label>
                            <select name="reporting_manager_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- No Direct Manager (Top Level) --</option>
                                @foreach($managers as $mgr)
                                    <option value="{{ $mgr->id }}" {{ old('reporting_manager_id', $employee->reporting_manager_id) == $mgr->id ? 'selected' : '' }}>{{ $mgr->full_name }} ({{ $mgr->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <x-input label="Date of Joining *" type="date" name="date_of_joining" value="{{ old('date_of_joining', $employee->date_of_joining?->format('Y-m-d')) }}" required />
                        <x-input label="Confirmation / Probation End Date" type="date" name="date_of_confirmation" value="{{ old('date_of_confirmation', $employee->date_of_confirmation?->format('Y-m-d')) }}" />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Status *</label>
                            <select name="employment_status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Probation" {{ old('employment_status', $employee->employment_status) === 'Probation' ? 'selected' : '' }}>Probation</option>
                                <option value="Confirmed" {{ old('employment_status', $employee->employment_status) === 'Confirmed' ? 'selected' : '' }}>Confirmed / Permanent</option>
                                <option value="Resigned" {{ old('employment_status', $employee->employment_status) === 'Resigned' ? 'selected' : '' }}>Resigned</option>
                                <option value="Terminated" {{ old('employment_status', $employee->employment_status) === 'Terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-between">
                        <x-button type="button" variant="ghost" @click="tab = 'personal'">&larr; Back</x-button>
                        <x-button type="button" variant="primary" @click="tab = 'contact'">Next &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- TAB 3: CONTACT & ADDRESS -->
            <div x-show="tab === 'contact'" x-cloak>
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Contact & Emergency Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                        <x-input label="Work Phone / Extension" name="work_phone" value="{{ old('work_phone', $employee->work_phone) }}" />
                        <x-input label="Personal Email" type="email" name="personal_email" value="{{ old('personal_email', $employee->personal_email) }}" />
                        <x-input label="Personal Phone / Mobile" name="personal_phone" value="{{ old('personal_phone', $employee->personal_phone) }}" />
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 pt-3 border-t border-gray-100 dark:border-gray-700/60">Emergency Contact</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <x-input label="Contact Name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}" />
                        <x-input label="Relationship" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $employee->emergency_contact_relation) }}" />
                        <x-input label="Emergency Phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}" />
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 pt-3 border-t border-gray-100 dark:border-gray-700/60">Addresses</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Residential Address</label>
                            <textarea name="current_address" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">{{ old('current_address', $employee->current_address) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Permanent Address</label>
                            <textarea name="permanent_address" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">{{ old('permanent_address', $employee->permanent_address) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-between">
                        <x-button type="button" variant="ghost" @click="tab = 'job'">&larr; Back</x-button>
                        <x-button type="button" variant="primary" @click="tab = 'bank'">Next &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- TAB 4: BANK, TAX & ACCOUNT LINK -->
            <div x-show="tab === 'bank'" x-cloak>
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Bank Account & Tax Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                        <x-input label="Bank Name" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" />
                        <x-input label="Account Holder Name" name="bank_account_title" value="{{ old('bank_account_title', $employee->bank_account_title) }}" />
                        <x-input label="Account Number" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" />
                        <x-input label="IBAN / Routing / IFSC Code" name="bank_iban_ifsc" value="{{ old('bank_iban_ifsc', $employee->bank_iban_ifsc) }}" />
                        <x-input label="Tax Identification Number (TIN / SSN)" name="tax_id_number" value="{{ old('tax_id_number', $employee->tax_id_number) }}" />
                    </div>

                    <div class="p-5 rounded-2xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Linked System User Account</label>
                        <select name="user_id" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="">-- No User Account Linked --</option>
                            @foreach($unlinkedUsers as $u)
                                <option value="{{ $u->id }}" {{ old('user_id', $employee->user_id) == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <x-button type="button" variant="ghost" @click="tab = 'contact'">&larr; Back</x-button>
                        <x-button type="submit" variant="primary" size="lg" class="px-8 py-3 font-bold shadow-lg shadow-indigo-500/20">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Save Changes
                        </x-button>
                    </div>
                </x-card>
            </div>
        </form>
    </div>
</x-app-layout>
