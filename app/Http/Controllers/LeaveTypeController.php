<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\Employee;

class LeaveTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage leaves');
    }

    public function index()
    {
        $leaveTypes = LeaveType::withCount('requests')->orderBy('name')->get();
        return view('leaves.types.index', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:50|unique:leave_types',
            'days_per_year'       => 'required|numeric|min:0|max:365',
            'is_paid'             => 'boolean',
            'requires_attachment' => 'boolean',
            'is_active'           => 'boolean',
        ]);

        $leaveType = LeaveType::create([
            'name'                => $validated['name'],
            'days_per_year'       => $validated['days_per_year'],
            'is_paid'             => $request->boolean('is_paid', true),
            'requires_attachment' => $request->boolean('requires_attachment', false),
            'is_active'           => $request->boolean('is_active', true),
        ]);

        // Auto initialize balance for all active employees for current year
        $employees = Employee::where('is_active', true)->get();
        foreach ($employees as $emp) {
            LeaveBalance::firstOrCreate(
                [
                    'employee_id'   => $emp->id,
                    'leave_type_id' => $leaveType->id,
                    'year'          => date('Y'),
                ],
                [
                    'total_days'    => $leaveType->days_per_year,
                    'used_days'     => 0,
                    'pending_days'  => 0,
                ]
            );
        }

        return redirect()->route('leaves.types.index')->with('success', "Leave type '{$leaveType->name}' created and balances initialized.");
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:50|unique:leave_types,name,' . $leaveType->id,
            'days_per_year'       => 'required|numeric|min:0|max:365',
            'is_paid'             => 'boolean',
            'requires_attachment' => 'boolean',
            'is_active'           => 'boolean',
        ]);

        $leaveType->update([
            'name'                => $validated['name'],
            'days_per_year'       => $validated['days_per_year'],
            'is_paid'             => $request->boolean('is_paid', true),
            'requires_attachment' => $request->boolean('requires_attachment', false),
            'is_active'           => $request->boolean('is_active', true),
        ]);

        return redirect()->route('leaves.types.index')->with('success', "Leave type '{$leaveType->name}' updated successfully.");
    }

    public function destroy(LeaveType $leaveType)
    {
        if ($leaveType->requests()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete leave type because it has historical leave requests associated with it.');
        }

        $leaveType->delete();
        return redirect()->route('leaves.types.index')->with('success', 'Leave type deleted successfully.');
    }
}
