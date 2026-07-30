<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payslip;
use App\Models\PayrollRun;
use App\Exports\PayrollRunExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PayslipController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view payroll');
    }

    public function index(Request $request)
    {
        $query = Payslip::with(['employee.department', 'employee.designation', 'payrollRun'])->scoped();

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $payslips = $query->orderBy('year', 'desc')->orderBy('month', 'desc')->paginate(15)->withQueryString();

        return view('payroll.payslips.index', compact('payslips'));
    }

    public function show(Payslip $payslip)
    {
        // Enforce scoping
        $allowedIds = Payslip::scoped()->pluck('id');
        if (!$allowedIds->contains($payslip->id)) {
            abort(403, 'Unauthorized to view this payslip.');
        }

        $payslip->load(['employee.department', 'employee.designation', 'employee.branch', 'payrollRun']);
        return view('payroll.payslips.show', compact('payslip'));
    }

    public function downloadPdf(Payslip $payslip)
    {
        $allowedIds = Payslip::scoped()->pluck('id');
        if (!$allowedIds->contains($payslip->id)) {
            abort(403, 'Unauthorized to download this payslip.');
        }

        $payslip->load(['employee.department', 'employee.designation', 'employee.branch', 'payrollRun']);
        
        $pdf = Pdf::loadView('payroll.payslips.pdf', compact('payslip'));
        return $pdf->download("Payslip-{$payslip->payslip_number}.pdf");
    }

    public function exportExcel(PayrollRun $payrollRun)
    {
        return Excel::download(new PayrollRunExport($payrollRun), "Payroll-Batch-{$payrollRun->title}-{$payrollRun->year}{$payrollRun->month}.xlsx");
    }
}
