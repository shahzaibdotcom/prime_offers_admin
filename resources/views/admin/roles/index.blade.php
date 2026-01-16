@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-bold">Roles</h2>
        <a href="{{ route('admin.roles.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">+ New Role</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Name</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Permissions</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold">{{ $role->name }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            @foreach($role->permissions as $p)
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs mr-1">{{ $p->name }}</span>
                            @endforeach
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <a href="{{ route('admin.roles.edit', $role) }}"
                                class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-5 bg-white text-center">No roles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection