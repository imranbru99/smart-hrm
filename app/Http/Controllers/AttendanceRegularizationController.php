<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRegularization;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceRegularizationController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view attendance');
    }

    public function index(Request $request)
    {
        $query = AttendanceRegularization::with(['employee.department', 'reviewer'])->scoped();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default show pending first, then recent
            $query->orderByRaw("FIELD(status, 'Pending', 'Approved', 'Rejected')");
        }

        $regularizations = $query->orderBy('date', 'desc')->paginate(15)->withQueryString();

        return view('attendance.regularizations', compact('regularizations'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'Your user account is not linked to an employee profile.');
        }

        $validated = $request->validate([
            'date'                => 'required|date|before_or_equal:today',
            'requested_check_in'  => 'required',
            'requested_check_out' => 'required',
            'reason'              => 'required|string|max:500',
        ]);

        // Find existing attendance if any
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', Carbon::parse($validated['date'])->format('Y-m-d'))
            ->first();

        // Check if pending request already exists for this date
        $existingReq = AttendanceRegularization::where('employee_id', $employee->id)
            ->where('date', Carbon::parse($validated['date'])->format('Y-m-d'))
            ->where('status', 'Pending')
            ->exists();

        if ($existingReq) {
            return redirect()->back()->with('error', 'You already have a pending regularization request for this date.');
        }

        AttendanceRegularization::create([
            'attendance_id'       => $attendance ? $attendance->id : null,
            'employee_id'         => $employee->id,
            'date'                => Carbon::parse($validated['date'])->format('Y-m-d'),
            'requested_check_in'  => $validated['requested_check_in'],
            'requested_check_out' => $validated['requested_check_out'],
            'reason'              => $validated['reason'],
            'status'              => 'Pending',
        ]);

        return redirect()->route('attendance.regularizations.index')->with('success', 'Attendance regularization request submitted successfully.');
    }

    public function updateStatus(Request $request, AttendanceRegularization $regularization)
    {
        // Must have approve attendance permission or be manager
        if (!Auth::user()->can('approve attendance') && !Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager'])) {
            abort(403, 'Unauthorized to review regularization requests.');
        }

        $validated = $request->validate([
            'status'       => 'required|in:Approved,Rejected',
            'review_notes' => 'nullable|string|max:500',
        ]);

        $regularization->update([
            'status'       => $validated['status'],
            'reviewed_by'  => Auth::id(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        if ($validated['status'] === 'Approved') {
            // Update or create Attendance record
            $attendance = Attendance::firstOrNew([
                'employee_id' => $regularization->employee_id,
                'date'        => $regularization->date->format('Y-m-d'),
            ]);

            $attendance->check_in = $regularization->requested_check_in;
            $attendance->check_out = $regularization->requested_check_out;
            $attendance->is_regularized = true;
            $attendance->status = 'Present';
            
            $attendance->calculateWorkHours(config('hrm.working_hours.daily_hours', 8.0));
            $attendance->save();

            // Link attendance_id if it was new
            if (!$regularization->attendance_id) {
                $regularization->update(['attendance_id' => $attendance->id]);
            }
        }

        return redirect()->route('attendance.regularizations.index')->with('success', "Regularization request {$validated['status']} successfully.");
    }
}
