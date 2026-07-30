<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $departmentId;
    protected $branchId;
    protected $status;

    public function __construct($departmentId = null, $branchId = null, $status = null)
    {
        $this->departmentId = $departmentId;
        $this->branchId = $branchId;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Employee::with(['department', 'designation', 'branch', 'manager'])->scoped();

        if ($this->departmentId) {
            $query->where('department_id', $this->departmentId);
        }
        if ($this->branchId) {
            $query->where('branch_id', $this->branchId);
        }
        if ($this->status) {
            $query->where('employment_status', $this->status);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'First Name',
            'Last Name',
            'Gender',
            'Date of Birth',
            'Department',
            'Designation',
            'Branch',
            'Reporting Manager',
            'Date of Joining',
            'Employment Status',
            'Work Phone',
            'Personal Email',
            'Bank Name',
            'Account Number',
            'Tax ID',
            'Active Status'
        ];
    }

    public function map($emp): array
    {
        return [
            $emp->employee_code,
            $emp->first_name,
            $emp->last_name,
            $emp->gender,
            $emp->date_of_birth ? $emp->date_of_birth->format('Y-m-d') : '',
            $emp->department->name ?? '',
            $emp->designation->name ?? '',
            $emp->branch->name ?? '',
            $emp->manager->full_name ?? '',
            $emp->date_of_joining ? $emp->date_of_joining->format('Y-m-d') : '',
            $emp->employment_status,
            $emp->work_phone,
            $emp->personal_email,
            $emp->bank_name,
            $emp->bank_account_number,
            $emp->tax_id_number,
            $emp->is_active ? 'Active' : 'Inactive'
        ];
    }
}
