@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')
    <div class="max-w-xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Category Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Category Icon</label>
                <div class="flex flex-col space-y-2">
                    <input type="file" name="icon_file" accept="image/*" class="w-full border rounded px-3 py-2">
                    <span class="text-xs text-gray-500">Or enter an external URL:</span>
                    <input type="text" name="icon" class="w-full border rounded px-3 py-2" placeholder="https://...">
                </div>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" checked class="mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save</button>
        </form>
    </div>
@endsection