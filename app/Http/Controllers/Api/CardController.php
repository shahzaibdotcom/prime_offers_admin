<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Card;

class CardController extends Controller
{
    public function myCards(Request $request)
    {
        return response()->json($request->user()->cards()->with('bank')->get());
    }

    public function availableCards()
    {
        return response()->json(Card::where('is_active', true)->with('bank')->get());
    }

    public function addCard(Request $request)
    {
        // Mock payment verification logic
        // In real world, verify payment gateway callback

        $request->validate([
            'card_id' => 'required|exists:cards,id',
            'card_number' => 'required',
        ]);

        $user = $request->user();

        // Check if already added
        if ($user->cards()->where('card_id', $request->card_id)->exists()) {
            return response()->json(['message' => 'Card already added'], 400);
        }

        $user->cards()->attach($request->card_id, [
            'card_number_masked' => '************' . substr($request->card_number, -4),
            'is_verified' => true,
            'activated_at' => now(),
        ]);

        return response()->json(['message' => 'Card added successfully']);
    }
}
