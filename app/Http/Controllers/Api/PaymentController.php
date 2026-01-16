<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Simulate a PKR 10 payment to activate a card.
     */
    public function simulatePayment(Request $request)
    {
        $request->validate([
            'card_id' => 'nullable|exists:cards,id',
            'card_number' => 'required|string|min:16',
        ]);

        $cardId = $request->card_id;

        // If card_id is not provided, try to find a matching card based on BIN (first 6 digits)
        // For demo, if no card_id, just pick the first active card in the system
        if (!$cardId) {
            $cardId = \App\Models\Card::where('is_active', true)->first()?->id;
            if (!$cardId) {
                return response()->json(['message' => 'No active cards available in system'], 400);
            }
        }

        $user = Auth::user();

        // Check if card is already attached to user
        if ($user->cards()->where('card_id', $request->card_id)->exists()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Card already active.'
            ]);
        }

        // Logic to simulate payment successful
        $paymentSuccess = true;

        if ($paymentSuccess) {
            // Mask the card number (show only last 4)
            $masked = '**** **** **** ' . substr($request->card_number, -4);

            // Attach card to user in user_cards pivot
            $user->cards()->attach($request->card_id, [
                'card_number_masked' => $masked,
                'is_verified' => true,
                'activated_at' => now(),
                'is_active' => true // from pivot or table? checking schema...
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Payment of PKR 10 successful. Your card is now active and offers are unlocked!',
                'transaction_id' => 'TXN-' . strtoupper(\Str::random(10))
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => 'Payment failed. Please try again.'
        ], 400);
    }
}
