@extends('layouts.admin')

@section('title', 'Manage Section: ' . $homeSection->title)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Tiles List -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest">Active Tiles</h3>
                </div>
                <div class="p-6">
                    @if($homeSection->tiles->isEmpty())
                        <div class="text-center py-12">
                            <p class="text-gray-400">No tiles added to this section yet.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($homeSection->tiles as $tile)
                                <div class="border rounded-xl p-4 flex items-start space-x-4 hover:shadow-md transition">
                                    <img src="{{ $tile->image_url }}" class="w-16 h-16 rounded-lg object-cover shadow-sm">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-gray-800 truncate">{{ $tile->title ?? 'Untitled Tile' }}</h4>
                                        <p class="text-[10px] text-gray-500 uppercase font-bold mt-1">{{ $tile->action_type }}:
                                            {{ $tile->action_value }}
                                        </p>
                                        <div class="mt-3 flex justify-between items-center">
                                            <span class="text-[10px] bg-gray-100 px-2 py-0.5 rounded font-bold text-gray-600">Order:
                                                {{ $tile->order }}</span>
                                            <form action="{{ route('admin.home-tiles.destroy', $tile) }}" method="POST"
                                                onsubmit="return confirm('Delete this tile?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-500 hover:text-red-700 font-bold text-[10px] uppercase">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Add Tile Form -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest">Add New Tile</h3>
                </div>
                <form action="{{ route('admin.home-sections.tiles.add', $homeSection) }}" method="POST"
                    enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Display Title
                            (Optional)</label>
                        <input type="text" name="title"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none text-sm">
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-dashed border-gray-200">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Tile Image</label>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition mb-2">
                        <div class="flex items-center space-x-2">
                            <span class="text-[8px] text-gray-400 font-black uppercase tracking-tighter">OR URL</span>
                            <input type="text" name="image_url"
                                class="flex-1 px-3 py-1 rounded border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none text-[10px]"
                                placeholder="Paste image link">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Action Type</label>
                            <select name="action_type"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none text-sm">
                                <option value="offer">Offer ID</option>
                                <option value="category">Category ID</option>
                                <option value="url">External URL</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Action Value</label>
                            <input type="text" name="action_value"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Visual Order</label>
                        <input type="number" name="order" value="0"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none text-sm">
                    </div>
                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold text-sm hover:bg-indigo-700 transition shadow-sm">
                        Add to Section
                    </button>
                </form>
            </div>

            <div class="bg-gray-100 rounded-xl p-6 border-2 border-dashed border-gray-200">
                <h4 class="font-bold text-gray-700 mb-2">Editor Tip</h4>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Tiles are displayed in the app home screen within their parent section.
                    For **banners**, only the first active tile is usually shown as a hero image.
                </p>
            </div>
        </div>
    </div>
@endsection