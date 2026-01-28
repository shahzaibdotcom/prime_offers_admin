@extends('layouts.admin')

@section('title', 'Manage Offers')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-800">All Offers</h2>
            <p class="text-gray-500 text-sm">Manage discounts and deals.</p>
        </div>
        <a href="{{ route('admin.offers.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">
            + Create New Offer
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Offer Title
                    </th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Company
                    </th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Discount
                    </th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Status
                    </th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions
                    </th>
            </thead>
            <tbody>
                @forelse($offers as $offer)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap font-semibold">{{ $offer->title }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $offer->company->name ?? '-' }}</p>
                            <div class="mt-1 flex flex-wrap gap-1">
                                @foreach($offer->categories as $cat)
                                    <span class="text-[10px] bg-gray-100 px-1 rounded text-gray-500">{{ $cat->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                <span class="relative">{{ $offer->discount_value }}
                                    {{ $offer->discount_type == 'percentage' ? '%' : 'PKR' }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="text-green-600 bg-green-100 px-2 py-1 rounded text-xs">Active</span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                            <a href="{{ route('admin.offers.edit', $offer) }}"
                                class="text-indigo-600 hover:text-indigo-900 font-bold mr-3">Edit</a>
                            <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="inline shadow-none">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold"
                                    onclick="return confirm('Delete this offer?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                            No offers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
            {{ $offers->links() }}
        </div>
    </div>
@endsection