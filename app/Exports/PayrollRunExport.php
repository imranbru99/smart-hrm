<?php

namespace App\Exports;

use App\Models\PayrollRun;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayrollRunExport implements FromCollection, WithHeadings, WithMapping
{
    protected $payrollRun;

    public function __construct(PayrollRun $payrollRun)
    {
        $this->payrollRun = $payrollRun;
    }

    public function collection()
    {
        return $this->payrollRun->payslips()->with(['employee.department', 'employee.designation'])->get();
    }

    public function headings(): array
    {
        return [
            'Payslip No',
            'Employee Code',
            'Full Name',
            'Department',
            'Designation',
            'Bank Name',
            'Bank Account No',
            'Present Days',
            'Leave Days',
            'Absent / LOP Days',
            'Basic Salary',
            'Total Allowances',
            'Total Deductions',
            'LOP Deduction',
            'Net Payable',
            'Payment Status',
        ];
    }

    public function map($payslip): array
    {
        return [
            $payslip->payslip_number,
            $payslip->employee->employee_code,
            $payslip->employee->full_name,
            $payslip->employee->department->name ?? 'N/A',
            $payslip->employee->designation->name ?? 'N/A',
            $payslip->employee->bank_name ?? 'N/A',
            $payslip->employee->bank_account_number ?? 'N/A',
            $payslip->present_days,
            $payslip->leave_days,
            $payslip->absent_days,
            $payslip->basic_salary,
            $payslip->total_allowances,
            $payslip->total_deductions,
            $payslip->loss_of_pay_deduction,
            $payslip->net_payable,
            $payslip->payment_status,
        ];
    }
}
