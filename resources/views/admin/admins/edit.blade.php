@extends('layouts.admin')

@section('title', 'Edit Admin User')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg shadow-sm border p-8">
        <form action="{{ route('admin.admins.update', $admin) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6 border-t pt-6 bg-gray-50 -mx-8 px-8 border-b pb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">New Password (optional)</label>
                    <input type="password" name="password"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="Leave blank to keep current">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <div class="mb-6 mt-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">System Role</label>
                <select name="role_id"
                    class="w-full border rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                    required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $admin->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Assigned Companies</label>
                <select name="company_ids[]" multiple
                    class="w-full border rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition h-48">
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ in_array($c->id, old('company_ids', $selectedCompanies)) ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end space-x-4 border-t pt-6">
                <a href="{{ route('admin.admins.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">Cancel</a>
                <button type="submit"
                    class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">
                    Update Admin User
                </button>
            </div>
        </form>
    </div>
@endsection