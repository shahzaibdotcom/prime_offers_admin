<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = Offer::active()->with(['company', 'category']);

        // Filter by Location
        $locationId = $request->header('X-Location-Id') ?: $request->location_id;
        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhereHas('company', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Trending
        if ($request->boolean('trending')) {
            $query->orderBy('views', 'desc'); // Assuming views column, or just featured
        }

        // Featured
        if ($request->boolean('featured')) {
            $query->featured();
        }

        // Filter by Bank
        if ($request->filled('bank_id')) {
            $query->whereHas('cards', function ($q) use ($request) {
                $q->where('bank_id', $request->bank_id);
            });
        }

        // Filter by Card Type
        if ($request->filled('card_id')) {
            $query->whereHas('cards', function ($q) use ($request) {
                $q->where('card_id', $request->card_id);
            });
        }

        // Filter for User's Own Cards
        if ($request->boolean('my_cards')) {
            $cardIds = $request->user()->cards()->pluck('cards.id');
            $query->whereHas('cards', function ($q) use ($cardIds) {
                $q->whereIn('cards.id', $cardIds->toArray());
            });
        }

        return response()->json($query->latest()->paginate(20));
    }

    public function show($id)
    {
        $offer = Offer::with(['company', 'category', 'cards.bank'])->findOrFail($id);
        return response()->json($offer);
    }
}
