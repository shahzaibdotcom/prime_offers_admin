@extends('layouts.admin')

@section('title', 'System Administrators')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-800">System Administrators</h2>
            <p class="text-gray-500 text-sm">Manage dashboard users and their company access.</p>
        </div>
        <a href="{{ route('admin.admins.create') }}"
            class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow-md hover:bg-indigo-700 transition flex items-center font-bold">
            <span class="mr-2">+</span> Add Admin
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50">
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Name & Email</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Role</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Assigned Companies</th>
                    <th
                        class="px-5 py-3 border-b border-gray-200 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            <div class="flex items-center">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">
                                    {{ substr($admin->name, 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-gray-900 whitespace-no-wrap font-bold">{{ $admin->name }}</p>
                                    <p class="text-gray-500 whitespace-no-wrap text-xs">{{ $admin->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            <span
                                class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-bold border border-blue-100 uppercase">
                                {{ $admin->role->name ?? 'No Role' }}
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            @forelse($admin->companies as $company)
                                <span
                                    class="inline-block bg-gray-100 text-gray-700 rounded px-2 py-1 text-xs mb-1 border">{{ $company->name }}</span>
                            @empty
                                <span class="text-gray-400 text-xs italic">No companies assigned</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm text-right">
                            <a href="{{ route('admin.admins.edit', $admin) }}"
                                class="text-indigo-600 hover:text-indigo-900 font-bold mr-4">Edit</a>
                            @if($admin->id !== Auth::guard('admin')->user()->id)
                                <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="inline shadow-none">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold"
                                        onclick="return confirm('Are you sure you want to delete this admin?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 border-b border-gray-200 bg-white text-center">
                            <p class="text-gray-500">No admins found matching your criteria.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-5 bg-white border-t">
            {{ $admins->links() }}
        </div>
    </div>
@endsection