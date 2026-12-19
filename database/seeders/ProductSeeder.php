<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed realistic Ethiopian supermarket products in ETB idempotently.
     */
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        $products = [
            // Fruits & Vegetables
            [
                'category_slug' => 'fruits-vegetables',
                'name' => 'Fresh Hass Avocados (1 kg)',
                'slug' => 'fresh-hass-avocados-1kg',
                'description' => 'Creamy ripe avocados sourced from southern Ethiopian farms.',
                'price' => 145.00,
                'stock' => 45,
                'image_path' => 'products/fresh-hass-avocados-1kg.jpg',
            ],
            [
                'category_slug' => 'fruits-vegetables',
                'name' => 'Habesha Red Onions (2 kg)',
                'slug' => 'habesha-red-onions-2kg',
                'description' => 'Aromatic local red onions ideal for daily wot and stews.',
                'price' => 190.00,
                'stock' => 80,
            ],
            [
                'category_slug' => 'fruits-vegetables',
                'name' => 'Fresh Roma Tomatoes (1 kg)',
                'slug' => 'fresh-roma-tomatoes-1kg',
                'description' => 'Firm, vine-ripened tomatoes great for salads and sauces.',
                'price' => 110.00,
                'stock' => 60,
                'image_path' => 'products/fresh-roma-tomatoes-1kg.jpg',
            ],

            // Dairy & Eggs
            [
                'category_slug' => 'dairy-eggs',
                'name' => 'Fresh Pasteurized Milk (1 L)',
                'slug' => 'fresh-pasteurized-milk-1l',
                'description' => 'Chilled whole cow milk from local dairy farms.',
                'price' => 125.00,
                'stock' => 40,
            ],
            [
                'category_slug' => 'dairy-eggs',
                'name' => 'Farm Fresh Eggs (12 Pack)',
                'slug' => 'farm-fresh-eggs-12-pack',
                'description' => 'Clean, grade-A brown eggs packed in a protective carton.',
                'price' => 240.00,
                'stock' => 55,
            ],
            [
                'category_slug' => 'dairy-eggs',
                'name' => 'Traditional Fresh Ayib (500 g)',
                'slug' => 'traditional-fresh-ayib-500g',
                'description' => 'Mild, crumbly Ethiopian cottage cheese prepared fresh daily.',
                'price' => 260.00,
                'stock' => 25,
            ],

            // Bakery
            [
                'category_slug' => 'bakery',
                'name' => 'Pure White Teff Injera (5 Pack)',
                'slug' => 'pure-white-teff-injera-5-pack',
                'description' => 'Soft, freshly fermented 100% white teff injera.',
                'price' => 220.00,
                'stock' => 35,
            ],
            [
                'category_slug' => 'bakery',
                'name' => 'Whole Wheat Sandwich Loaf (600 g)',
                'slug' => 'whole-wheat-sandwich-loaf-600g',
                'description' => 'Soft sliced whole wheat bread baked every morning.',
                'price' => 95.00,
                'stock' => 30,
            ],

            // Meat & Fish
            [
                'category_slug' => 'meat-fish',
                'name' => 'Lean Beef Kitfo Cut (1 kg)',
                'slug' => 'lean-beef-kitfo-cut-1kg',
                'description' => 'Trimmed, tender highland beef cut prepared hygienically.',
                'price' => 1150.00,
                'stock' => 18,
            ],
            [
                'category_slug' => 'meat-fish',
                'name' => 'Fresh Lake Tilapia Fillet (500 g)',
                'slug' => 'fresh-lake-tilapia-fillet-500g',
                'description' => 'Boneless chilled tilapia fillets ready for grilling or pan-frying.',
                'price' => 480.00,
                'stock' => 22,
            ],

            // Pantry & Groceries
            [
                'category_slug' => 'pantry-groceries',
                'name' => 'Magna White Teff Flour (5 kg)',
                'slug' => 'magna-white-teff-flour-5kg',
                'description' => 'Finely milled, cleaned Debre Zeit white teff flour.',
                'price' => 890.00,
                'stock' => 40,
            ],
            [
                'category_slug' => 'pantry-groceries',
                'name' => 'Mitmita & Berbere Spice Set (500 g)',
                'slug' => 'spiced-berbere-blend-500g',
                'description' => 'Sun-dried Ethiopian chili spice blend with garlic and korarima.',
                'price' => 340.00,
                'stock' => 50,
            ],
            [
                'category_slug' => 'pantry-groceries',
                'name' => 'Sunflower Cooking Oil (2 L)',
                'slug' => 'sunflower-cooking-oil-2l',
                'description' => 'Refined cholesterol-free sunflower oil for everyday cooking.',
                'price' => 620.00,
                'stock' => 48,
            ],

            // Drinks
            [
                'category_slug' => 'drinks',
                'name' => 'Yirgacheffe Roasted Coffee Beans (500 g)',
                'slug' => 'yirgacheffe-roasted-coffee-500g',
                'description' => 'Medium-roasted single-origin Ethiopian Arabica coffee.',
                'price' => 580.00,
                'stock' => 32,
            ],
            [
                'category_slug' => 'drinks',
                'name' => 'Ambo Sparkling Mineral Water (6 x 500 ml)',
                'slug' => 'ambo-sparkling-water-6-pack',
                'description' => 'Naturally carbonated Ethiopian mineral water six-pack.',
                'price' => 270.00,
                'stock' => 65,
            ],

            // Household Products
            [
                'category_slug' => 'household-products',
                'name' => 'Lemon Dishwashing Liquid (750 ml)',
                'slug' => 'lemon-dishwashing-liquid-750ml',
                'description' => 'Concentrated grease-cutting dish soap with fresh lemon scent.',
                'price' => 185.00,
                'stock' => 42,
            ],
            [
                'category_slug' => 'household-products',
                'name' => 'Multi-Action Laundry Detergent (1 kg)',
                'slug' => 'multi-action-laundry-detergent-1kg',
                'description' => 'Effective stain-removing powder detergent for hand and machine wash.',
                'price' => 310.00,
                'stock' => 38,
            ],
        ];

        foreach ($products as $product) {
            $categoryId = $categories->get($product['category_slug']);

            if ($categoryId === null) {
                continue;
            }

            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image_path' => $product['image_path'] ?? null,
                    'is_active' => true,
                ]
            );
        }
    }
}
