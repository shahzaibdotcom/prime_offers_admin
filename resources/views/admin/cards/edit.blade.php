@extends('layouts.admin')

@section('title', 'Edit Card')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.cards.update', $card) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- ... existing fields ... -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Card Name</label>
                <input type="text" name="name" value="{{ old('name', $card->name) }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Bank</label>
                <select name="bank_id" class="w-full border rounded px-3 py-2 bg-white" required>
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}" {{ $card->bank_id == $bank->id ? 'selected' : '' }}>{{ $bank->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
                <label class="block text-gray-700 text-sm font-bold mb-2">Card Image</label>
                <div class="flex items-start space-x-6">
                    @if($card->image)
                        <div class="w-24 h-16 rounded border bg-white p-1 shadow-sm overflow-hidden flex-shrink-0">
                            <img src="{{ $card->image }}" class="w-full h-full object-contain">
                        </div>
                    @endif
                    <div class="flex-1 space-y-4">
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] text-gray-400 font-bold uppercase">OR</span>
                            <input type="text" name="image" value="{{ old('image', $card->image) }}"
                                class="flex-1 border rounded px-4 py-1 focus:ring-1 focus:ring-indigo-500 outline-none transition text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update
                Card</button>
        </form>
    </div>
@endsection