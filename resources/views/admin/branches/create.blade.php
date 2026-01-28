@extends('layouts.admin')

@section('title', 'Create Branch')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6">Create New Branch</h2>

        <form action="{{ route('admin.branches.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                <select name="company_id" class="w-full border rounded px-3 py-2 bg-white" required>
                    <option value="">Select Company</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Location (City)</label>
                <select name="location_id" class="w-full border rounded px-3 py-2 bg-white">
                    <option value="">Select Location</option>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Branch Name / Area</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="e.g. Gulberg III"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Full Address</label>
                <textarea name="address" class="w-full border rounded px-3 py-2" rows="3"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2" placeholder="">
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked class="form-checkbox h-5 w-5 text-indigo-600">
                    <span class="ml-2 text-gray-700">Active</span>
                </label>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save
                Branch</button>
        </form>
    </div>
@endsection