@extends('layouts.admin')

@section('title', 'Edit Permission')

@section('content')
    <div class="max-w-xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.permissions.update', $permission) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Permission Name</label>
                <input type="text" name="name" value="{{ old('name', $permission->name) }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update
                Permission</button>
        </form>
    </div>
@endsection