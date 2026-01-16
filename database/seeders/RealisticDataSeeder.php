<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Company;
use App\Models\Bank;
use App\Models\Card;
use App\Models\Offer;
use App\Models\HomeSection;
use App\Models\HomeTile;
use App\Models\AppConfig;

class RealisticDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories with Icons
        Category::query()->delete();
        $categories = [
            ['name' => 'Food & Dining', 'slug' => 'food', 'icon' => 'https://cdn-icons-png.flaticon.com/512/3082/3082031.png'],
            ['name' => 'Beauty & Spa', 'slug' => 'beauty', 'icon' => 'https://cdn-icons-png.flaticon.com/512/2821/2821012.png'],
            ['name' => 'Shopping', 'slug' => 'shopping', 'icon' => 'https://cdn-icons-png.flaticon.com/512/3081/3081986.png'],
            ['name' => 'Travel', 'slug' => 'travel', 'icon' => 'https://cdn-icons-png.flaticon.com/512/201/201623.png'],
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'https://cdn-icons-png.flaticon.com/512/1261/1261163.png'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'icon' => 'https://cdn-icons-png.flaticon.com/512/2957/2957388.png'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // 2. Companies (Merchants)
        Company::query()->delete();
        $kfc = Company::create([
            'name' => 'KFC',
            'logo' => 'https://upload.wikimedia.org/wikipedia/sco/thumb/b/bf/KFC_logo.svg/1024px-KFC_logo.svg.png',
            'description' => 'Kentucky Fried Chicken - Finger Lickin\' Good!',
        ]);

        $nike = Company::create([
            'name' => 'Nike',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/Logo_NIKE.svg/1200px-Logo_NIKE.svg.png',
            'description' => 'Just Do It.',
        ]);

        $careem = Company::create([
            'name' => 'Careem',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Careem_logo.svg/1200px-Careem_logo.svg.png',
            'description' => 'The everything app!',
        ]);

        // 3. Banks & Cards
        Bank::query()->delete();
        $hbl = Bank::create([
            'name' => 'HBL',
            'slug' => 'hbl',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/HBL_Logo.svg/1200px-HBL_Logo.svg.png',
            'primary_color' => '#005f52', // Teal
        ]);

        $mcb = Bank::create([
            'name' => 'MCB Bank',
            'slug' => 'mcb',
            'logo' => 'https://upload.wikimedia.org/wikipedia/en/thumb/5/52/MCB_Logo.svg/1200px-MCB_Logo.svg.png',
            'primary_color' => '#1a1d4b', // Navy
        ]);

        Card::query()->delete();
        $vGold = Card::create([
            'bank_id' => $hbl->id,
            'name' => 'Visa Gold',
            'image' => 'https://www.hbl.com/assets/images/cards/visa-gold-debit-card.png',
        ]);

        $vPlat = Card::create([
            'bank_id' => $hbl->id,
            'name' => 'Visa Platinum',
            'image' => 'https://www.hbl.com/assets/images/cards/visa-platinum-debit-card.png',
        ]);

        // 4. Offers
        Offer::query()->delete();
        $foodCat = Category::where('slug', 'food')->first();
        $shopCat = Category::where('slug', 'shopping')->first();
        $travelCat = Category::where('slug', 'travel')->first();

        $o1 = Offer::create([
            'company_id' => $kfc->id,
            'category_id' => $foodCat->id,
            'title' => 'Flat 20% Off on Midnight Deals',
            'description' => 'Enjoy Finger Lickin\' Good savings on all midnight deals when you pay with your HBL Visa Card.',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'is_active' => true,
        ]);
        $o1->cards()->attach([$vGold->id, $vPlat->id]);

        $o2 = Offer::create([
            'company_id' => $nike->id,
            'category_id' => $shopCat->id,
            'title' => 'BOGO on Select Footwear',
            'description' => 'Buy One Get One free on selected Nike sneakers. Step up your game today!',
            'discount_type' => 'percentage',
            'discount_value' => 50,
            'is_active' => true,
        ]);
        $o2->cards()->attach([$vPlat->id]);

        $o3 = Offer::create([
            'company_id' => $careem->id,
            'category_id' => $travelCat->id,
            'title' => '30% Off on City Rides',
            'description' => 'Ride in style and save 30% on your next 5 city rides with MCB Platinum cards.',
            'discount_type' => 'percentage',
            'discount_value' => 30,
            'is_active' => true,
        ]);

        // 5. Home Sections
        HomeSection::query()->delete();
        HomeTile::query()->delete();

        $featured = HomeSection::create([
            'title' => 'Featured Deals',
            'type' => 'carousel',
            'order' => 1,
            'is_active' => true
        ]);

        HomeTile::create([
            'home_section_id' => $featured->id,
            'title' => 'KFC Summer Special',
            'image_url' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80',
            'action_type' => 'offer',
            'action_value' => $o1->id,
            'order' => 1
        ]);

        HomeTile::create([
            'home_section_id' => $featured->id,
            'title' => 'Step into Style',
            'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
            'action_type' => 'merchant',
            'action_value' => $nike->id,
            'order' => 2
        ]);

        $promo = HomeSection::create([
            'title' => 'Add Your Card',
            'type' => 'banner',
            'order' => 2,
            'is_active' => true
        ]);

        HomeTile::create([
            'home_section_id' => $promo->id,
            'title' => 'Unlock Exclusive HBL Offers',
            'image_url' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=800&q=80',
            'action_type' => 'add_card',
            'order' => 1
        ]);

        // 6. Config
        AppConfig::updateOrCreate(['key' => 'splash_image'], ['value' => 'https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=1200&q=80']);
    }
}
