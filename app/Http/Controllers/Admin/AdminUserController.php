<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Company;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = Admin::with(['role', 'companies'])->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        $companies = Company::all();
        $roles = Role::all();
        return view('admin.admins.create', compact('companies', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'role_id.required' => 'Please select a role for the administrator.',
        ]);

        $admin = Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
        ]);

        if (!empty($data['company_ids'])) {
            $admin->companies()->attach($data['company_ids']);
        }

        return redirect()->route('admin.admins.index')->with('success', 'Admin user created successfully');
    }

    public function edit(Admin $admin)
    {
        $companies = Company::all();
        $roles = Role::all();
        $selectedCompanies = $admin->companies->pluck('id')->toArray();
        return view('admin.admins.edit', compact('admin', 'companies', 'roles', 'selectedCompanies'));
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $admin->update($updateData);
        $admin->companies()->sync($data['company_ids'] ?? []);

        return redirect()->route('admin.admins.index')->with('success', 'Admin user updated successfully');
    }

    public function destroy(Admin $admin)
    {
        if ($admin->id === Auth::guard('admin')->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $admin->delete();
        return back()->with('success', 'Admin user deleted.');
    }
}
