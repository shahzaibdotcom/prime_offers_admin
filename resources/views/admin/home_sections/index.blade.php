@extends('layouts.admin')

@section('title', 'App Home Configuration')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="font-bold text-gray-800">Dynamic Home Sections</h3>
                <p class="text-xs text-gray-500 mt-1">Configure the layout of the mobile app home screen</p>
            </div>
            <a href="{{ route('admin.home-sections.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition shadow-sm">
                + New Section
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Order</th>
                        <th class="px-6 py-4 font-semibold">Title</th>
                        <th class="px-6 py-4 font-semibold">Type</th>
                        <th class="px-6 py-4 font-semibold">Tiles</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($sections as $section)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-gray-600">#{{ $section->order }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800">{{ $section->title }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-tighter"
                                    style="background-color: {{ $section->type == 'banner' ? '#fee2e2' : ($section->type == 'grid' ? '#dcfce7' : '#e0e7ff') }}; 
                                             color: {{ $section->type == 'banner' ? '#b91c1c' : ($section->type == 'grid' ? '#15803d' : '#4338ca') }}">
                                    {{ $section->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $section->tiles_count }}
                                    items</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($section->is_active)
                                    <span class="flex items-center text-green-600 text-xs font-bold">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5 pulse"></span> Active
                                    </span>
                                @else
                                    <span class="flex items-center text-gray-400 text-xs font-bold">
                                        <span class="w-2 h-2 bg-gray-300 rounded-full mr-1.5"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.home-sections.show', $section) }}"
                                    class="text-indigo-600 hover:text-indigo-900 font-bold text-xs uppercase underline">Manage
                                    Tiles</a>
                                <a href="{{ route('admin.home-sections.edit', $section) }}"
                                    class="text-gray-600 hover:text-gray-900 font-bold text-xs uppercase">Edit</a>
                                <form action="{{ route('admin.home-sections.destroy', $section) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('Delete this section?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 font-bold text-xs uppercase">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection