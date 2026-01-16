@extends('layouts.admin')

@section('title', 'Update Company Profile')

@section('content')
    <div class="max-w-4xl bg-white rounded-lg shadow-sm border p-8">
        <form action="{{ route('admin.companies.update', $company) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- ... existing fields ... -->
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Company Name</label>
                    <input type="text" name="name" value="{{ old('name', $company->name) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        required>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Official Email</label>
                    <input type="email" name="email" value="{{ old('email', $company->email) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $company->contact_number) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Website URL</label>
                    <input type="url" name="website" value="{{ old('website', $company->website) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
                <label class="block text-gray-700 text-sm font-bold mb-2">Brand Logo</label>
                <div class="flex items-start space-x-6">
                    @if($company->logo)
                        <div class="w-20 h-20 rounded-lg border bg-white p-1 shadow-sm overflow-hidden flex-shrink-0">
                            <img src="{{ $company->logo }}" class="w-full h-full object-contain">
                        </div>
                    @endif
                    <div class="flex-1 space-y-4">
                        <input type="file" name="logo_file" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-400 font-bold uppercase">OR</span>
                            <input type="text" name="logo" value="{{ old('logo', $company->logo) }}"
                                class="flex-1 border rounded-lg px-4 py-1.5 focus:ring-2 focus:ring-indigo-500 outline-none transition text-xs"
                                placeholder="Edit Logo URL">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Full Address</label>
                <textarea name="address" rows="3"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ old('address', $company->address) }}</textarea>
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">About Company</label>
                <textarea name="description" rows="4"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ old('description', $company->description) }}</textarea>
            </div>

            <div class="flex items-center justify-between border-t pt-6">
                <label class="flex items-center cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $company->is_active) ? 'checked' : '' }} class="rounded text-indigo-600 w-5 h-5">
                    <span class="ml-2 text-gray-700 font-medium">Company is Active</span>
                </label>
                <div class="space-x-4">
                    <a href="{{ route('admin.companies.index') }}"
                        class="text-gray-600 hover:text-gray-800 font-medium">Cancel</a>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">
                        Update Company Information
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection