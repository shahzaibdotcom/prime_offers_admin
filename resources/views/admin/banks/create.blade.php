@extends('layouts.admin')

@section('title', 'Add New Bank')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.banks.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            <div class="space-y-6">
                <!-- ... existing name/color ... -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Bank Name</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none"
                        placeholder="e.g. HBL Bank">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Primary Color (Hex)</label>
                    <div class="flex space-x-2">
                        <input type="color" name="primary_color" value="#4f46e5"
                            class="h-12 w-12 border-0 p-0 bg-transparent cursor-pointer">
                        <input type="text" id="color_hex" value="#4f46e5" readonly
                            class="flex-1 px-4 py-3 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 font-mono">
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Bank Logo</label>
                    <div class="flex flex-col space-y-3">
                        <input type="file" name="logo_file" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] text-gray-400 font-bold uppercase">OR</span>
                            <input type="text" name="logo"
                                class="flex-1 px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm"
                                placeholder="Paste logo URL">
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('admin.banks.index') }}"
                    class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-50 font-semibold transition">Cancel</a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition shadow-sm">Save
                    Bank</button>
            </div>
        </form>
    </div>
@endsection