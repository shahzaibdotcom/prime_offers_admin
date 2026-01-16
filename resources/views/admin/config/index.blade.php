@extends('layouts.admin')

@section('title', 'Configuration')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.config.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <!-- ... existing legal ... -->
                <h3 class="text-lg font-semibold mb-2 border-b pb-2">App Branding</h3>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Splash Screen Image</label>
                    <div class="bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
                        @php $splash = $configs->where('key', 'splash_image')->first()->value ?? ''; @endphp
                        <div class="flex items-start space-x-4">
                            @if($splash)
                                <div class="w-20 h-20 rounded border bg-white p-1 overflow-hidden flex-shrink-0">
                                    <img src="{{ $splash }}" class="w-full h-full object-contain">
                                </div>
                            @endif
                            <div class="flex-1 space-y-3">
                                <input type="file" name="splash_image_file" accept="image/*"
                                    class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                                <div class="flex items-center space-x-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase">OR URL</span>
                                    <input type="text" name="splash_image" value="{{ $splash }}"
                                        class="flex-1 border rounded px-3 py-1.5 focus:ring-1 focus:ring-indigo-500 outline-none transition text-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save
                Config</button>
        </form>
    </div>
@endsection