@extends('layouts.admin')

@section('title', 'Edit Location')

@section('content')
    <div class="max-w-xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.locations.update', $location) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Location Name</label>
                <input type="text" name="name" value="{{ old('name', $location->name) }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" {{ $location->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update
                Location</button>
        </form>
    </div>
@endsection