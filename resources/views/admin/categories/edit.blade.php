@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
    <div class="max-w-xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Category Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="w-full border rounded px-3 py-2" required>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Category Icon</label>
                    @if ($category->icon)
                        <div class="mb-2">
                            <img src="{{ $category->icon }}" alt="Current Icon"
                                class="h-20 w-20 object-contain border rounded p-2">
                        </div>
                    @endif
                    <div class="flex flex-col space-y-2">
                        <input type="file" name="icon_file" accept="image/*" class="w-full border rounded px-3 py-2">
                        <span class="text-xs text-gray-500">Or update external URL:</span>
                        <input type="text" name="icon" value="{{ old('icon', $category->icon) }}"
                            class="w-full border rounded px-3 py-2">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" {{ $category->is_active ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                </div>
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update
                    Category</button>
        </form>
    </div>
@endsection