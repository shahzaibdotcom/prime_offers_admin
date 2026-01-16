@extends('layouts.admin')

@section('title', 'Add New Card')

@section('content')
    <div class="max-w-xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.cards.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- ... existing fields ... -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Card Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required
                    placeholder="e.g. Visa Gold">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Bank</label>
                <select name="bank_id" class="w-full border rounded px-3 py-2 bg-white" required>
                    <option value="">-- Select Bank --</option>
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
                <label class="block text-gray-700 text-sm font-bold mb-2">Card Image</label>
                <div class="flex flex-col space-y-3">
                    <input type="file" name="image_file" accept="image/*"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                    <div class="flex items-center space-x-2">
                        <span class="text-[10px] text-gray-400 font-bold uppercase">OR</span>
                        <input type="text" name="image"
                            class="flex-1 px-4 py-2 rounded border border-gray-200 focus:ring-1 focus:ring-indigo-500 outline-none transition text-sm"
                            placeholder="Enter image URL">
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save
                Card</button>
        </form>
    </div>
@endsection