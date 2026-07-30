<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view attendance')->only(['index', 'report']);
        $this->middleware('can:manage attendance')->only(['store', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        // AJAX / JSON request for FullCalendar events
        if ($request->ajax() || $request->wantsJson() || $request->filled('calendar_events')) {
            $start = $request->filled('start') ? Carbon::parse($request->start) : $date->copy()->startOfMonth();
            $end = $request->filled('end') ? Carbon::parse($request->end) : $date->copy()->endOfMonth();

            $attendances = Attendance::with('employee')->scoped()
                ->whereBetween('date', [$start, $end])
                ->get();

            $events = $attendances->map(function ($att) {
                $color = match ($att->status) {
                    'Present' => '#10B981', // emerald
                    'Late'    => '#F59E0B', // amber
                    'Absent'  => '#EF4444', // rose
                    'Half Day'=> '#3B82F6', // blue
                    'Leave'   => '#8B5CF6', // purple
                    'Holiday' => '#6B7280', // gray
                    default   => '#6366F1',
                };

                return [
                    'id'    => $att->id,
                    'title' => ($att->employee->full_name ?? 'Emp') . ' (' . $att->status . ')',
                    'start' => $att->date->format('Y-m-d'),
                    'color' => $color,
                    'extendedProps' => [
                        'checkIn' => $att->check_in,
                        'checkOut'=> $att->check_out,
                        'workHours'=> $att->work_hours,
                        'status'  => $att->status,
                    ],
                ];
            });

            return response()->json($events);
        }

        // Daily Log Query
        $query = Attendance::with(['employee.department', 'employee.designation'])->scoped()
            ->where('date', $date->format('Y-m-d'));

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $attendances = $query->paginate(15)->withQueryString();

        // Check-in status for currently logged in employee
        $myAttendanceToday = null;
        if (Auth::user()->employee) {
            $myAttendanceToday = Attendance::firstOrCreate(
                [
                    'employee_id' => Auth::user()->employee->id,
                    'date'        => Carbon::today()->format('Y-m-d'),
                ],
                [
                    'status'      => 'Absent',
                    'work_hours'  => 0,
                ]
            );
        }

        // Summary Statistics for the selected day (scoped to user's team/permission)
        $scopedEmpIds = Employee::scoped()->where('is_active', true)->pluck('id');
        $totalTeamEmployees = $scopedEmpIds->count();
        $presentToday = Attendance::whereIn('employee_id', $scopedEmpIds)->where('date', $date->format('Y-m-d'))->whereIn('status', ['Present', 'Late'])->count();
        $lateToday = Attendance::whereIn('employee_id', $scopedEmpIds)->where('date', $date->format('Y-m-d'))->where('status', 'Late')->count();
        $onLeaveToday = Attendance::whereIn('employee_id', $scopedEmpIds)->where('date', $date->format('Y-m-d'))->where('status', 'Leave')->count();

        $employees = Employee::scoped()->where('is_active', true)->orderBy('first_name')->get();

        return view('attendance.index', compact(
            'attendances',
            'date',
            'myAttendanceToday',
            'totalTeamEmployees',
            'presentToday',
            'lateToday',
            'onLeaveToday',
            'employees'
        ));
    }

    public function clockIn(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'Your user account is not linked to an employee profile.');
        }

        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now()->format('H:i:s');

        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'date'        => $today,
        ]);

        if ($attendance->check_in) {
            return redirect()->back()->with('warning', 'You have already clocked in for today.');
        }

        $attendance->check_in = $now;
        $attendance->ip_address = $request->ip();
        $attendance->status = 'Present';
        
        // Calculate late arrival against config working hours
        $attendance->checkLateArrival(config('hrm.working_hours.start', '09:00:00'), config('hrm.working_hours.grace_minutes', 15));
        $attendance->save();

        return redirect()->back()->with('success', "Clocked In successfully at " . Carbon::parse($now)->format('h:i A') . " ({$attendance->status}).");
    }

    public function clockOut(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->back()->with('error', 'Your user account is not linked to an employee profile.');
        }

        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now()->format('H:i:s');

        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if (!$attendance || !$attendance->check_in) {
            return redirect()->back()->with('error', 'You must clock in first before clocking out.');
        }

        $attendance->check_out = $now;
        $attendance->calculateWorkHours(config('hrm.working_hours.daily_hours', 8.0));
        $attendance->save();

        return redirect()->back()->with('success', "Clocked Out successfully at " . Carbon::parse($now)->format('h:i A') . ". Total work hours: {$attendance->work_hours} hrs.");
    }

    public function report(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $employees = Employee::with(['department', 'designation'])->scoped()->where('is_active', true)->orderBy('first_name')->get();
        $empIds = $employees->pluck('id');

        // Fetch all attendances for the month mapped by [employee_id][day]
        $attendanceRecords = Attendance::whereIn('employee_id', $empIds)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get()
            ->groupBy('employee_id')
            ->map(function ($items) {
                return $items->keyBy(function ($att) {
                    return Carbon::parse($att->date)->day;
                });
            });

        return view('attendance.report', compact('employees', 'attendanceRecords', 'year', 'month', 'daysInMonth', 'startDate'));
    }
}
