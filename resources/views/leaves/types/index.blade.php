<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <a href="{{ route('leaves.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">&larr;</a>
                    Leave Types & Policy Configuration
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Manage annual leave quotas, paid/unpaid rules, and document requirements.</p>
            </div>
            <x-button @click="$dispatch('open-modal', 'create-type-modal')" variant="primary" size="sm" class="bg-purple-600 hover:bg-purple-700">
                + Create Leave Type
            </x-button>
        </div>
    </x-slot>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden max-w-5xl mx-auto">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Leave Type Name</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Annual Quota</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment Rule</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Document Rule</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($leaveTypes as $type)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white text-sm">
                            {{ $type->name }}
                            <span class="block text-[11px] font-normal text-gray-400">{{ $type->requests_count }} total applications</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-purple-600 dark:text-purple-400 text-sm">
                            {{ $type->days_per_year }} Days / Year
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="$type->is_paid ? 'success' : 'gray'" size="xs">
                                {{ $type->is_paid ? 'Paid Leave' : 'Unpaid' }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="$type->requires_attachment ? 'warning' : 'info'" size="xs">
                                {{ $type->requires_attachment ? 'Attachment Required' : 'No Docs Required' }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="$type->is_active ? 'success' : 'danger'" size="xs">
                                {{ $type->is_active ? 'Active' : 'Disabled' }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <button @click="$dispatch('open-modal', 'edit-type-modal-{{ $type->id }}')" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold text-xs">Edit Policy</button>
                            @if($type->requests_count == 0)
                                <form method="POST" action="{{ route('leaves.types.destroy', $type) }}" class="inline-block" onsubmit="return confirm('Delete this leave type?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 font-semibold text-xs">Delete</button>
                                </form>
                            @else
                                <span class="text-gray-300 dark:text-gray-700 text-xs cursor-not-allowed" title="In use by requests">Delete</span>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <x-modal name="edit-type-modal-{{ $type->id }}" maxWidth="sm">
                        <form method="POST" action="{{ route('leaves.types.update', $type) }}" class="p-6 text-left">
                            @csrf
                            @method('PUT')
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Leave Type Policy</h3>
                            <div class="space-y-4">
                                <x-input label="Leave Type Name *" name="name" value="{{ old('name', $type->name) }}" required />
                                <x-input label="Annual Quota (Days) *" type="number" step="0.5" name="days_per_year" value="{{ old('days_per_year', $type->days_per_year) }}" required />
                                
                                <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" name="is_paid" value="1" {{ $type->is_paid ? 'checked' : '' }} class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                        <span class="font-bold">Paid Leave Policy</span>
                                    </label>
                                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" name="requires_attachment" value="1" {{ $type->requires_attachment ? 'checked' : '' }} class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                        <span class="font-bold">Require Supporting Document (e.g. Medical Certificate)</span>
                                    </label>
                                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                                        <input type="checkbox" name="is_active" value="1" {{ $type->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                        <span class="font-bold">Active Status</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end space-x-3">
                                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                <x-button type="submit" variant="primary" class="bg-purple-600 hover:bg-purple-700">Save Policy</x-button>
                            </div>
                        </form>
                    </x-modal>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No leave types configured. Create one to begin.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>

    <!-- Create Type Modal -->
    <x-modal name="create-type-modal" maxWidth="sm">
        <form method="POST" action="{{ route('leaves.types.store') }}" class="p-6">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Create Leave Type Policy</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Creating a new policy will automatically initialize balances for all active employees for the current year.</p>

            <div class="space-y-4">
                <x-input label="Leave Type Name *" name="name" value="{{ old('name') }}" required placeholder="e.g. Annual Leave, Sick Leave, Maternity" />
                <x-input label="Annual Quota (Days) *" type="number" step="0.5" name="days_per_year" value="{{ old('days_per_year', '14') }}" required />
                
                <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" name="is_paid" value="1" checked class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Paid Leave Policy</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" name="requires_attachment" value="1" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Require Supporting Document (e.g. Medical Certificate)</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Active Status</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-purple-600 hover:bg-purple-700">Create & Initialize</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
