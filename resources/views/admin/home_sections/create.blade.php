@extends('layouts.admin')

@section('title', 'Creat Home Section')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.home-sections.store') }}" method="POST" class="p-8">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Section Title</label>
                    <input type="text" name="title" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none"
                        placeholder="e.g. Featured Deals">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Section Type</label>
                        <select name="type"
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none">
                            <option value="carousel">Carousel (Horizontal)</option>
                            <option value="grid">Grid (2 columns)</option>
                            <option value="list">List (Vertical)</option>
                            <option value="banner">Banner (Full width)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Display Order</label>
                        <input type="number" name="order" value="0" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none">
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <input type="checkbox" name="is_active" id="is_active" checked value="1"
                        class="h-5 w-5 rounded text-indigo-600 border-gray-300 focus:ring-indigo-500">
                    <label for="is_active" class="text-sm font-bold text-gray-700">Set as Active</label>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('admin.home-sections.index') }}"
                    class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-50 font-semibold transition">Cancel</a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition shadow-sm">Create
                    Section</button>
            </div>
        </form>
    </div>
@endsection