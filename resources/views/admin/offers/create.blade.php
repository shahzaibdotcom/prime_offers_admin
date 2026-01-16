@extends('layouts.admin')

@section('title', 'Create Offer')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-6">Offer Details</h2>

        <form action="{{ route('admin.offers.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Offer Title</label>
                <input type="text" name="title" class="w-full border rounded px-3 py-2"
                    placeholder="e.g. 20% Off on Full Menu" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                    <select name="company_id" class="w-full border rounded px-3 py-2 bg-white">
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                    <select name="category_id" class="w-full border rounded px-3 py-2 bg-white">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
                <select name="location_id" class="w-full border rounded px-3 py-2 bg-white">
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Discount Type</label>
                    <select name="discount_type" class="w-full border rounded px-3 py-2 bg-white">
                        <option value="percentage">Percentage (%)</option>
                        <option value="flat">Flat Amount (PKR)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Value</label>
                    <input type="number" name="discount_value" class="w-full border rounded px-3 py-2" placeholder="20"
                        required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-3">Applicable Cards</label>
                <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto border rounded p-3 bg-gray-50">
                    @foreach($cards as $card)
                        <label class="flex items-center space-x-2 text-sm">
                            <input type="checkbox" name="cards[]" value="{{ $card->id }}" class="rounded text-indigo-600">
                            <span>{{ $card->bank->name ?? '' }} - {{ $card->name }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-2 italic">If no cards selected, offer will be visible to everyone.</p>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Save
                Offer</button>
        </form>
    </div>
@endsection