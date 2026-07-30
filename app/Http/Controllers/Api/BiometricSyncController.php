<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BiometricDevice;
use App\Models\AttendanceDeviceLog;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BiometricSyncController extends Controller
{
    /**
     * REST API Endpoint for ZKTeco ADMS / Push SDK or desktop sync agents.
     * Accepts JSON array of punch logs:
     * [
     *   {"device_serial": "BGD928102931", "user_id": "101", "timestamp": "2026-07-25 08:55:20", "mode": "Fingerprint", "type": "Check-In"},
     *   ...
     * ]
     */
    public function pushLogs(Request $request)
    {
        $payload = $request->json()->all();
        if (empty($payload) || !is_array($payload)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid JSON payload format. Expected array of punch logs.'], 400);
        }

        $imported = 0;
        $deviceMap = [];

        foreach ($payload as $entry) {
            $serial = trim($entry['device_serial'] ?? '');
            $userId = trim($entry['user_id'] ?? '');
            $timeStr = trim($entry['timestamp'] ?? '');
            
            if (empty($userId) || empty($timeStr)) continue;

            try {
                $punchTime = Carbon::parse($timeStr);
            } catch (\Exception $e) {
                continue;
            }

            // Cache device lookup by serial
            $deviceId = null;
            if (!empty($serial)) {
                if (!isset($deviceMap[$serial])) {
                    $dev = BiometricDevice::firstOrCreate(
                        ['serial_number' => $serial],
                        [
                            'name'       => "Scanner ({$serial})",
                            'status'     => 'Active',
                            'ip_address' => $request->ip(),
                        ]
                    );
                    $dev->update(['last_sync_at' => now(), 'status' => 'Active', 'ip_address' => $request->ip()]);
                    $deviceMap[$serial] = $dev->id;
                }
                $deviceId = $deviceMap[$serial];
            }

            $emp = Employee::where('biometric_device_id', $userId)
                ->orWhere('employee_code', $userId)
                ->orWhere('id', $userId)
                ->first();

            AttendanceDeviceLog::create([
                'biometric_device_id' => $deviceId,
                'device_user_id'      => $userId,
                'employee_id'         => $emp?->id,
                'punch_time'          => $punchTime,
                'punch_type'          => trim($entry['type'] ?? 'Check-In'),
                'verification_mode'   => trim($entry['mode'] ?? 'Fingerprint'),
                'status'              => 'Pending',
            ]);

            $imported++;
        }

        return response()->json([
            'status'   => 'success',
            'message'  => "Successfully ingested {$imported} hardware punch logs into HRMS audit queue.",
            'received' => count($payload),
            'imported' => $imported,
        ], 200);
    }
}
