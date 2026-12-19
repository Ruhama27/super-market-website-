<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the seven Hulu Mart supermarket categories idempotently.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fruits & Vegetables',
                'slug' => 'fruits-vegetables',
                'description' => 'Farm-fresh Ethiopian produce, seasonal fruits, leafy greens, onions, and tomatoes.',
            ],
            [
                'name' => 'Dairy & Eggs',
                'slug' => 'dairy-eggs',
                'description' => 'Fresh milk, traditional ayib, butter, yogurt, cheese, and farm eggs.',
            ],
            [
                'name' => 'Bakery',
                'slug' => 'bakery',
                'description' => 'Daily baked bread, teff injera packs, rolls, and pastries.',
            ],
            [
                'name' => 'Meat & Fish',
                'slug' => 'meat-fish',
                'description' => 'Fresh beef cuts, poultry, and locally sourced fish fillets.',
            ],
            [
                'name' => 'Pantry & Groceries',
                'slug' => 'pantry-groceries',
                'description' => 'Teff flour, Shiro, Berbere, cooking oils, pasta, rice, sugar, and Ethiopian coffee.',
            ],
            [
                'name' => 'Drinks',
                'slug' => 'drinks',
                'description' => 'Mineral water, natural fruit juices, soft drinks, tea, and roasted coffee.',
            ],
            [
                'name' => 'Household Products',
                'slug' => 'household-products',
                'description' => 'Cleaning supplies, laundry detergents, dish soap, and everyday home essentials.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
