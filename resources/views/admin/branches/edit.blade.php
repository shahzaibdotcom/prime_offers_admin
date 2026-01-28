@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6">Edit Branch</h2>

        <form action="{{ route('admin.branches.update', $branch) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                <select name="company_id" class="w-full border rounded px-3 py-2 bg-white" required>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ $branch->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Location (City)</label>
                <select name="location_id" class="w-full border rounded px-3 py-2 bg-white">
                    <option value="">Select Location</option>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}" {{ $branch->location_id == $l->id ? 'selected' : '' }}>{{ $l->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Branch Name / Area</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ $branch->name }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Full Address</label>
                <textarea name="address" class="w-full border rounded px-3 py-2" rows="3">{{ $branch->address }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2" value="{{ $branch->phone }}">
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ $branch->is_active ? 'checked' : '' }}
                        class="form-checkbox h-5 w-5 text-indigo-600">
                    <span class="ml-2 text-gray-700">Active</span>
                </label>
            </div>

            <div class="flex justify-between">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update Branch</button>
                <a href="{{ route('admin.branches.index') }}" class="text-gray-600 hover:underline pt-2">Cancel</a>
            </div>
        </form>
    </div>
@endsection