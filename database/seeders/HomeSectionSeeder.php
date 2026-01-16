<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeSection;
use App\Models\HomeTile;

class HomeSectionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Carousel Section
        $featured = HomeSection::create([
            'title' => 'Featured Deals',
            'type' => 'carousel',
            'order' => 1,
        ]);

        HomeTile::create([
            'home_section_id' => $featured->id,
            'title' => 'KFC Zinger Special',
            'image_url' => 'https://via.placeholder.com/800x400?text=KFC+Zinger+Deal',
            'action_type' => 'offer',
            'action_value' => '1',
            'order' => 1,
        ]);

        // 2. Banner Section
        $banner = HomeSection::create([
            'title' => 'Card Activation',
            'type' => 'banner',
            'order' => 2,
        ]);

        HomeTile::create([
            'home_section_id' => $banner->id,
            'title' => 'Add your card to unlock 500+ offers',
            'image_url' => 'https://via.placeholder.com/600x200?text=Add+Your+Card',
            'action_type' => 'add_card',
            'order' => 1,
        ]);

        // 3. Grid Section
        $categories = HomeSection::create([
            'title' => 'Top Categories',
            'type' => 'grid',
            'order' => 3,
        ]);

        foreach (['Food', 'Fashion', 'Travel', 'Grocery'] as $index => $cat) {
            HomeTile::create([
                'home_section_id' => $categories->id,
                'title' => $cat,
                'image_url' => 'https://via.placeholder.com/100x100?text=' . $cat,
                'action_type' => 'category',
                'action_value' => ($index + 1),
                'order' => $index,
            ]);
        }
    }
}
