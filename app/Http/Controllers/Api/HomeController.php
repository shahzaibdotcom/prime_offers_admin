<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Category;
use App\Models\AppConfig;
use App\Models\HomeSection;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function config()
    {
        $configs = AppConfig::pluck('value', 'key');
        return response()->json([
            'splash_image' => $configs['splash_image'] ?? null,
            'splash_duration' => 3000,
            'privacy_policy' => $configs['privacy_policy'] ?? 'Sample Privacy Policy...',
            'terms_conditions' => $configs['terms_conditions'] ?? 'Sample Terms and Conditions...',
            'locations' => \App\Models\Location::where('is_active', true)->get(['id', 'name', 'slug']),
            'banks' => \App\Models\Bank::all(['id', 'name']), // Basic list for filters
        ]);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $sections = [];
        $userCards = $user->cards()->with('bank')->get();

        // Global Location Filter
        $locationId = $request->header('X-Location-Id') ?: $request->location_id;

        // 1. Categories ALWAYS at the top
        $categories = Category::limit(6)->get();
        if ($categories->isNotEmpty()) {
            $sections[] = [
                'type' => 'grid',
                'title' => 'Browse Categories',
                'data' => $categories
            ];
        }

        // If NO cards added, only show "Add Card" banner and hide everything else
        if ($userCards->isEmpty()) {
            $sections[] = [
                'type' => 'banner',
                'title' => 'Get Started',
                'data' => [
                    [
                        'title' => 'Add Your Card to Unlock Exclusive Offers!',
                        'image_url' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=800&q=80',
                        'action_type' => 'add_card',
                    ]
                ]
            ];
            return response()->json(['sections' => $sections]);
        }

        // 2. My Cards Section
        $sections[] = [
            'type' => 'my_cards',
            'title' => 'My Active Cards',
            'data' => $userCards->map(function ($card) {
                return [
                    'id' => $card->id,
                    'name' => $card->name,
                    'bank_name' => $card->bank->name,
                    'card_number' => $card->pivot->card_number_masked,
                    'image' => $card->image,
                ];
            })
        ];

        // 3. Dynamic Sections from Admin Panel
        $dbSections = HomeSection::where('is_active', true)
            ->with([
                'tiles' => function ($q) {
                    $q->where('is_active', true);
                }
            ])
            ->orderBy('order')
            ->get();

        foreach ($dbSections as $section) {
            // Hide banners that mention adding cards since user already has them
            if (str_contains(strtolower($section->title), 'add'))
                continue;

            $sections[] = [
                'id' => $section->id,
                'title' => $section->title,
                'type' => $section->type,
                'data' => $section->tiles
            ];
        }

        return response()->json(['sections' => $sections]);
    }

    public function categories()
    {
        return response()->json(Category::all());
    }
}
