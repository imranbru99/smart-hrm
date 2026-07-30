<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppraisalCycle;

class AppraisalCycleController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage performance');
    }

    public function index()
    {
        $cycles = AppraisalCycle::withCount(['goals', 'reviews'])
            ->orderBy('start_date', 'desc')
            ->paginate(15);

        return view('performance.cycles.index', compact('cycles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'status'      => 'required|in:Active,Closed,Draft',
            'description' => 'nullable|string|max:2000',
        ]);

        // If setting to Active, we can close others or keep multiple active
        AppraisalCycle::create($validated);

        return redirect()->route('performance.cycles.index')->with('success', 'Appraisal review cycle created successfully.');
    }

    public function update(Request $request, AppraisalCycle $cycle)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'status'      => 'required|in:Active,Closed,Draft',
            'description' => 'nullable|string|max:2000',
        ]);

        $cycle->update($validated);

        return redirect()->back()->with('success', 'Appraisal cycle updated.');
    }

    public function destroy(AppraisalCycle $cycle)
    {
        if ($cycle->reviews()->count() > 0 || $cycle->goals()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete cycle that has existing goals or reviews associated with it.');
        }

        $cycle->delete();
        return redirect()->route('performance.cycles.index')->with('success', 'Appraisal cycle deleted.');
    }
}
