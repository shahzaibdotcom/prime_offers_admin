@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Role Name</label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Permissions</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $p)
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="permissions[]" value="{{ $p->id }}" 
                           {{ in_array($p->id, $rolePermissions) ? 'checked' : '' }}
                           class="rounded text-indigo-600">
                    <span class="text-sm text-gray-700">{{ $p->name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update Role</button>
    </form>
</div>
@endsection
