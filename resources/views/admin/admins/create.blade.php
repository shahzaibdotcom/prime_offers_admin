@extends('layouts.admin')

@section('title', 'Create Admin User')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg shadow-sm border p-8">
        <form action="{{ route('admin.admins.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required placeholder="John Doe">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required placeholder="john@example.com">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">System Role</label>
                <select name="role_id"
                    class="w-full border rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                    required>
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">This defines what modules the user can access.</p>
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Assigned Companies (Hold Ctrl/Cmd to select
                    multiple)</label>
                <select name="company_ids[]" multiple
                    class="w-full border rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition h-48">
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ (is_array(old('company_ids')) && in_array($c->id, old('company_ids'))) ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-2">Associate this admin with one or more companies. For Super Admins,
                    this can be left empty.</p>
            </div>

            <div class="flex items-center justify-end space-x-4 border-t pt-6">
                <a href="{{ route('admin.admins.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">Cancel</a>
                <button type="submit"
                    class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md hover:shadow-lg">
                    Create Admin User
                </button>
            </div>
        </form>
    </div>
@endsection