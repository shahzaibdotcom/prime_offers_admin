<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Category;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $kfc = Company::where('name', 'KFC')->first();
        $nike = Company::where('name', 'Nike')->first();
        $food = Category::where('name', 'Food')->first();
        $lifestyle = Category::where('name', 'Lifestyle')->first();

        if ($kfc && $food) {
            Offer::create([
                'title' => '20% Off on Zinger Burger',
                'company_id' => $kfc->id,
                'category_id' => $food->id,
                'discount_type' => 'percentage',
                'discount_value' => 20,
            ]);
        }

        if ($nike && $lifestyle) {
            Offer::create([
                'title' => 'Flat 2000 PKR Off on Shoes',
                'company_id' => $nike->id,
                'category_id' => $lifestyle->id,
                'discount_type' => 'flat',
                'discount_value' => 2000,
            ]);
        }
    }
}
