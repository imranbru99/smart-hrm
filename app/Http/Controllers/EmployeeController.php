<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Branch;
use App\Models\User;
use App\Models\EmployeeDocument;
use App\Exports\EmployeesExport;
use App\Imports\EmployeesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view employees')->only(['index', 'show']);
        $this->middleware('can:manage employees')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Employee::with(['department', 'designation', 'branch', 'manager'])->scoped();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('personal_email', 'like', "%{$search}%")
                  ->orWhere('work_phone', 'like', "%{$search}%");
            });
        }

        // Department filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Branch filter
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('employment_status', $request->status);
        }

        $employees = $query->orderBy('first_name')->paginate(12)->withQueryString();

        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $statuses = ['Probation', 'Confirmed', 'Resigned', 'Terminated'];

        return view('employees.index', compact('employees', 'departments', 'branches', 'statuses'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $designations = Designation::orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $managers = Employee::where('is_active', true)->orderBy('first_name')->get();
        $unlinkedUsers = User::doesntHave('employee')->orderBy('name')->get();
        $nextCode = Employee::generateCode();

        return view('employees.create', compact('departments', 'designations', 'branches', 'managers', 'unlinkedUsers', 'nextCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code'       => 'required|string|max:20|unique:employees,employee_code',
            'user_id'             => 'nullable|exists:users,id',
            'first_name'          => 'required|string|max:100',
            'last_name'           => 'required|string|max:100',
            'gender'              => 'required|string|max:20',
            'date_of_birth'       => 'nullable|date',
            'marital_status'      => 'nullable|string|max:20',
            'department_id'       => 'nullable|exists:departments,id',
            'designation_id'      => 'nullable|exists:designations,id',
            'branch_id'           => 'nullable|exists:branches,id',
            'reporting_manager_id'=> 'nullable|exists:employees,id',
            'date_of_joining'     => 'required|date',
            'date_of_confirmation'=> 'nullable|date|after_or_equal:date_of_joining',
            'employment_status'   => 'required|string|max:30',
            'personal_email'      => 'nullable|email|max:100',
            'work_phone'          => 'nullable|string|max:30',
            'personal_phone'      => 'nullable|string|max:30',
            'emergency_contact_name'    => 'nullable|string|max:100',
            'emergency_contact_phone'   => 'nullable|string|max:30',
            'emergency_contact_relation'=> 'nullable|string|max:50',
            'current_address'     => 'nullable|string',
            'permanent_address'   => 'nullable|string',
            'bank_name'           => 'nullable|string|max:100',
            'bank_account_title'  => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_iban_ifsc'      => 'nullable|string|max:50',
            'tax_id_number'       => 'nullable|string|max:50',
            'create_user_account' => 'nullable|boolean',
            'user_email'          => 'required_if:create_user_account,1|nullable|email|unique:users,email',
            'user_password'       => 'required_if:create_user_account,1|nullable|string|min:8',
        ]);

        // Auto create User account if requested
        if (!empty($request->create_user_account)) {
            $user = User::create([
                'name'     => $validated['first_name'] . ' ' . $validated['last_name'],
                'email'    => $request->user_email,
                'password' => Hash::make($request->user_password),
                'status'   => 'active',
            ]);
            $user->assignRole('Employee');
            $validated['user_id'] = $user->id;
        }

        $validated['is_active'] = true;
        $employee = Employee::create($validated);

        return redirect()->route('employees.show', $employee)->with('success', "Employee profile for {$employee->full_name} created successfully.");
    }

    public function show(Employee $employee)
    {
        // Enforce scoping
        if (!Employee::scoped()->where('id', $employee->id)->exists() && !auth()->user()->can('manage employees')) {
            abort(403, 'Unauthorized action.');
        }

        $employee->load(['department', 'designation', 'branch', 'manager', 'directReports.designation', 'documents', 'user']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $designations = Designation::orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $managers = Employee::where('is_active', true)->where('id', '!=', $employee->id)->orderBy('first_name')->get();
        $unlinkedUsers = User::doesntHave('employee')->orWhere('id', $employee->user_id)->orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments', 'designations', 'branches', 'managers', 'unlinkedUsers'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_code'       => 'required|string|max:20|unique:employees,employee_code,' . $employee->id,
            'user_id'             => 'nullable|exists:users,id',
            'first_name'          => 'required|string|max:100',
            'last_name'           => 'required|string|max:100',
            'gender'              => 'required|string|max:20',
            'date_of_birth'       => 'nullable|date',
            'marital_status'      => 'nullable|string|max:20',
            'department_id'       => 'nullable|exists:departments,id',
            'designation_id'      => 'nullable|exists:designations,id',
            'branch_id'           => 'nullable|exists:branches,id',
            'reporting_manager_id'=> 'nullable|exists:employees,id',
            'date_of_joining'     => 'required|date',
            'date_of_confirmation'=> 'nullable|date|after_or_equal:date_of_joining',
            'employment_status'   => 'required|string|max:30',
            'personal_email'      => 'nullable|email|max:100',
            'work_phone'          => 'nullable|string|max:30',
            'personal_phone'      => 'nullable|string|max:30',
            'emergency_contact_name'    => 'nullable|string|max:100',
            'emergency_contact_phone'   => 'nullable|string|max:30',
            'emergency_contact_relation'=> 'nullable|string|max:50',
            'current_address'     => 'nullable|string',
            'permanent_address'   => 'nullable|string',
            'bank_name'           => 'nullable|string|max:100',
            'bank_account_title'  => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_iban_ifsc'      => 'nullable|string|max:50',
            'tax_id_number'       => 'nullable|string|max:50',
            'is_active'           => 'boolean',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)->with('success', "Employee profile updated successfully.");
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', "Employee profile archived (soft deleted) successfully.");
    }

    public function export(Request $request)
    {
        return Excel::download(
            new EmployeesExport($request->department_id, $request->branch_id, $request->status),
            'employees_export_' . date('Y_m_d_H_i') . '.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        Excel::import(new EmployeesImport, $request->file('file'));

        return redirect()->route('employees.index')->with('success', 'Employees imported successfully from file.');
    }
}
