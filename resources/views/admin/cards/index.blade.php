@extends('layouts.admin')

@section('title', 'System Cards')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-bold">Manage Payment Cards</h2>
        <a href="{{ route('admin.cards.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">+ Add Card</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Card Name</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Bank</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold">{{ $card->name }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $card->bank->name ?? '-' }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                            <a href="{{ route('admin.cards.edit', $card) }}"
                                class="text-indigo-600 hover:text-indigo-900 font-bold mr-3">Edit</a>
                            <form action="{{ route('admin.cards.destroy', $card) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold"
                                    onclick="return confirm('Delete this card?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-5 bg-white text-center">No cards found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-5 bg-white border-t">{{ $cards->links() }}</div>
    </div>
@endsection