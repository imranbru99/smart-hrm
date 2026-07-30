<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BiometricDevice;
use App\Models\AttendanceDeviceLog;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BiometricDeviceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage attendance');
    }

    public function index(Request $request)
    {
        $devices = BiometricDevice::withCount('logs')->orderBy('name')->get();

        $logsQuery = AttendanceDeviceLog::with(['device', 'employee.department']);
        if ($request->filled('device_id')) {
            $logsQuery->where('biometric_device_id', $request->device_id);
        }
        if ($request->filled('status')) {
            $logsQuery->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $logsQuery->whereDate('punch_time', $request->date);
        }

        $logs = $logsQuery->orderBy('punch_time', 'desc')->paginate(20)->withQueryString();

        $totalDevices = BiometricDevice::count();
        $activeDevices = BiometricDevice::where('status', 'Active')->count();
        $pendingLogs = AttendanceDeviceLog::where('status', 'Pending')->count();
        $processedLogs = AttendanceDeviceLog::where('status', 'Processed')->count();

        return view('attendance.devices.index', compact(
            'devices', 'logs', 'totalDevices', 'activeDevices', 'pendingLogs', 'processedLogs'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:150',
            'ip_address'    => 'nullable|ip',
            'port'          => 'required|integer|min:1|max:65535',
            'serial_number' => 'nullable|string|max:100|unique:biometric_devices,serial_number',
            'device_model'  => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:150',
            'status'        => 'required|in:Active,Offline,Maintenance',
        ]);

        BiometricDevice::create($validated);

        return redirect()->back()->with('success', 'Biometric/RFID hardware device registered successfully.');
    }

    public function update(Request $request, BiometricDevice $device)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:150',
            'ip_address'    => 'nullable|ip',
            'port'          => 'required|integer|min:1|max:65535',
            'serial_number' => 'nullable|string|max:100|unique:biometric_devices,serial_number,' . $device->id,
            'device_model'  => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:150',
            'status'        => 'required|in:Active,Offline,Maintenance',
        ]);

        $device->update($validated);

        return redirect()->back()->with('success', 'Hardware device configuration updated.');
    }

    public function destroy(BiometricDevice $device)
    {
        $device->delete();
        return redirect()->back()->with('success', 'Biometric device unregistered from HRMS.');
    }

    /**
     * Upload manual CSV / DAT log files from offline biometric machines or USB drives.
     * Expected CSV columns: device_user_id, punch_time (YYYY-MM-DD HH:MM:SS), punch_type (optional), verification_mode (optional)
     */
    public function uploadLogs(Request $request)
    {
        $request->validate([
            'biometric_device_id' => 'nullable|exists:biometric_devices,id',
            'log_file'            => 'required|file|mimes:csv,txt,dat|max:10240',
        ]);

        $file = $request->file('log_file');
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->back()->with('error', 'Could not open the uploaded log file.');
        }

        $imported = 0;
        $row = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            $row++;
            // Skip header if non-numeric first col
            if ($row === 1 && !is_numeric(trim($data[0] ?? ''))) {
                continue;
            }

            $userId = trim($data[0] ?? '');
            $timeStr = trim($data[1] ?? '');
            if (empty($userId) || empty($timeStr)) continue;

            try {
                $punchTime = Carbon::parse($timeStr);
            } catch (\Exception $e) {
                continue;
            }

            $punchType = trim($data[2] ?? 'Check-In');
            $verMode = trim($data[3] ?? 'USB Upload');

            // Find employee by biometric_device_id or employee_code
            $emp = Employee::where('biometric_device_id', $userId)
                ->orWhere('employee_code', $userId)
                ->orWhere('id', $userId)
                ->first();

            AttendanceDeviceLog::create([
                'biometric_device_id' => $request->biometric_device_id,
                'device_user_id'      => $userId,
                'employee_id'         => $emp?->id,
                'punch_time'          => $punchTime,
                'punch_type'          => $punchType ?: 'Check-In',
                'verification_mode'   => $verMode ?: 'USB Upload',
                'status'              => 'Pending',
            ]);

            $imported++;
        }
        fclose($handle);

        if ($request->biometric_device_id) {
            BiometricDevice::where('id', $request->biometric_device_id)->update(['last_sync_at' => now()]);
        }

        return redirect()->back()->with('success', "Imported {$imported} raw punch logs from hardware file into audit queue.");
    }

    /**
     * Synchronization Engine: Converts Pending raw hardware punches into official Attendance records.
     */
    public function syncAndProcess(Request $request)
    {
        $pendingLogs = AttendanceDeviceLog::where('status', 'Pending')
            ->orderBy('punch_time', 'asc')
            ->get();

        if ($pendingLogs->isEmpty()) {
            return redirect()->back()->with('info', 'No pending hardware punch logs found to process.');
        }

        $processedCount = 0;
        $errorCount = 0;

        // Group logs by employee (or device_user_id) and date (YYYY-MM-DD)
        $groupedLogs = $pendingLogs->groupBy(function ($log) {
            return ($log->employee_id ?: "USER_{$log->device_user_id}") . '_' . $log->punch_time->format('Y-m-d');
        });

        DB::beginTransaction();
        try {
            foreach ($groupedLogs as $groupKey => $logs) {
                $firstLog = $logs->first();
                $employee = $firstLog->employee;

                // Try resolution if employee_id was missing
                if (!$employee) {
                    $employee = Employee::where('biometric_device_id', $firstLog->device_user_id)
                        ->orWhere('employee_code', $firstLog->device_user_id)
                        ->first();
                }

                if (!$employee) {
                    // Mark as failed
                    foreach ($logs as $log) {
                        $log->update([
                            'status'         => 'Failed',
                            'failure_reason' => "Employee not found for Hardware User ID: {$log->device_user_id}. Please map biometric_device_id on Employee profile.",
                        ]);
                        $errorCount++;
                    }
                    continue;
                }

                $dateStr = $firstLog->punch_time->format('Y-m-d');
                $earliestPunch = $logs->min('punch_time');
                $latestPunch = $logs->max('punch_time');

                // If only 1 punch occurred, assume clock_in
                $clockIn = $earliestPunch->format('H:i:s');
                $clockOut = ($latestPunch->gt($earliestPunch)) ? $latestPunch->format('H:i:s') : null;

                // Calculate work hours if both exist
                $totalHours = 0;
                if ($clockOut) {
                    $totalHours = round($earliestPunch->diffInMinutes($latestPunch) / 60, 2);
                }

                // Determine attendance status
                $status = 'Present';
                // Standard 09:00 threshold for Late arrival check
                if ($earliestPunch->format('H:i') > '09:15') {
                    $status = 'Late';
                }
                if ($totalHours > 0 && $totalHours < 4) {
                    $status = 'Half Day';
                }

                // Update or create official attendance record
                Attendance::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'date'        => $dateStr,
                    ],
                    [
                        'check_in'    => $clockIn,
                        'check_out'   => $clockOut,
                        'work_hours'  => $totalHours,
                        'status'      => $status,
                        'notes'       => "Synchronized from Hardware Biometric Scanner (Device ID: {$firstLog->device_user_id})",
                    ]
                );

                // Mark logs as processed
                foreach ($logs as $log) {
                    $log->update([
                        'employee_id' => $employee->id,
                        'status'      => 'Processed',
                        'failure_reason' => null,
                    ]);
                    $processedCount++;
                }
            }

            DB::commit();
            return redirect()->back()->with('success', "Hardware synchronization complete! Successfully processed {$processedCount} punch logs into employee attendance records. ({$errorCount} failed/unmapped).");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', "Error during biometric sync processing: " . $e->getMessage());
        }
    }
}
