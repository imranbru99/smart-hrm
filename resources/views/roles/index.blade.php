<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
            <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
            Roles & Permissions Management
        </h2>
    </x-slot>

    <x-slot name="headerActions">
        <x-button @click="$dispatch('open-modal', 'create-role-modal')" variant="primary" size="sm">
            <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add New Role
        </x-button>
    </x-slot>

    <div x-data="{
        editRole: null,
        openEdit(role) {
            this.editRole = role;
            $dispatch('open-modal', 'edit-role-modal');
        }
    }">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($roles as $role)
                <x-card class="relative overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700/60 pb-3 mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                    {{ $role->name }}
                                    @if(in_array($role->name, ['Super Admin', 'HR Admin', 'Manager', 'Employee']))
                                        <x-badge variant="info" size="xs">System</x-badge>
                                    @else
                                        <x-badge variant="purple" size="xs">Custom</x-badge>
                                    @endif
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Assigned to {{ $role->users_count }} {{ Str::plural('user', $role->users_count) }}</p>
                            </div>
                            
                            <div class="flex items-center space-x-1">
                                @if($role->name !== 'Super Admin')
                                    <button @click="openEdit({{ $role->toJson() }})" class="p-1.5 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors" title="Edit Permissions">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
                                    </button>
                                @endif

                                @if(!in_array($role->name, ['Super Admin', 'HR Admin', 'Manager', 'Employee']))
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-gray-700/50 transition-colors" title="Delete Role">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Assigned Permissions</p>
                            @if($role->name === 'Super Admin')
                                <div class="p-3 rounded-lg bg-indigo-50/50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800 text-xs text-indigo-700 dark:text-indigo-300 font-medium flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                                    Full Unrestricted System Access (All Permissions)
                                </div>
                            @else
                                <div class="flex flex-wrap gap-1.5 max-h-40 overflow-y-auto custom-scrollbar pr-1">
                                    @forelse($role->permissions as $permission)
                                        <x-badge variant="gray" size="xs">{{ $permission->name }}</x-badge>
                                    @empty
                                        <p class="text-xs text-gray-400 italic">No permissions assigned yet.</p>
                                    @endforelse
                                </div>
                            @endif
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>

        <!-- Create Role Modal -->
        <x-modal name="create-role-modal" :show="$errors->any() && !old('_method')" maxWidth="2xl">
            <form method="POST" action="{{ route('roles.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create New Role</h3>
                
                <div class="space-y-4">
                    <x-input label="Role Name" name="name" :value="old('name')" required placeholder="e.g. IT Administrator, Payroll Specialist" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Permissions</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-80 overflow-y-auto p-3 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 custom-scrollbar">
                            @foreach($permissions as $group => $perms)
                                <div class="space-y-1.5">
                                    <h4 class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $group }}</h4>
                                    @foreach($perms as $perm)
                                        <label class="flex items-center space-x-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-white dark:hover:bg-gray-800 p-1.5 rounded-lg transition-colors">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                            <span>{{ $perm->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary">Create Role</x-button>
                </div>
            </form>
        </x-modal>

        <!-- Edit Role Modal -->
        <x-modal name="edit-role-modal" :show="$errors->any() && old('_method') === 'PUT'" maxWidth="2xl">
            <form method="POST" :action="editRole ? '{{ url('roles') }}/' + editRole.id : ''" class="p-6">
                @csrf
                @method('PUT')
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Role Permissions: <span x-text="editRole ? editRole.name : ''" class="text-indigo-600 dark:text-indigo-400"></span></h3>
                
                <div class="space-y-4">
                    <x-input label="Role Name" name="name" x-model="editRole ? editRole.name : ''" required />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Permissions</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-80 overflow-y-auto p-3 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 custom-scrollbar">
                            @foreach($permissions as $group => $perms)
                                <div class="space-y-1.5">
                                    <h4 class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $group }}</h4>
                                    @foreach($perms as $perm)
                                        <label class="flex items-center space-x-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-white dark:hover:bg-gray-800 p-1.5 rounded-lg transition-colors">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" 
                                                   :checked="editRole && editRole.permissions && editRole.permissions.some(p => p.name === '{{ $perm->name }}')"
                                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                            <span>{{ $perm->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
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
