<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobPosting;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Facades\Auth;

class JobPostingController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage recruitment')->except(['publicIndex', 'publicShow']);
    }

    // Public Careers Portal
    public function publicIndex()
    {
        $jobs = JobPosting::with(['department', 'designation'])
            ->where('status', 'Open')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('recruitment.careers.index', compact('jobs'));
    }

    public function publicShow(JobPosting $jobPosting)
    {
        if ($jobPosting->status !== 'Open') {
            abort(404, 'This job posting is no longer active.');
        }

        $jobPosting->load(['department', 'designation']);
        return view('recruitment.careers.show', compact('jobPosting'));
    }

    // Admin / HR Management
    public function index()
    {
        $postings = JobPosting::with(['department', 'designation', 'poster'])
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $departments = Department::all();
        $designations = Designation::all();

        return view('recruitment.postings.index', compact('postings', 'departments', 'designations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:150',
            'department_id'   => 'nullable|exists:departments,id',
            'designation_id'  => 'nullable|exists:designations,id',
            'location'        => 'required|string|max:100',
            'employment_type' => 'required|string|max:50',
            'vacancies'       => 'required|integer|min:1',
            'salary_range'    => 'nullable|string|max:100',
            'description'     => 'required|string|max:5000',
            'requirements'    => 'nullable|string|max:5000',
            'status'          => 'required|in:Open,Closed,Draft',
            'closing_date'    => 'nullable|date|after_or_equal:today',
        ]);

        JobPosting::create([
            'title'           => $validated['title'],
            'department_id'   => $validated['department_id'] ?? null,
            'designation_id'  => $validated['designation_id'] ?? null,
            'location'        => $validated['location'],
            'employment_type' => $validated['employment_type'],
            'vacancies'       => $validated['vacancies'],
            'salary_range'    => $validated['salary_range'] ?? null,
            'description'     => $validated['description'],
            'requirements'    => $validated['requirements'] ?? null,
            'status'          => $validated['status'],
            'posted_by'       => Auth::id(),
            'closing_date'    => $validated['closing_date'] ?? null,
        ]);

        return redirect()->route('recruitment.postings.index')->with('success', 'Job posting created successfully.');
    }

    public function update(Request $request, JobPosting $jobPosting)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:150',
            'department_id'   => 'nullable|exists:departments,id',
            'designation_id'  => 'nullable|exists:designations,id',
            'location'        => 'required|string|max:100',
            'employment_type' => 'required|string|max:50',
            'vacancies'       => 'required|integer|min:1',
            'salary_range'    => 'nullable|string|max:100',
            'description'     => 'required|string|max:5000',
            'requirements'    => 'nullable|string|max:5000',
            'status'          => 'required|in:Open,Closed,Draft',
            'closing_date'    => 'nullable|date',
        ]);

        $jobPosting->update($validated);

        return redirect()->back()->with('success', 'Job posting updated successfully.');
    }

    public function destroy(JobPosting $jobPosting)
    {
        if ($jobPosting->applications()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete job posting with existing candidate applications. Consider closing it instead.');
        }

        $jobPosting->delete();
        return redirect()->route('recruitment.postings.index')->with('success', 'Job posting deleted.');
    }
}
