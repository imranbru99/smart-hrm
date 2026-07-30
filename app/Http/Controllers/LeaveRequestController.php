<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Notifications\LeaveRequestedNotification;
use App\Notifications\LeaveStatusUpdatedNotification;

class LeaveRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view leaves');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $year = date('Y');

        // AJAX / JSON request for FullCalendar events
        if ($request->ajax() || $request->wantsJson() || $request->filled('calendar_events')) {
            $start = $request->filled('start') ? Carbon::parse($request->start) : Carbon::now()->startOfMonth();
            $end = $request->filled('end') ? Carbon::parse($request->end) : Carbon::now()->endOfMonth();

            $requests = LeaveRequest::with(['employee', 'leaveType'])->scoped()
                ->whereIn('status', ['Approved', 'Pending'])
                ->where(function ($q) use ($start, $end) {
                    $q->whereBetween('start_date', [$start, $end])
                      ->orWhereBetween('end_date', [$start, $end]);
                })->get();

            $events = $requests->map(function ($lr) {
                $color = $lr->status === 'Approved' ? '#8B5CF6' : '#F59E0B'; // purple vs amber
                return [
                    'id'    => $lr->id,
                    'title' => ($lr->employee->full_name ?? 'Emp') . ' - ' . ($lr->leaveType->name ?? 'Leave') . " ({$lr->status})",
                    'start' => $lr->start_date->format('Y-m-d'),
                    'end'   => $lr->end_date->copy()->addDay()->format('Y-m-d'), // FullCalendar end is exclusive
                    'color' => $color,
                    'extendedProps' => [
                        'status' => $lr->status,
                        'reason' => $lr->reason,
                        'type'   => $lr->leaveType->name ?? 'Leave',
                        'days'   => $lr->total_days,
                    ],
                ];
            });

            return response()->json($events);
        }

        // Initialize and fetch personal balances if employee is logged in
        $myBalances = collect();
        if ($user->employee) {
            LeaveBalance::initializeForEmployee($user->employee, $year);
            $myBalances = LeaveBalance::with('leaveType')
                ->where('employee_id', $user->employee->id)
                ->where('year', $year)
                ->get();
        }

        // Leave Types for modal dropdown
        $leaveTypes = LeaveType::where('is_active', true)->get();

        // Query Leave Requests
        $query = LeaveRequest::with(['employee.department', 'leaveType', 'reviewer'])->scoped();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->orderByRaw("FIELD(status, 'Pending', 'Approved', 'Rejected', 'Cancelled')");
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        $leaveRequests = $query->orderBy('start_date', 'desc')->paginate(15)->withQueryString();

        return view('leaves.index', compact('leaveRequests', 'myBalances', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'Your user account is not linked to an employee profile.');
        }

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'reason'        => 'required|string|max:500',
            'attachment'    => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);

        if ($leaveType->requires_attachment && !$request->hasFile('attachment')) {
            return redirect()->back()->withErrors(['attachment' => "The {$leaveType->name} policy requires supporting documentation (e.g., medical certificate)."])->withInput();
        }

        // Calculate weekdays in range
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $totalDays = 0;

        $period = CarbonPeriod::create($start, $end);
        foreach ($period as $date) {
            if (!$date->isWeekend()) {
                $totalDays++;
            }
        }

        if ($totalDays <= 0) {
            return redirect()->back()->with('error', 'Selected leave range falls entirely on weekends/non-working days.');
        }

        // Check balance
        $year = $start->year;
        LeaveBalance::initializeForEmployee($employee, $year);
        $balance = LeaveBalance::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('year', $year)
            ->first();

        if ($balance && $balance->remaining_days < $totalDays) {
            return redirect()->back()->with('error', "Insufficient leave balance. You requested {$totalDays} working days, but only have {$balance->remaining_days} remaining days for {$leaveType->name}.");
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store("leaves/{$employee->id}", 'public');
        }

        $leaveRequest = LeaveRequest::create([
            'employee_id'     => $employee->id,
            'leave_type_id'   => $leaveType->id,
            'start_date'      => $start->format('Y-m-d'),
            'end_date'        => $end->format('Y-m-d'),
            'total_days'      => $totalDays,
            'reason'          => $validated['reason'],
            'attachment_path' => $attachmentPath,
            'status'          => 'Pending',
        ]);

        // Add to pending days on balance
        if ($balance) {
            $balance->increment('pending_days', $totalDays);
        }

        // Notify HR Admins and Department Managers
        $notifiableUsers = User::role(['Super Admin', 'HR Admin'])->get();
        if ($employee->department_id) {
            $managerEmployees = Employee::where('department_id', $employee->department_id)->whereNotNull('user_id')->get();
            foreach ($managerEmployees as $mEmp) {
                if ($mEmp->user && $mEmp->user->hasRole('Manager')) {
                    $notifiableUsers->push($mEmp->user);
                }
            }
        }
        foreach ($notifiableUsers->unique('id') as $u) {
            if ($u->id !== Auth::id()) {
                $u->notify(new LeaveRequestedNotification($leaveRequest));
            }
        }

        return redirect()->route('leaves.index')->with('success', "Leave request for {$totalDays} working days submitted successfully.");
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest)
    {
        // Must have approve leaves permission or be manager
        if (!Auth::user()->can('approve leaves') && !Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager'])) {
            abort(403, 'Unauthorized to review leave requests.');
        }

        $validated = $request->validate([
            'status'       => 'required|in:Approved,Rejected',
            'review_notes' => 'nullable|string|max:500',
        ]);

        if ($leaveRequest->status !== 'Pending') {
            return redirect()->back()->with('error', 'This leave request has already been reviewed.');
        }

        $leaveRequest->update([
            'status'       => $validated['status'],
            'reviewed_by'  => Auth::id(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', Carbon::parse($leaveRequest->start_date)->year)
            ->first();

        if ($balance) {
            // Deduct from pending_days first
            $balance->decrement('pending_days', $leaveRequest->total_days);

            if ($validated['status'] === 'Approved') {
                $balance->increment('used_days', $leaveRequest->total_days);
            }
        }

        // If approved, mark Attendance records as 'Leave' for weekdays in range
        if ($validated['status'] === 'Approved') {
            $period = CarbonPeriod::create($leaveRequest->start_date, $leaveRequest->end_date);
            foreach ($period as $date) {
                if (!$date->isWeekend()) {
                    Attendance::updateOrCreate(
                        [
                            'employee_id' => $leaveRequest->employee_id,
                            'date'        => $date->format('Y-m-d'),
                        ],
                        [
                            'status'      => 'Leave',
                            'work_hours'  => 0,
                            'notes'       => "On {$leaveRequest->leaveType->name}",
                        ]
                    );
                }
            }
        }

        // Notify employee
        if ($leaveRequest->employee->user) {
            $leaveRequest->employee->user->notify(new LeaveStatusUpdatedNotification($leaveRequest));
        }

        return redirect()->back()->with('success', "Leave request {$validated['status']} successfully.");
    }
}
