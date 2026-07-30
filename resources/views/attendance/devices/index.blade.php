<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-teal-600 text-white shadow-md">📟</span>
                    Biometric & RFID Hardware Attendance System
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Manage physical fingerprint/face-recognition hardware, upload USB punch logs, and synchronize live attendance.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    &larr; Daily Attendance
                </a>
                
                @if($pendingLogs > 0)
                    <form method="POST" action="{{ route('attendance.devices.syncAndProcess') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-lg transition-all animate-bounce">
                            ⚡ Process {{ $pendingLogs }} Pending Hardware Logs
                        </button>
                    </form>
                @endif

                <x-button @click="$dispatch('open-modal', 'register-device-modal')" variant="primary" size="sm" class="bg-teal-600 hover:bg-teal-700 font-bold px-4 py-2">
                    + Register Hardware Device
                </x-button>
            </div>
        </div>
    </x-slot>

    <!-- Stat Summary Banner -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-gray-400 block">Total Hardware Scanners</span>
            <span class="text-2xl font-extrabold text-gray-900 dark:text-white mt-0.5 block">{{ $totalDevices }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-teal-500 block">Active Online Devices</span>
            <span class="text-2xl font-extrabold text-teal-600 dark:text-teal-400 mt-0.5 block">{{ $activeDevices }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-amber-500 block">Pending Audit Logs</span>
            <span class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-0.5 block">{{ $pendingLogs }}</span>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-emerald-500 block">Processed Synced Records</span>
            <span class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-0.5 block">{{ $processedLogs }}</span>
        </div>
    </div>

    <!-- Section 1: Registered Hardware Scanners & USB Log Upload -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Hardware Devices List (2 cols) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white flex items-center gap-2">
                        <span>📡 Registered Biometric & RFID Terminals</span>
                    </h3>
                    <span class="text-xs text-gray-400 font-mono">ZKTeco / Hikvision / Anviz / eSSL Compatible</span>
                </div>

                <div class="space-y-3">
                    @forelse($devices as $dev)
                        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="flex items-start space-x-3">
                                <div class="p-2.5 rounded-lg {{ $dev->status === 'Active' ? 'bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-300' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }} text-lg">
                                    🖥
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h4 class="font-extrabold text-sm text-gray-900 dark:text-white">{{ $dev->name }}</h4>
                                        <x-badge :variant="$dev->status === 'Active' ? 'success' : ($dev->status === 'Offline' ? 'warning' : 'danger')" size="xs">{{ $dev->status }}</x-badge>
                                    </div>
                                    <div class="text-xs text-gray-500 font-mono mt-0.5 flex flex-wrap items-center gap-3">
                                        <span>IP: <strong>{{ $dev->ip_address ?? 'N/A' }}:{{ $dev->port }}</strong></span>
                                        <span>Model: <strong>{{ $dev->device_model ?? 'Standard' }}</strong></span>
                                        <span>Loc: <strong>{{ $dev->location ?? 'Main Gate' }}</strong></span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-mono mt-1">
                                        Last Synced: <strong class="text-teal-600 dark:text-teal-400">{{ $dev->last_sync_at ? $dev->last_sync_at->diffForHumans() : 'Never Synced' }}</strong> &bull; Total Logs: {{ $dev->logs_count }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-2 self-end sm:self-center shrink-0">
                                <button @click="$dispatch('open-modal', 'edit-device-modal-{{ $dev->id }}')" class="px-2.5 py-1 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 font-bold text-xs rounded-lg hover:bg-gray-50">Config</button>
                                <form method="POST" action="{{ route('attendance.devices.destroy', $dev) }}" class="inline-block" onsubmit="return confirm('Remove hardware scanner?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-rose-50 dark:bg-rose-950/30 text-rose-600 border border-rose-200 dark:border-rose-800 font-bold text-xs rounded-lg hover:bg-rose-100">Remove</button>
                                </form>
                            </div>
                        </div>

                        <!-- Edit Modal -->
                        <x-modal name="edit-device-modal-{{ $dev->id }}" maxWidth="md">
                            <form method="POST" action="{{ route('attendance.devices.update', $dev) }}" class="p-6 text-left">
                                @csrf
                                @method('PUT')
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Hardware Terminal Configuration</h3>

                                <div class="space-y-4">
                                    <x-input label="Device Name *" name="name" value="{{ old('name', $dev->name) }}" required />
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <x-input label="IP Address" name="ip_address" value="{{ old('ip_address', $dev->ip_address) }}" placeholder="192.168.1.201" />
                                        <x-input label="Port *" type="number" name="port" value="{{ old('port', $dev->port) }}" required />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <x-input label="Serial Number / MAC" name="serial_number" value="{{ old('serial_number', $dev->serial_number) }}" />
                                        <x-input label="Device Model" name="device_model" value="{{ old('device_model', $dev->device_model) }}" placeholder="e.g. ZKTeco K40, Hikvision" />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <x-input label="Location / Gate" name="location" value="{{ old('location', $dev->location) }}" />
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                            <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                                @foreach(['Active', 'Offline', 'Maintenance'] as $st)
                                                    <option value="{{ $st }}" {{ $dev->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end space-x-3">
                                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                                    <x-button type="submit" variant="primary" class="bg-teal-600 hover:bg-teal-700 font-bold px-6">Save Changes</x-button>
                                </div>
                            </form>
                        </x-modal>
                    @empty
                        <div class="py-12 text-center text-gray-400 font-sans">
                            <p class="text-sm">No hardware scanners registered yet.</p>
                            <p class="text-xs text-gray-400 mt-1">Click "+ Register Hardware Device" to add ZKTeco, Hikvision, or RFID machines.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- USB / CSV Log Uploader Card (1 col) -->
        <div class="bg-teal-50 dark:bg-teal-950/20 rounded-2xl p-6 border border-teal-200 dark:border-teal-800 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-2xl">📥</span>
                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white">Upload Offline USB Punch Logs</h3>
                </div>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    If your biometric machine is offline or disconnected from LAN, download the punch data via USB Flash Drive (.csv, .dat, .txt) and import it directly into the audit queue.
                </p>

                <div class="mt-4 p-3 rounded-xl bg-white dark:bg-gray-900 border border-teal-100 dark:border-teal-900 text-[11px] font-mono text-gray-500 space-y-1">
                    <strong class="text-teal-700 dark:text-teal-300 block">Expected CSV Format:</strong>
                    <div>Col 1: Hardware User ID (e.g., 101)</div>
                    <div>Col 2: Punch DateTime (YYYY-MM-DD HH:MM:SS)</div>
                    <div>Col 3: Punch Type (Check-In / Check-Out)</div>
                    <div>Col 4: Mode (Fingerprint / Face / RFID Card)</div>
                </div>
            </div>

            <form method="POST" action="{{ route('attendance.devices.uploadLogs') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Select Hardware Terminal</label>
                    <select name="biometric_device_id" class="w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2.5 text-gray-900 dark:text-white">
                        <option value="">-- Generic / Manual USB Import --</option>
                        @foreach($devices as $dev)
                            <option value="{{ $dev->id }}">{{ $dev->name }} ({{ $dev->location }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Select DAT/CSV Log File *</label>
                    <input type="file" name="log_file" required accept=".csv,.txt,.dat" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-teal-600 file:text-white hover:file:bg-teal-700 cursor-pointer bg-white dark:bg-gray-900 rounded-xl border border-gray-300 dark:border-gray-700" />
                </div>

                <x-button type="submit" variant="primary" class="w-full justify-center bg-teal-600 hover:bg-teal-700 font-extrabold py-2.5 shadow-md">
                    📥 Upload & Push to Audit Queue
                </x-button>
            </form>
        </div>
    </div>

    <!-- Section 2: Real-Time Hardware Punch Audit Logs Table -->
    <x-card class="p-0 overflow-hidden">
        <div class="p-6 bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h3 class="font-extrabold text-base text-gray-900 dark:text-white">🔍 Raw Hardware Punch Audit Feed</h3>
                <p class="text-xs text-gray-500 font-mono">Real-time biometric scans and RFID card swipes before calculation into payroll attendance.</p>
            </div>

            <!-- Filter Logs -->
            <form method="GET" action="{{ route('attendance.devices.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="device_id" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-1.5 text-gray-900 dark:text-white">
                    <option value="">All Devices</option>
                    @foreach($devices as $dev)
                        <option value="{{ $dev->id }}" {{ request('device_id') == $dev->id ? 'selected' : '' }}>{{ $dev->name }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-1.5 text-gray-900 dark:text-white">
                    <option value="">All Statuses</option>
                    @foreach(['Pending', 'Processed', 'Failed', 'Ignored'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>

                <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-1.5 text-gray-900 dark:text-white" />

                @if(request()->hasAny(['device_id', 'status', 'date']))
                    <a href="{{ route('attendance.devices.index') }}" class="text-xs text-gray-400 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Punch DateTime</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Device User ID</th>
                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Mapped Employee</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Verification Mode</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Scanner Source</th>
                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Sync Status</th>
            </x-slot>
            <x-slot name="body">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 font-mono text-xs">
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white font-sans">
                            {{ $log->punch_time->format('M d, Y') }} <span class="text-teal-600 dark:text-teal-400 font-mono font-extrabold ml-1">{{ $log->punch_time->format('H:i:s') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-extrabold text-indigo-600 dark:text-indigo-400 text-sm">
                            #{{ $log->device_user_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-sans">
                            @if($log->employee)
                                <span class="font-bold text-gray-900 dark:text-white text-sm block">{{ $log->employee->full_name }}</span>
                                <span class="text-[11px] text-gray-400 font-mono">{{ $log->employee->department->name ?? 'General' }}</span>
                            @else
                                <span class="text-rose-500 font-bold italic">⚠️ Unmapped (ID: {{ $log->device_user_id }})</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-sans">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700">
                                {{ match($log->verification_mode) {
                                    'Fingerprint' => '👆 Fingerprint',
                                    'Face'        => '🙂 Face Recognition',
                                    'RFID Card'   => '💳 RFID Card',
                                    default       => "💾 {$log->verification_mode}"
                                } }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-gray-500 font-sans">
                            {{ $log->device->name ?? 'USB Manual Upload' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-sans">
                            <div>
                                <x-badge :variant="match($log->status) {
                                    'Processed' => 'success',
                                    'Pending'   => 'warning',
                                    'Failed'    => 'danger',
                                    default     => 'gray'
                                }" size="xs">
                                    {{ $log->status }}
                                </x-badge>
                                @if($log->failure_reason)
                                    <span class="text-[10px] text-rose-500 block mt-1 truncate max-w-xs" title="{{ $log->failure_reason }}">{{ $log->failure_reason }}</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400 font-sans">
                            No biometric or RFID hardware punch logs recorded in the audit queue yet.
                        </td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
    <div class="mt-4">{{ $logs->links() }}</div>

    <!-- Register Device Modal -->
    <x-modal name="register-device-modal" maxWidth="md">
        <form method="POST" action="{{ route('attendance.devices.store') }}" class="p-6 text-left">
            @csrf
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Register Biometric or RFID Terminal</h3>
            <p class="text-xs text-gray-500 mb-4">Connect ZKTeco, Hikvision, Anviz, or eSSL fingerprint and face recognition hardware to HRMS.</p>

            <div class="space-y-4">
                <x-input label="Device Name / Identifier *" name="name" value="{{ old('name') }}" required placeholder="e.g. Main Gate Fingerprint Scanner, HQ Lobby Face Machine" />
                
                <div class="grid grid-cols-2 gap-4">
                    <x-input label="IP Address on LAN" name="ip_address" value="{{ old('ip_address') }}" placeholder="e.g. 192.168.1.201" />
                    <x-input label="Port *" type="number" name="port" value="{{ old('port', 4370) }}" required placeholder="4370" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Serial Number / MAC" name="serial_number" value="{{ old('serial_number') }}" placeholder="e.g. BGD928102931" />
                    <x-input label="Device Model" name="device_model" value="{{ old('device_model') }}" placeholder="e.g. ZKTeco K40, DS-K1T341" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Physical Location" name="location" value="{{ old('location', 'Main Gate') }}" placeholder="e.g. Entrance Gate 1, Floor 3" />
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Initial Status *</label>
                        <select name="status" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                            <option value="Active">Active & Online</option>
                            <option value="Offline">Offline / Standalone</option>
                            <option value="Maintenance">Under Maintenance</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                <x-button type="submit" variant="primary" class="bg-teal-600 hover:bg-teal-700 font-bold px-6">Register Scanner</x-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
