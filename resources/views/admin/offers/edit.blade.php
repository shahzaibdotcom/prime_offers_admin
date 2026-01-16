@extends('layouts.admin')

@section('title', 'Edit Offer')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.offers.update', $offer) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Offer Title</label>
                <input type="text" name="title" value="{{ old('title', $offer->title) }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Company</label>
                    <select name="company_id" class="w-full border rounded px-3 py-2 bg-white" required>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}" {{ $offer->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                    <select name="category_id" class="w-full border rounded px-3 py-2 bg-white" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $offer->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                 <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
                 <select name="location_id" class="w-full border rounded px-3 py-2 bg-white" required>
                     @foreach($locations as $l)
                         <option value="{{ $l->id }}" {{ $offer->location_id == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                     @endforeach
                 </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Discount Type</label>
                    <select name="discount_type" class="w-full border rounded px-3 py-2 bg-white">
                        <option value="percentage" {{ $offer->discount_type == 'percentage' ? 'selected' : '' }}>Percentage
                            (%)</option>
                        <option value="flat" {{ $offer->discount_type == 'flat' ? 'selected' : '' }}>Flat Amount (PKR)
                        </option>
                        <option value="bogo" {{ $offer->discount_type == 'bogo' ? 'selected' : '' }}>BOGO</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Value</label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', $offer->discount_value) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-3">Applicable Cards</label>
                <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto border rounded p-3 bg-gray-50">
                    @foreach($cards as $card)
                        <label class="flex items-center space-x-2 text-sm">
                            <input type="checkbox" name="cards[]" value="{{ $card->id }}" 
                                   {{ in_array($card->id, $offerCards) ? 'checked' : '' }}
                                   class="rounded text-indigo-600">
                            <span>{{ $card->bank->name ?? '' }} - {{ $card->name }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-2 italic">If no cards selected, offer will be visible to everyone.</p>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700">Update
                Offer</button>
        </form>
    </div>
@endsection