<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the six Hulu Mart supermarket categories idempotently.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'Mineral water, natural fruit juices, soft drinks, tea, and roasted coffee.',
            ],
            [
                'name' => 'Cleaning',
                'slug' => 'cleaning',
                'description' => 'Cleaning supplies, laundry detergents, dish soap, and surface care essentials.',
            ],
            [
                'name' => 'Dairy',
                'slug' => 'dairy',
                'description' => 'Fresh milk, traditional ayib, butter, yogurt, cheese, and farm eggs.',
            ],
            [
                'name' => 'General',
                'slug' => 'general',
                'description' => 'Everyday household, personal care, and general supermarket essentials.',
            ],
            [
                'name' => 'PASTINA',
                'slug' => 'pastina',
                'description' => 'Pasta, macaroni, spaghetti, noodles, and quick-cook pantry favorites.',
            ],
            [
                'name' => 'Pantry & Grains',
                'slug' => 'pantry-grains',
                'description' => 'Teff flour, Shiro, Berbere, cooking oils, rice, sugar, and whole grains.',
            ],
        ];

        $slugs = [];

        foreach ($categories as $category) {
            $slugs[] = $category['slug'];

            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }

        Category::query()->whereNotIn('slug', $slugs)->delete();
    }
}
