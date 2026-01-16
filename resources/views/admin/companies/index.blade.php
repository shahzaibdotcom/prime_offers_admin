@extends('layouts.admin')

@section('title', 'Companies Management')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Companies</h2>
            <p class="text-gray-500 text-sm">Manage merchant profiles and contact records.</p>
        </div>
        @if(Auth::guard('admin')->user()->isSuperAdmin())
            <a href="{{ route('admin.companies.create') }}"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow-md hover:bg-indigo-700 transition font-bold">
                + Add New Company
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50">
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Company</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Contact Info</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Status</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-lg overflow-hidden border">
                                    @if($company->logo)
                                        <img src="{{ $company->logo }}" alt="{{ $company->name }}"
                                            class="w-full h-full object-contain">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center text-gray-400 font-bold uppercase">
                                            {{ substr($company->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-900 font-bold whitespace-no-wrap">{{ $company->name }}</p>
                                    @if($company->website)
                                        <a href="{{ $company->website }}" target="_blank"
                                            class="text-indigo-600 text-xs hover:underline">{{ Str::replace(['http://', 'https://'], '', $company->website) }}</a>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            <p class="text-gray-900 whitespace-no-wrap text-xs font-semibold">{{ $company->email ?? 'N/A' }}</p>
                            <p class="text-gray-500 whitespace-no-wrap text-xs">{{ $company->contact_number ?? 'N/A' }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            @if($company->is_active)
                                <span
                                    class="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold border border-green-100 uppercase">Active</span>
                            @else
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-700 rounded-full text-xs font-bold border border-red-100 uppercase">Inactive</span>
                            @endif
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm text-right">
                            <a href="{{ route('admin.companies.edit', $company) }}"
                                class="text-indigo-600 hover:text-indigo-900 font-bold mr-4">Edit</a>
                            @if(Auth::guard('admin')->user()->isSuperAdmin())
                                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold"
                                        onclick="return confirm('Delete this company?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 bg-white text-center text-gray-500">No companies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-5 bg-white border-t">
            {{ $companies->links() }}
        </div>
    </div>
@endsection