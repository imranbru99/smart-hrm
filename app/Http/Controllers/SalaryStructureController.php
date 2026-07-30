<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalaryStructure;
use App\Models\Employee;

class SalaryStructureController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage payroll');
    }

    public function index(Request $request)
    {
        $employees = Employee::with(['department', 'designation', 'salaryStructure'])
            ->where('is_active', true)
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return view('payroll.structures.index', compact('employees'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'basic_salary'         => 'required|numeric|min:0',
            'house_rent_allowance' => 'nullable|numeric|min:0',
            'medical_allowance'    => 'nullable|numeric|min:0',
            'transport_allowance'  => 'nullable|numeric|min:0',
            'other_allowance'      => 'nullable|numeric|min:0',
            'tax_deduction'        => 'nullable|numeric|min:0',
            'provident_fund'       => 'nullable|numeric|min:0',
            'other_deduction'      => 'nullable|numeric|min:0',
            'effective_date'       => 'nullable|date',
            'is_active'            => 'boolean',
        ]);

        $structure = SalaryStructure::firstOrNew(['employee_id' => $employee->id]);
        
        $structure->basic_salary = $validated['basic_salary'];
        $structure->house_rent_allowance = $validated['house_rent_allowance'] ?? 0;
        $structure->medical_allowance = $validated['medical_allowance'] ?? 0;
        $structure->transport_allowance = $validated['transport_allowance'] ?? 0;
        $structure->other_allowance = $validated['other_allowance'] ?? 0;
        $structure->tax_deduction = $validated['tax_deduction'] ?? 0;
        $structure->provident_fund = $validated['provident_fund'] ?? 0;
        $structure->other_deduction = $validated['other_deduction'] ?? 0;
        $structure->effective_date = $validated['effective_date'] ?? date('Y-m-d');
        $structure->is_active = $request->boolean('is_active', true);

        $structure->calculateNetSalary()->save();

        return redirect()->back()->with('success', "Salary structure updated for {$employee->full_name}. Net Salary: $" . number_format($structure->net_salary, 2));
    }
}
