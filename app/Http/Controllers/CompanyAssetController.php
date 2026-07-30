<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyAsset;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class CompanyAssetController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = CompanyAsset::with('employee.department')->scoped($user);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('asset_code', 'like', "%{$s}%")
                  ->orWhere('serial_number', 'like', "%{$s}%");
            });
        }

        $assets = $query->orderBy('status', 'asc')->orderBy('name', 'asc')->paginate(15)->withQueryString();
        $employees = Employee::where('status', 'Active')->orderBy('first_name')->get();

        // Stats
        $totalAssets = CompanyAsset::count();
        $allocatedAssets = CompanyAsset::where('status', 'Allocated')->count();
        $availableAssets = CompanyAsset::where('status', 'Available')->count();
        $repairAssets = CompanyAsset::where('status', 'In Repair')->count();

        return view('assets.index', compact('assets', 'employees', 'totalAssets', 'allocatedAssets', 'availableAssets', 'repairAssets'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'name'            => 'required|string|max:150',
            'asset_code'      => 'required|string|max:50|unique:company_assets,asset_code',
            'category'        => 'required|in:Laptop,Monitor,Phone,Furniture,Vehicle,Other',
            'serial_number'   => 'nullable|string|max:100',
            'purchase_date'   => 'nullable|date',
            'purchase_price'  => 'nullable|numeric|min:0',
            'condition_notes' => 'nullable|string|max:2000',
        ]);

        CompanyAsset::create(array_merge($validated, ['status' => 'Available']));

        return redirect()->back()->with('success', 'Company asset added to inventory.');
    }

    public function update(Request $request, CompanyAsset $asset)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'name'            => 'required|string|max:150',
            'asset_code'      => 'required|string|max:50|unique:company_assets,asset_code,' . $asset->id,
            'category'        => 'required|in:Laptop,Monitor,Phone,Furniture,Vehicle,Other',
            'serial_number'   => 'nullable|string|max:100',
            'purchase_date'   => 'nullable|date',
            'purchase_price'  => 'nullable|numeric|min:0',
            'status'          => 'required|in:Available,Allocated,In Repair,Retired',
            'condition_notes' => 'nullable|string|max:2000',
        ]);

        $asset->update($validated);

        return redirect()->back()->with('success', 'Asset details updated.');
    }

    public function allocate(Request $request, CompanyAsset $asset)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'assigned_to'   => 'required|exists:employees,id',
            'assigned_date' => 'required|date',
        ]);

        $asset->update([
            'status'        => 'Allocated',
            'assigned_to'   => $validated['assigned_to'],
            'assigned_date' => $validated['assigned_date'],
            'return_date'   => null,
        ]);

        return redirect()->back()->with('success', "Asset {$asset->asset_code} allocated to employee.");
    }

    public function returnAsset(Request $request, CompanyAsset $asset)
    {
        $this->authorizeAdminOrHr();

        $asset->update([
            'status'      => 'Available',
            'return_date' => date('Y-m-d'),
            'assigned_to' => null,
        ]);

        return redirect()->back()->with('success', "Asset returned and marked as Available in inventory.");
    }

    public function destroy(CompanyAsset $asset)
    {
        $this->authorizeAdminOrHr();
        if ($asset->status === 'Allocated') {
            return redirect()->back()->with('error', 'Cannot delete an asset that is currently allocated to an employee.');
        }
        $asset->delete();
        return redirect()->back()->with('success', 'Asset removed from system.');
    }

    private function authorizeAdminOrHr()
    {
        if (!Auth::user()->hasRole(['Super Admin', 'HR Admin'])) {
            abort(403, 'Only HR or Super Admins can manage company equipment inventory.');
        }
    }
}
