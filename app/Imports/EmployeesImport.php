<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Branch;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class EmployeesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['first_name']) || empty($row['last_name'])) {
            return null;
        }

        $departmentId = null;
        if (!empty($row['department'])) {
            $dept = Department::firstOrCreate(['name' => trim($row['department'])]);
            $departmentId = $dept->id;
        }

        $designationId = null;
        if (!empty($row['designation'])) {
            $desig = Designation::firstOrCreate([
                'name' => trim($row['designation']),
                'department_id' => $departmentId
            ]);
            $designationId = $desig->id;
        }

        $branchId = null;
        if (!empty($row['branch'])) {
            $branch = Branch::firstOrCreate(['name' => trim($row['branch'])]);
            $branchId = $branch->id;
        }

        $code = !empty($row['employee_code']) ? trim($row['employee_code']) : Employee::generateCode();

        return new Employee([
            'employee_code'       => $code,
            'first_name'          => trim($row['first_name']),
            'last_name'           => trim($row['last_name']),
            'gender'              => $row['gender'] ?? 'Other',
            'date_of_birth'       => !empty($row['date_of_birth']) ? Carbon::parse($row['date_of_birth']) : null,
            'department_id'       => $departmentId,
            'designation_id'      => $designationId,
            'branch_id'           => $branchId,
            'date_of_joining'     => !empty($row['date_of_joining']) ? Carbon::parse($row['date_of_joining']) : Carbon::today(),
            'employment_status'   => $row['employment_status'] ?? 'Probation',
            'work_phone'          => $row['work_phone'] ?? null,
            'personal_email'      => $row['personal_email'] ?? null,
            'bank_name'           => $row['bank_name'] ?? null,
            'bank_account_number' => $row['account_number'] ?? null,
            'tax_id_number'       => $row['tax_id'] ?? null,
            'is_active'           => true,
        ]);
    }
}
