<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                <a href="{{ route('employees.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                Create New Employee Profile
            </h2>
            <x-badge variant="info" size="sm">ID: {{ $nextCode }}</x-badge>
        </div>
    </x-slot>

    <div x-data="{
        step: 1,
        createUserAccount: false,
        validateAndNext() {
            if (this.step < 4) this.step++;
        }
    }">
        <!-- Wizard Progress Bar -->
        <div class="mb-8">
            <div class="flex items-center justify-between max-w-3xl mx-auto px-4">
                <button @click="step = 1" type="button" class="flex items-center space-x-2 focus:outline-none">
                    <span class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                          :class="step >= 1 ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-200 dark:bg-gray-700 text-gray-500'">1</span>
                    <span class="text-xs font-semibold" :class="step >= 1 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400'">Personal Info</span>
                </button>
                <div class="flex-1 h-0.5 mx-4" :class="step >= 2 ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"></div>
                
                <button @click="step = 2" type="button" class="flex items-center space-x-2 focus:outline-none">
                    <span class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                          :class="step >= 2 ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-200 dark:bg-gray-700 text-gray-500'">2</span>
                    <span class="text-xs font-semibold" :class="step >= 2 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400'">Job & Placement</span>
                </button>
                <div class="flex-1 h-0.5 mx-4" :class="step >= 3 ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"></div>

                <button @click="step = 3" type="button" class="flex items-center space-x-2 focus:outline-none">
                    <span class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                          :class="step >= 3 ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-200 dark:bg-gray-700 text-gray-500'">3</span>
                    <span class="text-xs font-semibold" :class="step >= 3 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400'">Contact & Address</span>
                </button>
                <div class="flex-1 h-0.5 mx-4" :class="step >= 4 ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"></div>

                <button @click="step = 4" type="button" class="flex items-center space-x-2 focus:outline-none">
                    <span class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                          :class="step >= 4 ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-200 dark:bg-gray-700 text-gray-500'">4</span>
                    <span class="text-xs font-semibold" :class="step >= 4 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400'">Bank, Tax & Login</span>
                </button>
            </div>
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

        <!-- Wizard Form -->
        <form method="POST" action="{{ route('employees.store') }}" class="max-w-4xl mx-auto">
            @csrf
            <input type="hidden" name="employee_code" value="{{ old('employee_code', $nextCode) }}">

            <!-- STEP 1: PERSONAL INFO -->
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <x-input label="First Name" name="first_name" value="{{ old('first_name') }}" required placeholder="e.g. Sarah" />
                        <x-input label="Last Name" name="last_name" value="{{ old('last_name') }}" required placeholder="e.g. Connor" />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender *</label>
                            <select name="gender" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other / Non-binary</option>
                            </select>
                        </div>

                        <x-input label="Date of Birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Marital Status</label>
                            <select name="marital_status" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Single" {{ old('marital_status') === 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ old('marital_status') === 'Married' ? 'selected' : '' }}>Married</option>
                                <option value="Divorced" {{ old('marital_status') === 'Divorced' ? 'selected' : '' }}>Divorced</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <x-button type="button" variant="primary" @click="step = 2">Next: Job & Placement &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- STEP 2: JOB & PLACEMENT -->
            <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Organizational Placement & Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department *</label>
                            <select name="department_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Department --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Designation Title *</label>
                            <select name="designation_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Designation --</option>
                                @foreach($designations as $desig)
                                    <option value="{{ $desig->id }}" {{ old('designation_id') == $desig->id ? 'selected' : '' }}>{{ $desig->name }} ({{ $desig->level }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Office Branch *</label>
                            <select name="branch_id" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Select Branch --</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reporting Manager / Supervisor</label>
                            <select name="reporting_manager_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- No Direct Manager (Top Level) --</option>
                                @foreach($managers as $mgr)
                                    <option value="{{ $mgr->id }}" {{ old('reporting_manager_id') == $mgr->id ? 'selected' : '' }}>{{ $mgr->full_name }} ({{ $mgr->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <x-input label="Date of Joining *" type="date" name="date_of_joining" value="{{ old('date_of_joining', date('Y-m-d')) }}" required />
                        <x-input label="Confirmation / Probation End Date" type="date" name="date_of_confirmation" value="{{ old('date_of_confirmation') }}" />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Status *</label>
                            <select name="employment_status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                                <option value="Probation" {{ old('employment_status') === 'Probation' ? 'selected' : '' }}>Probation</option>
                                <option value="Confirmed" {{ old('employment_status') === 'Confirmed' ? 'selected' : '' }}>Confirmed / Permanent</option>
                                <option value="Resigned" {{ old('employment_status') === 'Resigned' ? 'selected' : '' }}>Resigned</option>
                                <option value="Terminated" {{ old('employment_status') === 'Terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <x-button type="button" variant="ghost" @click="step = 1">&larr; Back</x-button>
                        <x-button type="button" variant="primary" @click="step = 3">Next: Contact & Address &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- STEP 3: CONTACT & ADDRESS -->
            <div x-show="step === 3" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Contact & Emergency Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                        <x-input label="Work Phone / Extension" name="work_phone" value="{{ old('work_phone') }}" placeholder="+1 (555) 000-1111" />
                        <x-input label="Personal Email" type="email" name="personal_email" value="{{ old('personal_email') }}" placeholder="sarah@gmail.com" />
                        <x-input label="Personal Phone / Mobile" name="personal_phone" value="{{ old('personal_phone') }}" placeholder="+1 (555) 999-8888" />
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 pt-3 border-t border-gray-100 dark:border-gray-700/60">Emergency Contact</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <x-input label="Contact Name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" placeholder="e.g. John Connor" />
                        <x-input label="Relationship" name="emergency_contact_relation" value="{{ old('emergency_contact_relation') }}" placeholder="e.g. Spouse, Parent" />
                        <x-input label="Emergency Phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" placeholder="+1 (555) 123-4567" />
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 pt-3 border-t border-gray-100 dark:border-gray-700/60">Addresses</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Residential Address</label>
                            <textarea name="current_address" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Street, Apartment, City, Postal Code...">{{ old('current_address') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Permanent Address</label>
                            <textarea name="permanent_address" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Same as current or different...">{{ old('permanent_address') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <x-button type="button" variant="ghost" @click="step = 2">&larr; Back</x-button>
                        <x-button type="button" variant="primary" @click="step = 4">Next: Bank, Tax & Login &rarr;</x-button>
                    </div>
                </x-card>
            </div>

            <!-- STEP 4: BANK, TAX & LOGIN -->
            <div x-show="step === 4" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                <x-card>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-6">Bank Account & Tax Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                        <x-input label="Bank Name" name="bank_name" value="{{ old('bank_name') }}" placeholder="e.g. Chase Bank, Barclays" />
                        <x-input label="Account Holder Name" name="bank_account_title" value="{{ old('bank_account_title') }}" placeholder="e.g. Sarah Connor" />
                        <x-input label="Account Number" name="bank_account_number" value="{{ old('bank_account_number') }}" placeholder="e.g. 000123456789" />
                        <x-input label="IBAN / Routing / IFSC Code" name="bank_iban_ifsc" value="{{ old('bank_iban_ifsc') }}" placeholder="e.g. US1234567890" />
                        <x-input label="Tax Identification Number (TIN / SSN)" name="tax_id_number" value="{{ old('tax_id_number') }}" placeholder="e.g. 123-45-6789" />
                    </div>

                    <!-- User Login Account Creation Section -->
                    <div class="p-5 rounded-2xl bg-indigo-50/50 dark:bg-indigo-900/10 border border-indigo-100 dark:border-indigo-800/60">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white text-base">Self-Service Portal Login Access</h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Create a login account for this employee so they can access attendance, leaves, and payslips.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="create_user_account" value="1" x-model="createUserAccount" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>

                        <div x-show="createUserAccount" x-collapse class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-indigo-100 dark:border-indigo-800/60">
                            <x-input label="Login Email *" type="email" name="user_email" value="{{ old('user_email') }}" placeholder="sarah.connor@company.com" />
                            <x-input label="Initial Password *" type="password" name="user_password" placeholder="Min. 8 characters" />
                            <p class="col-span-full text-[11px] text-indigo-600 dark:text-indigo-400 font-medium">This account will automatically be assigned the <strong>Employee</strong> role.</p>
                        </div>

                        <div x-show="!createUserAccount" class="pt-3 border-t border-indigo-100 dark:border-indigo-800/60">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Or Link Existing Unassigned User Account</label>
                            <select name="user_id" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                <option value="">-- No User Account Linked --</option>
                                @foreach($unlinkedUsers as $u)
                                    <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <x-button type="button" variant="ghost" @click="step = 3">&larr; Back</x-button>
                        <x-button type="submit" variant="primary" size="lg" class="px-8 py-3 font-bold shadow-lg shadow-indigo-500/20">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Save & Complete Employee Profile
                        </x-button>
                    </div>
                </x-card>
            </div>
        </form>
    </div>
</x-app-layout>
