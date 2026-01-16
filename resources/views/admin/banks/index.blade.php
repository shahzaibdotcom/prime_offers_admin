@extends('layouts.admin')

@section('title', 'Manage Banks')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-gray-800">Bank List</h3>
            <a href="{{ route('admin.banks.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition shadow-sm">
                + Add Bank
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Logo</th>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Slug</th>
                        <th class="px-6 py-4 font-semibold">Primary Color</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($banks as $bank)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="px-6 py-4">
                                @if($bank->logo)
                                    <img src="{{ $bank->logo }}" alt="{{ $bank->name }}"
                                        class="h-8 w-auto rounded border shadow-sm">
                                @else
                                    <div
                                        class="h-8 w-8 bg-gray-100 rounded flex items-center justify-center text-[10px] text-gray-400">
                                        NO LOGO</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $bank->name }}</td>
                            <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $bank->slug }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <span class="w-4 h-4 rounded-full border shadow-sm"
                                        style="background-color: {{ $bank->primary_color }}"></span>
                                    <span class="text-gray-600 text-sm">{{ $bank->primary_color }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.banks.edit', $bank) }}"
                                    class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Edit</a>
                                <form action="{{ route('admin.banks.destroy', $bank) }}" method="POST" class="inline-block"
                                    onsubmit="return confirm('Delete this bank?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 font-semibold text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection