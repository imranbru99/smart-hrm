<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;

class OrganizationController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view organization')->only(['index']);
        $this->middleware('can:manage organization')->except(['index']);
    }

    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'departments');

        $departments = Department::with(['head', 'designations'])->withCount('employees')->get();
        $designations = Designation::with('department')->withCount('employees')->get();
        $branches = Branch::withCount('employees')->get();
        $employees = Employee::where('is_active', true)->get(['id', 'first_name', 'last_name', 'employee_code']);

        return view('organization.index', compact('activeTab', 'departments', 'designations', 'branches', 'employees'));
    }

    // Branch CRUD
    public function storeBranch(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:branches,name',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
        ]);

        Branch::create($validated);
        return redirect()->route('organization.index', ['tab' => 'branches'])->with('success', 'Branch created successfully.');
    }

    public function updateBranch(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:branches,name,' . $branch->id,
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $branch->update($validated);
        return redirect()->route('organization.index', ['tab' => 'branches'])->with('success', 'Branch updated successfully.');
    }

    public function destroyBranch(Branch $branch)
    {
        if ($branch->employees()->count() > 0) {
            return redirect()->route('organization.index', ['tab' => 'branches'])->with('error', 'Cannot delete branch with active employees.');
        }
        $branch->delete();
        return redirect()->route('organization.index', ['tab' => 'branches'])->with('success', 'Branch deleted successfully.');
    }

    // Department CRUD
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name',
            'description' => 'nullable|string',
            'head_employee_id' => 'nullable|exists:employees,id',
        ]);

        Department::create($validated);
        return redirect()->route('organization.index', ['tab' => 'departments'])->with('success', 'Department created successfully.');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name,' . $department->id,
            'description' => 'nullable|string',
            'head_employee_id' => 'nullable|exists:employees,id',
            'is_active' => 'boolean',
        ]);

        $department->update($validated);
        return redirect()->route('organization.index', ['tab' => 'departments'])->with('success', 'Department updated successfully.');
    }

    public function destroyDepartment(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('organization.index', ['tab' => 'departments'])->with('error', 'Cannot delete department with active employees.');
        }
        $department->delete();
        return redirect()->route('organization.index', ['tab' => 'departments'])->with('success', 'Department deleted successfully.');
    }

    // Designation CRUD
    public function storeDesignation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'level' => 'nullable|string|max:50',
        ]);

        Designation::create($validated);
        return redirect()->route('organization.index', ['tab' => 'designations'])->with('success', 'Designation created successfully.');
    }

    public function updateDesignation(Request $request, Designation $designation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'level' => 'nullable|string|max:50',
        ]);

        $designation->update($validated);
        return redirect()->route('organization.index', ['tab' => 'designations'])->with('success', 'Designation updated successfully.');
    }

    public function destroyDesignation(Designation $designation)
    {
        if ($designation->employees()->count() > 0) {
            return redirect()->route('organization.index', ['tab' => 'designations'])->with('error', 'Cannot delete designation assigned to employees.');
        }
        $designation->delete();
        return redirect()->route('organization.index', ['tab' => 'designations'])->with('success', 'Designation deleted successfully.');
    }
}
