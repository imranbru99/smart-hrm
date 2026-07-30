<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\AttendanceRegularization;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\Goal;
use App\Models\PerformanceReview;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $currentMonth = $today->format('m');
        $currentYear = $today->format('Y');

        // 1. SUPER ADMIN / HR ADMIN DASHBOARD DATA
        if ($user->hasRole(['Super Admin', 'HR Admin'])) {
            $totalEmployees = Employee::where('status', 'Active')->count();
            $todayPresent = Attendance::whereDate('date', $today)->whereIn('status', ['Present', 'Late', 'Half Day'])->count();
            $attendanceRate = $totalEmployees > 0 ? round(($todayPresent / $totalEmployees) * 100) : 0;
            
            $pendingLeaves = LeaveRequest::where('status', 'Pending')->count();
            $pendingRegularizations = AttendanceRegularization::where('status', 'Pending')->count();
            $openJobs = JobPosting::where('status', 'Open')->count();
            $totalCandidates = JobApplication::whereNotIn('status', ['Hired', 'Rejected'])->count();

            // Chart 1: Headcount by Department
            $departments = Department::withCount('employees')->get();
            $deptNames = $departments->pluck('name')->toJson();
            $deptCounts = $departments->pluck('employees_count')->toJson();

            // Chart 2: Payroll Expense Trend (Last 6 months)
            $payrollMonths = [];
            $grossTotals = [];
            $netTotals = [];
            for ($i = 5; $i >= 0; $i--) {
                $m = Carbon::now()->subMonths($i);
                $run = PayrollRun::where('month', $m->format('m'))->where('year', $m->format('Y'))->first();
                $payrollMonths[] = $m->format('M Y');
                $grossTotals[] = $run ? round($run->total_gross, 2) : 0;
                $netTotals[] = $run ? round($run->total_net, 2) : 0;
            }

            // Feeds & Lists
            $recentLeaves = LeaveRequest::with(['employee.department', 'leaveType'])->where('status', 'Pending')->latest()->take(5)->get();
            $recentRegularizations = AttendanceRegularization::with('employee')->where('status', 'Pending')->latest()->take(5)->get();
            
            // Upcoming Birthdays this month
            $upcomingBirthdays = Employee::where('status', 'Active')
                ->whereRaw('MONTH(date_of_birth) = ?', [$today->month])
                ->orderByRaw('DAY(date_of_birth) ASC')
                ->take(5)
                ->get();

            // Today's Clock In Feed
            $todayAttendance = Attendance::with('employee.department')
                ->whereDate('date', $today)
                ->orderBy('clock_in', 'desc')
                ->take(6)
                ->get();

            return view('dashboard.admin', compact(
                'totalEmployees', 'todayPresent', 'attendanceRate', 'pendingLeaves', 'pendingRegularizations',
                'openJobs', 'totalCandidates', 'deptNames', 'deptCounts', 'payrollMonths', 'grossTotals',
                'netTotals', 'recentLeaves', 'recentRegularizations', 'upcomingBirthdays', 'todayAttendance'
            ));
        }

        // 2. MANAGER DASHBOARD DATA
        if ($user->hasRole('Manager')) {
            $managerEmp = Employee::where('user_id', $user->id)->first();
            $deptId = $managerEmp ? $managerEmp->department_id : null;

            $teamEmployees = Employee::where('department_id', $deptId)->where('status', 'Active')->get();
            $teamSize = $teamEmployees->count();
            $teamIds = $teamEmployees->pluck('id');

            $todayTeamPresent = Attendance::whereIn('employee_id', $teamIds)->whereDate('date', $today)->whereIn('status', ['Present', 'Late', 'Half Day'])->count();
            $teamAttendanceRate = $teamSize > 0 ? round(($todayTeamPresent / $teamSize) * 100) : 0;
            
            $teamPendingLeaves = LeaveRequest::whereIn('employee_id', $teamIds)->where('status', 'Pending')->count();
            $teamActiveGoals = Goal::whereIn('employee_id', $teamIds)->where('status', 'In Progress')->count();

            // Feeds
            $recentTeamLeaves = LeaveRequest::with(['employee', 'leaveType'])->whereIn('employee_id', $teamIds)->where('status', 'Pending')->latest()->take(5)->get();
            $todayTeamAttendance = Attendance::with('employee')->whereIn('employee_id', $teamIds)->whereDate('date', $today)->get();
            $teamGoals = Goal::with('employee')->whereIn('employee_id', $teamIds)->whereIn('status', ['In Progress', 'Completed'])->latest()->take(5)->get();

            return view('dashboard.manager', compact(
                'teamSize', 'todayTeamPresent', 'teamAttendanceRate', 'teamPendingLeaves', 'teamActiveGoals',
                'recentTeamLeaves', 'todayTeamAttendance', 'teamGoals', 'teamEmployees'
            ));
        }

        // 3. EMPLOYEE SELF-SERVICE DASHBOARD DATA
        $employee = Employee::with(['department', 'designation'])->where('user_id', $user->id)->first();
        if (!$employee) {
            return view('dashboard.fallback');
        }

        // Attendance stats this month
        $monthPresent = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->whereIn('status', ['Present', 'Late', 'Half Day'])
            ->count();

        // Today's attendance record for quick clock in/out
        $todayRecord = Attendance::where('employee_id', $employee->id)->whereDate('date', $today)->first();

        // Leave Balances
        $leaveBalances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', $currentYear)
            ->get();

        // Latest Payslip
        $latestPayslip = Payslip::where('employee_id', $employee->id)->orderBy('year', 'desc')->orderBy('month', 'desc')->first();

        // Active Goals
        $myGoals = Goal::where('employee_id', $employee->id)->where('status', 'In Progress')->take(4)->get();
        
        // Recent Attendance logs
        $recentAttendance = Attendance::where('employee_id', $employee->id)->orderBy('date', 'desc')->take(5)->get();

        // Upcoming Approved Leaves
        $upcomingLeaves = LeaveRequest::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('status', 'Approved')
            ->whereDate('start_date', '>=', $today)
            ->orderBy('start_date', 'asc')
            ->take(3)
            ->get();

        return view('dashboard.employee', compact(
            'employee', 'monthPresent', 'todayRecord', 'leaveBalances', 'latestPayslip',
            'myGoals', 'recentAttendance', 'upcomingLeaves'
        ));
    }
}
