<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage employees');
    }

    public function store(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:100',
            'file'        => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // 10MB max
            'expiry_date' => 'nullable|date',
            'notes'       => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store("documents/employees/{$employee->id}", 'public');
        $extension = $file->getClientOriginalExtension();

        EmployeeDocument::create([
            'employee_id' => $employee->id,
            'title'       => $validated['title'],
            'file_path'   => $path,
            'file_type'   => strtolower($extension),
            'expiry_date' => $validated['expiry_date'] ?? null,
            'is_verified' => true,
            'notes'       => $validated['notes'] ?? null,
        ]);

        return redirect()->route('employees.show', ['employee' => $employee, 'tab' => 'documents'])->with('success', 'Document uploaded successfully.');
    }

    public function destroy(Employee $employee, EmployeeDocument $document)
    {
        if ($document->employee_id !== $employee->id) {
            abort(403);
        }

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('employees.show', ['employee' => $employee, 'tab' => 'documents'])->with('success', 'Document deleted successfully.');
    }
}
