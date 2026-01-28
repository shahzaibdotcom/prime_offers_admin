<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Traits\UploadsImages;

class CompanyController extends Controller
{
    use UploadsImages;
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $query = Company::query();

        // RBAC: If not super admin, only show assigned companies
        if (!$admin->isSuperAdmin()) {
            $companyIds = $admin->companies->pluck('id')->toArray();
            $query->whereIn('id', $companyIds);
        }

        $companies = $query->latest()->paginate(10);
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'contact_number' => 'nullable|string',
            'website' => 'nullable|url',
            'logo_file' => 'nullable|image|max:2048',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('logo_file')) {
            $data['logo'] = $this->uploadImage($request->file('logo_file'), 'companies');
        }

        $data['is_active'] = $request->has('is_active');

        Company::create($data);
        return redirect()->route('admin.companies.index')->with('success', 'Company created successfully');
    }

    public function edit(Company $company)
    {
        $admin = Auth::guard('admin')->user();

        // RBAC: Check if admin has access to this company
        if (!$admin->isSuperAdmin() && !$admin->companies->contains($company->id)) {
            abort(403, 'Unauthorized access to company');
        }

        return view('admin.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin->isSuperAdmin() && !$admin->companies->contains($company->id)) {
            abort(403, 'Unauthorized access to company');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'contact_number' => 'nullable|string',
            'website' => 'nullable|url',
            'logo_file' => 'nullable|image|max:2048',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        if ($request->hasFile('logo_file')) {
            $this->deleteOldImage($company->logo);
            $data['logo'] = $this->uploadImage($request->file('logo_file'), 'companies');
        }

        $company->update($data);
        return redirect()->route('admin.companies.index')->with('success', 'Company updated successfully');
    }

    public function destroy(Company $company)
    {
        if (!Auth::guard('admin')->user()->isSuperAdmin()) {
            abort(403);
        }

        $company->delete();
        return back()->with('success', 'Company deleted.');
    }

    public function getBranches(Company $company)
    {
        // Add RBAC check if needed
        return response()->json($company->branches()->with('location')->get());
    }
}
