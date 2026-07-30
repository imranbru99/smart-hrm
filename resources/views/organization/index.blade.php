<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
            <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
            Organization Setup
        </h2>
    </x-slot>

    <div x-data="{
        tab: '{{ $activeTab }}',
        editDept: null,
        editDesig: null,
        editBranch: null,
        openEditDept(dept) { this.editDept = dept; $dispatch('open-modal', 'edit-dept-modal'); },
        openEditDesig(desig) { this.editDesig = desig; $dispatch('open-modal', 'edit-desig-modal'); },
        openEditBranch(branch) { this.editBranch = branch; $dispatch('open-modal', 'edit-branch-modal'); }
    }">
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
            <nav class="-mb-px flex space-x-8">
                <button @click="tab = 'departments'"
                        :class="tab === 'departments' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'"
                        class="whitespace-nowrap pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                    Departments ({{ $departments->count() }})
                </button>

                <button @click="tab = 'designations'"
                        :class="tab === 'designations' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'"
                        class="whitespace-nowrap pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" /></svg>
                    Designations ({{ $designations->count() }})
                </button>

                <button @click="tab = 'branches'"
                        :class="tab === 'branches' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'"
                        class="whitespace-nowrap pb-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                    Branches & Locations ({{ $branches->count() }})
                </button>
            </nav>
        </div>

        <!-- DEPARTMENTS TAB -->
        <div x-show="tab === 'departments'" x-cloak class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Departments</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Manage company departments and leadership teams.</p>
                </div>
                @can('manage organization')
                    <x-button @click="$dispatch('open-modal', 'create-dept-modal')" variant="primary" size="sm">
                        + Add Department
                    </x-button>
                @endcan
            </div>

            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department Name</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department Head</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Designations</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Employees</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        @can('manage organization')
                            <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        @endcan
                    </x-slot>
                    <x-slot name="body">
                        @forelse($departments as $dept)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                                    {{ $dept->name }}
                                    @if($dept->description)
                                        <p class="text-xs font-normal text-gray-500">{{ Str::limit($dept->description, 50) }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    @if($dept->head)
                                        <div class="flex items-center space-x-2">
                                            <div class="h-6 w-6 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-bold flex items-center justify-center">
                                                {{ substr($dept->head->first_name, 0, 1) }}
                                            </div>
                                            <span>{{ $dept->head->full_name }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Not Assigned</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge variant="gray" size="xs">{{ $dept->designations->count() }} Designations</x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900 dark:text-white">
                                    {{ $dept->employees_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge :variant="$dept->is_active ? 'success' : 'danger'" size="xs">
                                        {{ $dept->is_active ? 'Active' : 'Inactive' }}
                                    </x-badge>
                                </td>
                                @can('manage organization')
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <button @click="openEditDept({{ $dept->toJson() }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</button>
                                        @if($dept->employees_count == 0)
                                            <form method="POST" action="{{ route('organization.departments.destroy', $dept) }}" class="inline-block" onsubmit="return confirm('Delete department?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No departments configured yet.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
        </div>

        <!-- DESIGNATIONS TAB -->
        <div x-show="tab === 'designations'" x-cloak class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Job Designations & Titles</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Define job titles and seniority hierarchies across departments.</p>
                </div>
                @can('manage organization')
                    <x-button @click="$dispatch('open-modal', 'create-desig-modal')" variant="primary" size="sm">
                        + Add Designation
                    </x-button>
                @endcan
            </div>

            <x-card class="p-0 overflow-hidden">
                <x-table>
                    <x-slot name="head">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Designation Title</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Seniority Level</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Employees</th>
                        @can('manage organization')
                            <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        @endcan
                    </x-slot>
                    <x-slot name="body">
                        @forelse($designations as $desig)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">{{ $desig->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $desig->department->name ?? 'General / Shared' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-badge variant="info" size="xs">{{ $desig->level ?? 'Standard' }}</x-badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900 dark:text-white">
                                    {{ $desig->employees_count }}
                                </td>
                                @can('manage organization')
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <button @click="openEditDesig({{ $desig->toJson() }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</button>
                                        @if($desig->employees_count == 0)
                                            <form method="POST" action="{{ route('organization.designations.destroy', $desig) }}" class="inline-block" onsubmit="return confirm('Delete designation?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No designations configured yet.</td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </x-card>
        </div>

        <!-- BRANCHES TAB -->
        <div x-show="tab === 'branches'" x-cloak class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Office Branches & Locations</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Manage company office locations and contact centers.</p>
                </div>
                @can('manage organization')
                    <x-button @click="$dispatch('open-modal', 'create-branch-modal')" variant="primary" size="sm">
                        + Add Branch
                    </x-button>
                @endcan
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($branches as $branch)
                    <x-card class="flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-3">
                                <h4 class="font-bold text-gray-900 dark:text-white text-base">{{ $branch->name }}</h4>
                                <x-badge :variant="$branch->is_active ? 'success' : 'danger'" size="xs">
                                    {{ $branch->is_active ? 'Active' : 'Inactive' }}
                                </x-badge>
                            </div>
                            <div class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                                @if($branch->address)
                                    <p class="flex items-start gap-2">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                        <span>{{ $branch->address }}, {{ $branch->city }}, {{ $branch->state }} ({{ $branch->country }})</span>
                                    </p>
                                @endif
                                @if($branch->phone)
                                    <p class="flex items-center gap-2">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                        <span>{{ $branch->phone }}</span>
                                    </p>
                                @endif
                                @if($branch->email)
                                    <p class="flex items-center gap-2">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        <span>{{ $branch->email }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                            <span class="text-xs font-semibold text-gray-500">{{ $branch->employees_count }} Employees assigned</span>
                            @can('manage organization')
                                <div class="flex space-x-2">
                                    <button @click="openEditBranch({{ $branch->toJson() }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                                    @if($branch->employees_count == 0)
                                        <form method="POST" action="{{ route('organization.branches.destroy', $branch) }}" onsubmit="return confirm('Delete branch?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            @endcan
                        </div>
                    </x-card>
                @empty
                    <div class="col-span-full py-8 text-center text-gray-500">No branch locations configured yet.</div>
                @endforelse
            </div>
        </div>

        <!-- MODALS FOR DEPARTMENTS -->
        <x-modal name="create-dept-modal" maxWidth="lg">
            <form method="POST" action="{{ route('organization.departments.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create Department</h3>
                <div class="space-y-4">
                    <x-input label="Department Name" name="name" required placeholder="e.g. Engineering, Human Resources, Finance" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department Head (Optional)</label>
                        <select name="head_employee_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Select Department Head --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea name="description" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500" placeholder="Brief description of responsibilities..."></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Create Department</x-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-dept-modal" maxWidth="lg">
            <form method="POST" :action="editDept ? '{{ url('organization/departments') }}/' + editDept.id : ''" class="p-6">
                @csrf
                @method('PUT')
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Department</h3>
                <div class="space-y-4">
                    <x-input label="Department Name" name="name" x-model="editDept ? editDept.name : ''" required />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department Head</label>
                        <select name="head_employee_id" :value="editDept ? editDept.head_employee_id : ''" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Select Department Head --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea name="description" x-model="editDept ? editDept.description : ''" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="is_active" value="1" :checked="editDept && editDept.is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span>Active Department</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Save Changes</x-button>
                </div>
            </form>
        </x-modal>

        <!-- MODALS FOR DESIGNATIONS -->
        <x-modal name="create-desig-modal" maxWidth="lg">
            <form method="POST" action="{{ route('organization.designations.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create Designation</h3>
                <div class="space-y-4">
                    <x-input label="Designation Title" name="name" required placeholder="e.g. Senior Software Engineer, HR Manager" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                        <select name="department_id" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- General / Shared Across Departments --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Seniority Level</label>
                        <select name="level" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="Junior">Junior / Entry</option>
                            <option value="Mid-Level" selected>Mid-Level</option>
                            <option value="Senior">Senior</option>
                            <option value="Lead">Lead / Supervisor</option>
                            <option value="Executive">Executive / Director</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Create Designation</x-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-desig-modal" maxWidth="lg">
            <form method="POST" :action="editDesig ? '{{ url('organization/designations') }}/' + editDesig.id : ''" class="p-6">
                @csrf
                @method('PUT')
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Designation</h3>
                <div class="space-y-4">
                    <x-input label="Designation Title" name="name" x-model="editDesig ? editDesig.name : ''" required />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Department</label>
                        <select name="department_id" :value="editDesig ? editDesig.department_id : ''" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- General / Shared Across Departments --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Seniority Level</label>
                        <select name="level" :value="editDesig ? editDesig.level : 'Mid-Level'" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                            <option value="Junior">Junior / Entry</option>
                            <option value="Mid-Level">Mid-Level</option>
                            <option value="Senior">Senior</option>
                            <option value="Lead">Lead / Supervisor</option>
                            <option value="Executive">Executive / Director</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Save Changes</x-button>
                </div>
            </form>
        </x-modal>

        <!-- MODALS FOR BRANCHES -->
        <x-modal name="create-branch-modal" maxWidth="lg">
            <form method="POST" action="{{ route('organization.branches.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create Office Branch</h3>
                <div class="space-y-4">
                    <x-input label="Branch Name / Code" name="name" required placeholder="e.g. Headquarters (NY), London Hub" />
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="City" name="city" placeholder="e.g. New York" />
                        <x-input label="State / Province" name="state" placeholder="e.g. NY" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="Country" name="country" value="USA" />
                        <x-input label="Phone" name="phone" placeholder="+1 (555) 000-0000" />
                    </div>
                    <x-input label="Email Contact" type="email" name="email" placeholder="branch@company.com" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Street Address</label>
                        <textarea name="address" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Create Branch</x-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-branch-modal" maxWidth="lg">
            <form method="POST" :action="editBranch ? '{{ url('organization/branches') }}/' + editBranch.id : ''" class="p-6">
                @csrf
                @method('PUT')
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Office Branch</h3>
                <div class="space-y-4">
                    <x-input label="Branch Name / Code" name="name" x-model="editBranch ? editBranch.name : ''" required />
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="City" name="city" x-model="editBranch ? editBranch.city : ''" />
                        <x-input label="State / Province" name="state" x-model="editBranch ? editBranch.state : ''" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <x-input label="Country" name="country" x-model="editBranch ? editBranch.country : ''" />
                        <x-input label="Phone" name="phone" x-model="editBranch ? editBranch.phone : ''" />
                    </div>
                    <x-input label="Email Contact" type="email" name="email" x-model="editBranch ? editBranch.email : ''" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Street Address</label>
                        <textarea name="address" x-model="editBranch ? editBranch.address : ''" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="is_active" value="1" :checked="editBranch && editBranch.is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span>Active Branch Location</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Save Changes</x-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
