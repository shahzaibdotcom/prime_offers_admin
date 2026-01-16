@extends('layouts.admin')

@section('title', 'Edit Home Section: ' . $homeSection->title)

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.home-sections.update', $homeSection) }}" method="POST" class="p-8">
            @csrf @method('PUT')
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="title" value="{{ $homeSection->title }}" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Section Type</label>
                        <select name="type"
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none">
                            <option value="carousel" {{ $homeSection->type == 'carousel' ? 'selected' : '' }}>Carousel
                                (Horizontal)</option>
                            <option value="grid" {{ $homeSection->type == 'grid' ? 'selected' : '' }}>Grid (2 columns)
                            </option>
                            <option value="list" {{ $homeSection->type == 'list' ? 'selected' : '' }}>List (Vertical)</option>
                            <option value="banner" {{ $homeSection->type == 'banner' ? 'selected' : '' }}>Banner (Full width)
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Display Order</label>
                        <input type="number" name="order" value="{{ $homeSection->order }}" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none">
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <input type="checkbox" name="is_active" id="is_active" {{ $homeSection->is_active ? 'checked' : '' }}
                        value="1" class="h-5 w-5 rounded text-indigo-600 border-gray-300 focus:ring-indigo-500">
                    <label for="is_active" class="text-sm font-bold text-gray-700">Section is Active</label>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('admin.home-sections.index') }}"
                    class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-50 font-semibold transition">Cancel</a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition shadow-sm">Update
                    Section</button>
            </div>
        </form>
    </div>
@endsection