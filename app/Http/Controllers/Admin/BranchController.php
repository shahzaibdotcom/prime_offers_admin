<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $query = Branch::with(['company', 'location']);

        if ($admin->role->slug === 'company-admin') {
            $companyIds = $admin->companies->pluck('id')->toArray();
            $query->whereIn('company_id', $companyIds);
        }

        $branches = $query->latest()->paginate(10);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        if ($admin->role->slug === 'company-admin') {
            $companies = $admin->companies;
        } else {
            $companies = Company::all();
        }
        $locations = Location::where('is_active', true)->get();
        return view('admin.branches.create', compact('companies', 'locations'));
    }

    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'location_id' => 'nullable|exists:locations,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($data['company_id'])) {
                abort(403, 'Unauthorized company selection');
            }
        }

        Branch::create($data);
        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        $admin = Auth::guard('admin')->user();
        if ($admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($branch->company_id)) {
                abort(403);
            }
            $companies = $admin->companies;
        } else {
            $companies = Company::all();
        }
        $locations = Location::where('is_active', true)->get();
        return view('admin.branches.edit', compact('branch', 'companies', 'locations'));
    }

    public function update(Request $request, Branch $branch)
    {
        $admin = Auth::guard('admin')->user();
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'location_id' => 'nullable|exists:locations,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($branch->company_id) || !$admin->companies->contains($data['company_id'])) {
                abort(403);
            }
        }

        $branch->update($data);
        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $admin = Auth::guard('admin')->user();
        if ($admin->role->slug === 'company-admin') {
            if (!$admin->companies->contains($branch->company_id)) {
                abort(403);
            }
        }
        $branch->delete();
        return back()->with('success', 'Branch deleted.');
    }
}
