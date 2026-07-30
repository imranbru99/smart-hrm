<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Interview;
use App\Models\JobApplication;

class InterviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage recruitment');
    }

    public function store(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'interviewer_id'   => 'required|exists:users,id',
            'scheduled_at'     => 'required|date|after_or_equal:now',
            'location_or_link' => 'required|string|max:255',
        ]);

        Interview::create([
            'job_application_id' => $application->id,
            'interviewer_id'     => $validated['interviewer_id'],
            'scheduled_at'       => $validated['scheduled_at'],
            'location_or_link'   => $validated['location_or_link'],
            'status'             => 'Scheduled',
        ]);

        // Auto transition candidate to Interview stage if not already past it
        if (in_array($application->status, ['Applied', 'Screening'])) {
            $application->update(['status' => 'Interview']);
        }

        return redirect()->back()->with('success', 'Interview scheduled successfully.');
    }

    public function update(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'status'   => 'required|in:Scheduled,Completed,Cancelled',
            'rating'   => 'nullable|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:2000',
        ]);

        $interview->update($validated);

        return redirect()->back()->with('success', 'Interview feedback and status updated.');
    }

    public function destroy(Interview $interview)
    {
        $interview->delete();
        return redirect()->back()->with('success', 'Interview schedule removed.');
    }
}
