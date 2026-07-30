<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Goal;
use App\Models\AppraisalCycle;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view performance');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Goal::with(['employee.department', 'appraisalCycle'])->scoped($user);

        if ($request->filled('appraisal_cycle_id')) {
            $query->where('appraisal_cycle_id', $request->appraisal_cycle_id);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $goals = $query->orderBy('due_date', 'asc')->paginate(20)->withQueryString();

        $cycles = AppraisalCycle::orderBy('start_date', 'desc')->get();
        $employees = Employee::scoped($user)->get();

        // Calculate progress stats for current user/team
        $totalGoals = $goals->total();
        $completedGoals = Goal::scoped($user)->whereIn('status', ['Completed', 'Exceeded'])->count();
        $progressPct = $totalGoals > 0 ? round(($completedGoals / $totalGoals) * 100) : 0;

        return view('performance.goals.index', compact('goals', 'cycles', 'employees', 'progressPct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id'        => 'required|exists:employees,id',
            'appraisal_cycle_id' => 'nullable|exists:appraisal_cycles,id',
            'title'              => 'required|string|max:200',
            'description'        => 'nullable|string|max:2000',
            'category'           => 'required|in:KPI,OKRs,Personal Development,Project Target',
            'target_value'       => 'nullable|string|max:100',
            'weightage'          => 'required|integer|min:1|max:100',
            'due_date'           => 'nullable|date',
        ]);

        Goal::create([
            'employee_id'        => $validated['employee_id'],
            'appraisal_cycle_id' => $validated['appraisal_cycle_id'] ?? null,
            'title'              => $validated['title'],
            'description'        => $validated['description'] ?? null,
            'category'           => $validated['category'],
            'target_value'       => $validated['target_value'] ?? null,
            'current_value'      => '0%',
            'status'             => 'In Progress',
            'weightage'          => $validated['weightage'],
            'due_date'           => $validated['due_date'] ?? null,
        ]);

        return redirect()->back()->with('success', 'KPI / Objective assigned successfully.');
    }

    public function update(Request $request, Goal $goal)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:200',
            'category'      => 'required|in:KPI,OKRs,Personal Development,Project Target',
            'target_value'  => 'nullable|string|max:100',
            'current_value' => 'nullable|string|max:100',
            'status'        => 'required|in:Not Started,In Progress,Completed,Exceeded,Missed',
            'weightage'     => 'required|integer|min:1|max:100',
            'due_date'      => 'nullable|date',
        ]);

        $goal->update($validated);

        return redirect()->back()->with('success', 'KPI / Goal progress updated.');
    }

    public function destroy(Goal $goal)
    {
        $goal->delete();
        return redirect()->back()->with('success', 'Goal deleted.');
    }
}
