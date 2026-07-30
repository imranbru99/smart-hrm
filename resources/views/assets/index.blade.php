<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-indigo-600 text-white shadow-md">💻</span>
                    Company Equipment & Asset Inventory
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Track laptops, monitors, phones, furniture, and vehicles allocated across the workforce.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    &larr; Notice Board
                </a>
                @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                    <x-button @click="$dispatch('open-modal', 'create-asset-modal')" variant="primary" size="sm" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-4 py-2">
                        + Add Asset to Inventory
                    </x-button>
                @endif
            </div>
        </div>
    </x-slot>

    <!-- Stat Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block">Total Inventory</span>
            <span class="text-2xl font-extrabold text-gray-900 dark:text-white mt-0.5 block">{{ $totalAssets }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-indigo-500 block">Allocated to Staff</span>
            <span class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-0.5 block">{{ $allocatedAssets }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-emerald-500 block">Available in Stock</span>
            <span class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-0.5 block">{{ $availableAssets }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-amber-500 block">In Repair / Maintenance</span>
            <span class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-0.5 block">{{ $repairAssets }}</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('assets.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, serial..." class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs px-3 py-2 text-gray-900 dark:text-white w-48" />
            
            <select name="category" onchange="this.form.submit()" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                <option value="">All Categories</option>
                @foreach(['Laptop', 'Monitor', 'Phone', 'Furniture', 'Vehicle', 'Other'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                <option value="">All Statuses</option>
                @foreach(['Available', 'Allocated', 'In Repair', 'Retired'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm">Search</button>
            @if(request()->hasAny(['search', 'category', 'status']))
                <a href="{{ route('assets.index') }}" class="text-xs text-gray-400 hover:underline ml-2">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <x-card class="p-0 overflow-hidden">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Asset Code & Name</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category & Serial #</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned Staff</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Allocation Dates</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse($assets as $asset)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $asset->name }}</span>
                            <span class="text-[11px] font-mono font-extrabold text-indigo-600 dark:text-indigo-400">{{ $asset->asset_code }}</span>
                            @if($asset->condition_notes)
                                <span class="text-[10px] text-gray-400 block truncate max-w-xs" title="{{ $asset->condition_notes }}">Note: {{ $asset->condition_notes }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-gray-700 dark:text-gray-300 text-xs block">{{ $asset->category }}</span>
                            <span class="text-[11px] text-gray-400 font-mono">SN: {{ $asset->serial_number ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($asset->status === 'Allocated' && $asset->employee)
                                <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $asset->employee->full_name }}</span>
                                <span class="text-[11px] text-gray-500 font-mono">{{ $asset->employee->department->name ?? 'General' }}</span>
                            @else
                                <span class="text-xs text-gray-400 italic">Unassigned / Stock</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-mono text-xs text-gray-600 dark:text-gray-400">
                            @if($asset->status === 'Allocated')
                                <span class="text-emerald-600 block">Out: {{ $asset->assigned_date?->format('M d, Y') ?? 'N/A' }}</span>
                            @elseif($asset->return_date)
                                <span class="text-gray-400 block">Returned: {{ $asset->return_date->format('M d, Y') }}</span>
                            @else
                                <span class="text-gray-400">--</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <x-badge :variant="match($asset->status) {
                                'Available' => 'success',
                                'Allocated' => 'info',
                                'In Repair' => 'warning',
                                'Retired'   => 'danger',
                                default     => 'gray'
                            }" size="xs">
                                {{ $asset->status }}
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                                @if($asset->status === 'Available')
                                    <button @click="$dispatch('open-modal', 'allocate-asset-modal-{{ $asset->id }}')" class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-bold text-xs rounded-lg hover:bg-indigo-100 transition-colors">
                                        Allocate &rarr;
                                    </button>
                                @elseif($asset->status === 'Allocated')
                                    <form method="POST" action="{{ route('assets.returnAsset', $asset) }}" class="inline-block" onsubmit="return confirm('Confirm return of this equipment from employee?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-2.5 py-1 bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 font-bold text-xs rounded-lg hover:bg-amber-100 transition-colors">
                                            📥 Return Asset
                                        </button>
                                    </form>
                                @endif

                                <button @click="$dispatch('open-modal', 'edit-asset-modal-{{ $asset->id }}')" class="text-indigo-600 hover:underline text-xs font-bold">Edit</button>
                                @if($asset->status !== 'Allocated')
                                    <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="inline-block ml-1" onsubmit="return confirm('Delete asset from inventory?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline text-xs font-bold">Del</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>

                    <!-- Allocate Modal -->
                    @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']) && $asset->status === 'Available')
                        <x-modal name="allocate-asset-modal-{{ $asset->id }}" maxWidth="sm">
                            <form method="POST" action="{{ route('assets.allocate', $asset) }}" class="p-6 text-left">
                                @csrf
                                @method('PUT')
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Allocate Equipment to Employee</h3>
                                <p class="text-xs text-gray-500 mb-4">Assigning <strong>{{ $asset->name }} ({{ $asset->asset_code }})</strong>.</p>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select Employee *</label>
                                        <select name="assigned_to" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                            <option value="">-- Choose Staff Member --</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->department->name ?? 'General' }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input label="Allocation Date *" type="date" name="assigned_date" value="{{ date('Y-m-d') }}" required />
                                </div>

                                <div class="mt-6 flex justify-end space-x-3">
                                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                    <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">Confirm Allocation</x-button>
                                </div>
                            </form>
                        </x-modal>
                    @endif

                    <!-- Edit Modal -->
                    @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                        <x-modal name="edit-asset-modal-{{ $asset->id }}" maxWidth="md">
                            <form method="POST" action="{{ route('assets.update', $asset) }}" class="p-6 text-left">
                                @csrf
                                @method('PUT')
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Equipment Asset</h3>

                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <x-input label="Asset Name *" name="name" value="{{ old('name', $asset->name) }}" required />
                                        <x-input label="Asset Code *" name="asset_code" value="{{ old('asset_code', $asset->asset_code) }}" required />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category *</label>
                                            <select name="category" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                                @foreach(['Laptop', 'Monitor', 'Phone', 'Furniture', 'Vehicle', 'Other'] as $cat)
                                                    <option value="{{ $cat }}" {{ $asset->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                            <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                                @foreach(['Available', 'Allocated', 'In Repair', 'Retired'] as $st)
                                                    <option value="{{ $st }}" {{ $asset->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <x-input label="Serial Number" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" />
                                        <x-input label="Purchase Price ($)" type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $asset->purchase_price) }}" />
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Condition / Specifications Notes</label>
                                        <textarea name="condition_notes" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">{{ old('condition_notes', $asset->condition_notes) }}</textarea>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end space-x-3">
                                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                    <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">Save Changes</x-button>
                                </div>
                            </form>
                        </x-modal>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No company equipment recorded yet. Click "+ Add Asset to Inventory" to add items.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $assets->links() }}</div>

    <!-- Create Asset Modal -->
    @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
        <x-modal name="create-asset-modal" maxWidth="md">
            <form method="POST" action="{{ route('assets.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Add Equipment Asset to Inventory</h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-input label="Asset Name / Model *" name="name" value="{{ old('name') }}" required placeholder="e.g. MacBook Pro M3 16-inch, Dell Ultrasharp 27" />
                        <x-input label="Unique Asset Code *" name="asset_code" value="{{ old('asset_code', 'LAP-' . date('Y') . '-' . rand(100, 999)) }}" required placeholder="e.g. LAP-2026-001" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category *</label>
                            <select name="category" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                <option value="Laptop">Laptop / Computer</option>
                                <option value="Monitor">Monitor / Display</option>
                                <option value="Phone">Mobile Phone / Tablet</option>
                                <option value="Furniture">Office Furniture</option>
                                <option value="Vehicle">Company Vehicle</option>
                                <option value="Other">Other Equipment</option>
                            </select>
                        </div>
                        <x-input label="Serial Number / IMEI" name="serial_number" value="{{ old('serial_number') }}" placeholder="e.g. C02G90XXMD6R" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-input label="Purchase Date" type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" />
                        <x-input label="Purchase Price ($)" type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price') }}" placeholder="e.g. 1850.00" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Condition & Specs Notes</label>
                        <textarea name="condition_notes" rows="2" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white" placeholder="Outline RAM, storage, warranty details, or physical condition...">{{ old('condition_notes') }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary" class="bg-indigo-600 hover:bg-indigo-700 font-bold px-6">Add to Inventory</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
