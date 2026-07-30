<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view recruitment')->except(['store']);
    }

    public function index(Request $request)
    {
        $query = JobApplication::with(['jobPosting.department', 'interviews.interviewer']);

        if ($request->filled('job_posting_id')) {
            $query->where('job_posting_id', $request->job_posting_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        
        // Stats for Kanban
        $stages = ['Applied', 'Screening', 'Interview', 'Offered', 'Hired', 'Rejected'];
        $stageCounts = [];
        foreach ($stages as $st) {
            $stageCounts[$st] = JobApplication::where('status', $st)->count();
        }

        $postings = JobPosting::where('status', 'Open')->get();
        $interviewers = User::all();

        return view('recruitment.applications.index', compact('applications', 'stageCounts', 'postings', 'interviewers', 'stages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_posting_id' => 'required|exists:job_postings,id',
            'first_name'     => 'required|string|max:50',
            'last_name'      => 'required|string|max:50',
            'email'          => 'required|email|max:100',
            'phone'          => 'required|string|max:30',
            'resume'         => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter'   => 'nullable|string|max:2000',
            'linkedin_url'   => 'nullable|url|max:255',
            'portfolio_url'  => 'nullable|url|max:255',
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'job_posting_id' => $validated['job_posting_id'],
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'email'          => $validated['email'],
            'phone'          => $validated['phone'],
            'resume_path'    => $resumePath,
            'cover_letter'   => $validated['cover_letter'] ?? null,
            'linkedin_url'   => $validated['linkedin_url'] ?? null,
            'portfolio_url'  => $validated['portfolio_url'] ?? null,
            'status'         => 'Applied',
        ]);

        return redirect()->back()->with('success', 'Your application has been submitted successfully! Our HR team will review your resume shortly.');
    }

    public function show(JobApplication $application)
    {
        $application->load(['jobPosting.department', 'jobPosting.designation', 'interviews.interviewer']);
        $interviewers = User::all();
        return view('recruitment.applications.show', compact('application', 'interviewers'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:Applied,Screening,Interview,Offered,Hired,Rejected',
        ]);

        $application->status = $validated['status'];
        $application->save();

        if ($validated['status'] === 'Hired') {
            return redirect()->back()->with('success', "Candidate marked as Hired! You can now onboard {$application->full_name} into the Employee Directory.");
        }

        return redirect()->back()->with('success', "Candidate stage updated to '{$validated['status']}'.");
    }

    public function updateNotes(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'rating' => 'nullable|integer|min:1|max:5',
            'notes'  => 'nullable|string|max:2000',
        ]);

        $application->update($validated);
        return redirect()->back()->with('success', 'Candidate evaluation notes and rating updated.');
    }

    public function destroy(JobApplication $application)
    {
        $application->delete();
        return redirect()->route('recruitment.applications.index')->with('success', 'Application record deleted.');
    }
}
