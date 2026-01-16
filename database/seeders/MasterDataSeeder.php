<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Company;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = ['Food', 'Grocery', 'Lifestyle', 'Health', 'Electronics', 'Entertainment'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat, 'slug' => \Str::slug($cat)]);
        }

        // Companies
        Company::create(['name' => 'KFC', 'description' => 'Fast Food Chain']);
        Company::create(['name' => 'Samsung', 'description' => 'Electronics']);
        Company::create(['name' => 'Nike', 'description' => 'Sportswear']);
    }
}
