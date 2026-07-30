<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with('creator')->active();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Pinned announcements first, then latest
        $announcements = $query->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'title'      => 'required|string|max:200',
            'content'    => 'required|string|max:5000',
            'type'       => 'required|in:General,Event,Policy,Holiday,Urgent',
            'is_pinned'  => 'nullable|boolean',
            'expires_at' => 'nullable|date|after_or_equal:today',
        ]);

        Announcement::create([
            'title'      => $validated['title'],
            'content'    => $validated['content'],
            'type'       => $validated['type'],
            'is_pinned'  => $request->has('is_pinned'),
            'expires_at' => $validated['expires_at'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Notice Board announcement published successfully.');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'title'      => 'required|string|max:200',
            'content'    => 'required|string|max:5000',
            'type'       => 'required|in:General,Event,Policy,Holiday,Urgent',
            'is_pinned'  => 'nullable|boolean',
            'expires_at' => 'nullable|date',
        ]);

        $announcement->update([
            'title'      => $validated['title'],
            'content'    => $validated['content'],
            'type'       => $validated['type'],
            'is_pinned'  => $request->has('is_pinned'),
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorizeAdminOrHr();
        $announcement->delete();
        return redirect()->back()->with('success', 'Announcement removed from Notice Board.');
    }

    private function authorizeAdminOrHr()
    {
        if (!Auth::user()->hasRole(['Super Admin', 'HR Admin'])) {
            abort(403, 'Only HR or Super Admins can manage company announcements.');
        }
    }
}
