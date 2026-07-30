<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\PayrollRun;
use App\Models\Payslip;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view reports');
    }

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'attendance');
        $departments = Department::orderBy('name')->get();
        
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $departmentId = $request->get('department_id');

        $data = [];

        if ($tab === 'attendance') {
            $query = Employee::with(['department', 'designation'])->where('status', 'Active');
            if ($departmentId) {
                $query->where('department_id', $departmentId);
            }
            $employees = $query->orderBy('first_name')->get();

            // Calculate attendance stats for each employee in that month/year
            foreach ($employees as $emp) {
                $presents = Attendance::where('employee_id', $emp->id)
                    ->whereMonth('date', $month)->whereYear('date', $year)
                    ->whereIn('status', ['Present', 'Late'])->count();
                $lates = Attendance::where('employee_id', $emp->id)
                    ->whereMonth('date', $month)->whereYear('date', $year)
                    ->where('status', 'Late')->count();
                $halfDays = Attendance::where('employee_id', $emp->id)
                    ->whereMonth('date', $month)->whereYear('date', $year)
                    ->where('status', 'Half Day')->count();
                $absents = Attendance::where('employee_id', $emp->id)
                    ->whereMonth('date', $month)->whereYear('date', $year)
                    ->where('status', 'Absent')->count();
                $totalHours = Attendance::where('employee_id', $emp->id)
                    ->whereMonth('date', $month)->whereYear('date', $year)
                    ->sum('total_hours');

                $data[] = (object)[
                    'employee'   => $emp,
                    'presents'   => $presents,
                    'lates'      => $lates,
                    'halfDays'   => $halfDays,
                    'absents'    => $absents,
                    'totalHours' => round($totalHours, 1),
                ];
            }
        } elseif ($tab === 'payroll') {
            $query = Payslip::with(['employee.department', 'employee.designation'])
                ->where('month', $month)
                ->where('year', $year);

            if ($departmentId) {
                $query->whereHas('employee', function($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            }

            $data = $query->get();
        } elseif ($tab === 'leaves') {
            $query = Employee::with(['department', 'leaveBalances.leaveType'])->where('status', 'Active');
            if ($departmentId) {
                $query->where('department_id', $departmentId);
            }
            $data = $query->orderBy('first_name')->get();
        }

        return view('reports.index', compact('tab', 'departments', 'month', 'year', 'departmentId', 'data'));
    }
}
