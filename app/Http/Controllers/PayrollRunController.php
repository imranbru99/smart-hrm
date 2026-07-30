<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\PayslipGeneratedNotification;

class PayrollRunController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage payroll');
    }

    public function index()
    {
        $runs = PayrollRun::with('processor')->withCount('payslips')->orderBy('year', 'desc')->orderBy('month', 'desc')->paginate(15);
        return view('payroll.runs.index', compact('runs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|string|size:2',
            'year'  => 'required|integer|min:2020|max:2035',
            'title' => 'required|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $exists = PayrollRun::where('month', $validated['month'])->where('year', $validated['year'])->exists();
        if ($exists) {
            return redirect()->back()->with('error', "A payroll run for month {$validated['month']}/{$validated['year']} already exists.");
        }

        DB::beginTransaction();
        try {
            $run = PayrollRun::create([
                'month'        => $validated['month'],
                'year'         => $validated['year'],
                'title'        => $validated['title'],
                'status'       => 'Draft',
                'processed_by' => Auth::id(),
                'notes'        => $validated['notes'] ?? null,
            ]);

            $employees = Employee::with('salaryStructure')
                ->where('is_active', true)
                ->whereHas('salaryStructure', function ($q) {
                    $q->where('is_active', true);
                })->get();

            if ($employees->isEmpty()) {
                DB::rollBack();
                return redirect()->back()->with('error', 'No active employees with active salary structures found to process payroll.');
            }

            $startDate = Carbon::createFromDate($validated['year'], (int)$validated['month'], 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            foreach ($employees as $emp) {
                $struct = $emp->salaryStructure;

                // Query attendance summary for the month
                $attendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                    ->get();

                $presentCount = $attendances->where('status', 'Present')->count();
                $halfDayCount = $attendances->where('status', 'Half Day')->count();
                $lateCount = $attendances->where('status', 'Late')->count();
                $leaveCount = $attendances->where('status', 'Leave')->count();
                $absentCount = $attendances->where('status', 'Absent')->count();

                // Effective present days
                $presentDays = $presentCount + $lateCount + ($halfDayCount * 0.5);
                
                // Assume 30 working days standard monthly divisor
                $workingDays = 30;
                $unpaidAbsentDays = max(0, $workingDays - ($presentDays + $leaveCount));
                
                // Loss of pay calculation
                $perDayRate = $struct->basic_salary / $workingDays;
                $lopDeduction = round($unpaidAbsentDays * $perDayRate, 2);

                $allowances = $struct->total_allowances;
                $deductions = $struct->total_deductions;
                $netPayable = round($struct->basic_salary + $allowances - $deductions - $lopDeduction, 2);

                Payslip::create([
                    'payroll_run_id'        => $run->id,
                    'employee_id'           => $emp->id,
                    'payslip_number'        => Payslip::generateNumber($validated['month'], $validated['year']),
                    'month'                 => $validated['month'],
                    'year'                  => $validated['year'],
                    'basic_salary'          => $struct->basic_salary,
                    'total_allowances'      => $allowances,
                    'total_deductions'      => $deductions,
                    'loss_of_pay_deduction' => $lopDeduction,
                    'net_payable'           => $netPayable,
                    'working_days'          => $workingDays,
                    'present_days'          => $presentDays,
                    'leave_days'            => $leaveCount,
                    'absent_days'           => $unpaidAbsentDays,
                    'payment_method'        => 'Bank Transfer',
                    'payment_status'        => 'Pending',
                ]);
            }

            $run->recalculateTotals();
            DB::commit();

            return redirect()->route('payroll.runs.show', $run)->with('success', "Payroll run generated successfully with {$employees->count()} employee payslips.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', "Error generating payroll: " . $e->getMessage());
        }
    }

    public function show(PayrollRun $payrollRun)
    {
        $payrollRun->load(['payslips.employee.department', 'payslips.employee.designation', 'processor']);
        return view('payroll.runs.show', compact('payrollRun'));
    }

    public function updateStatus(Request $request, PayrollRun $payrollRun)
    {
        $validated = $request->validate([
            'status'    => 'required|in:Processed,Paid',
            'paid_date' => 'nullable|date',
        ]);

        $payrollRun->status = $validated['status'];
        if ($validated['status'] === 'Paid') {
            $payrollRun->paid_date = $validated['paid_date'] ?? date('Y-m-d');
            
            // Mark all payslips as paid
            $payrollRun->payslips()->update([
                'payment_status' => 'Paid',
                'paid_at'        => Carbon::now(),
            ]);

            // Notify employees
            foreach ($payrollRun->payslips as $payslip) {
                if ($payslip->employee && $payslip->employee->user) {
                    $payslip->employee->user->notify(new PayslipGeneratedNotification($payslip));
                }
            }
        }
        $payrollRun->save();

        return redirect()->back()->with('success', "Payroll batch status updated to '{$validated['status']}'.");
    }

    public function destroy(PayrollRun $payrollRun)
    {
        if ($payrollRun->status === 'Paid') {
            return redirect()->back()->with('error', 'Cannot delete a paid payroll run.');
        }

        $payrollRun->delete();
        return redirect()->route('payroll.runs.index')->with('success', 'Payroll batch deleted successfully.');
    }
}
