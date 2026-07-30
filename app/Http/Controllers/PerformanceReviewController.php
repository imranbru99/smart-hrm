<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PerformanceReview;
use App\Models\AppraisalCycle;
use App\Models\Employee;
use App\Models\Goal;
use Illuminate\Support\Facades\Auth;

class PerformanceReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view performance');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        $activeCycle = null;
        if ($request->filled('appraisal_cycle_id')) {
            $activeCycle = AppraisalCycle::find($request->appraisal_cycle_id);
        }
        if (!$activeCycle) {
            $activeCycle = AppraisalCycle::where('status', 'Active')->orderBy('start_date', 'desc')->first() 
                        ?? AppraisalCycle::orderBy('start_date', 'desc')->first();
        }

        $query = PerformanceReview::with(['employee.department', 'employee.designation', 'reviewer', 'appraisalCycle'])
            ->scoped($user);

        if ($activeCycle) {
            $query->where('appraisal_cycle_id', $activeCycle->id);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        
        $cycles = AppraisalCycle::orderBy('start_date', 'desc')->get();
        $employees = Employee::scoped($user)->get();

        return view('performance.reviews.index', compact('reviews', 'cycles', 'activeCycle', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appraisal_cycle_id' => 'required|exists:appraisal_cycles,id',
            'employee_id'        => 'required|exists:employees,id',
        ]);

        // Check if review already exists for this employee in this cycle
        $existing = PerformanceReview::where('appraisal_cycle_id', $validated['appraisal_cycle_id'])
            ->where('employee_id', $validated['employee_id'])
            ->first();

        if ($existing) {
            return redirect()->route('performance.reviews.show', $existing)->with('info', 'Appraisal scorecard already opened for this employee.');
        }

        $review = PerformanceReview::create([
            'appraisal_cycle_id' => $validated['appraisal_cycle_id'],
            'employee_id'        => $validated['employee_id'],
            'reviewer_id'        => Auth::id(),
            'status'             => 'Self Review Pending',
        ]);

        return redirect()->route('performance.reviews.show', $review)->with('success', 'Performance review scorecard initiated.');
    }

    public function show(PerformanceReview $review)
    {
        $review->load(['employee.department', 'employee.designation', 'reviewer', 'appraisalCycle']);
        
        // Load employee's KPIs/Goals for this appraisal cycle
        $goals = Goal::where('employee_id', $review->employee_id)
            ->where('appraisal_cycle_id', $review->appraisal_cycle_id)
            ->get();

        return view('performance.reviews.show', compact('review', 'goals'));
    }

    public function updateSelfReview(Request $request, PerformanceReview $review)
    {
        $validated = $request->validate([
            'self_rating'  => 'required|integer|min:1|max:5',
            'self_comment' => 'required|string|max:3000',
        ]);

        $review->update([
            'self_rating'  => $validated['self_rating'],
            'self_comment' => $validated['self_comment'],
            'status'       => 'Manager Review Pending',
        ]);

        return redirect()->back()->with('success', 'Your self-evaluation has been submitted! It is now pending Manager Review.');
    }

    public function updateManagerReview(Request $request, PerformanceReview $review)
    {
        $this->authorizeManagerOrHr();

        $validated = $request->validate([
            'reviewer_rating'  => 'required|integer|min:1|max:5',
            'reviewer_comment' => 'required|string|max:3000',
            'final_score'      => 'required|numeric|min:1.0|max:5.0',
        ]);

        $review->update([
            'reviewer_id'      => Auth::id(),
            'reviewer_rating'  => $validated['reviewer_rating'],
            'reviewer_comment' => $validated['reviewer_comment'],
            'final_score'      => $validated['final_score'],
            'status'           => 'Completed',
        ]);

        return redirect()->back()->with('success', 'Manager appraisal scorecard completed! The employee can now review and acknowledge the final score.');
    }

    public function acknowledge(PerformanceReview $review)
    {
        $review->update(['status' => 'Acknowledged']);
        return redirect()->back()->with('success', 'You have officially acknowledged your appraisal review results.');
    }

    public function destroy(PerformanceReview $review)
    {
        $this->authorizeManagerOrHr();
        $review->delete();
        return redirect()->route('performance.reviews.index')->with('success', 'Review scorecard deleted.');
    }

    private function authorizeManagerOrHr()
    {
        if (!Auth::user()->hasRole(['Super Admin', 'HR Admin', 'Manager'])) {
            abort(403, 'Only HR Admins or Managers can finalize appraisal ratings.');
        }
    }
}
