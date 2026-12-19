<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopCatalogueAndDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_page_loads_without_authentication_and_displays_only_active_products_in_active_categories(): void
    {
        $activeCategory = Category::factory()->create(['name' => 'Fruits & Vegetables', 'is_active' => true]);
        $inactiveCategory = Category::factory()->inactive()->create(['name' => 'Hidden Aisle']);

        $activeProduct = Product::factory()->for($activeCategory)->create(['name' => 'Hass Avocados', 'is_active' => true]);
        Product::factory()->for($activeCategory)->inactive()->create(['name' => 'Inactive Avocado']);
        Product::factory()->for($inactiveCategory)->create(['name' => 'Product In Inactive Category', 'is_active' => true]);

        $response = $this->get(route('shop.index'));

        $response->assertStatus(200);
        $response->assertSee('Explore Our Products');
        $response->assertSee($activeCategory->name);
        $response->assertSee($activeProduct->name);
        $response->assertDontSee('Hidden Aisle');
        $response->assertDontSee('Inactive Avocado');
        $response->assertDontSee('Product In Inactive Category');
    }

    public function test_shop_search_filters_by_name_and_description(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create([
            'name' => 'Yirgacheffe Coffee',
            'description' => 'Single-origin Ethiopian Arabica.',
        ]);
        Product::factory()->for($category)->create([
            'name' => 'White Teff Flour',
            'description' => 'Milled Debre Zeit grain.',
        ]);

        $byName = $this->get(route('shop.index', ['q' => 'Coffee']));
        $byName->assertStatus(200);
        $byName->assertSee('Yirgacheffe Coffee');
        $byName->assertDontSee('White Teff Flour');

        $byDescription = $this->get(route('shop.index', ['q' => 'Debre Zeit']));
        $byDescription->assertStatus(200);
        $byDescription->assertSee('White Teff Flour');
        $byDescription->assertDontSee('Yirgacheffe Coffee');
    }

    public function test_shop_category_and_price_filters_work(): void
    {
        $fruits = Category::factory()->create(['name' => 'Fruits & Vegetables', 'slug' => 'fruits-vegetables']);
        $drinks = Category::factory()->create(['name' => 'Drinks', 'slug' => 'drinks']);

        Product::factory()->for($fruits)->create(['name' => 'Budget Tomatoes', 'price' => 80.00]);
        Product::factory()->for($fruits)->create(['name' => 'Mid Avocados', 'price' => 150.00]);
        Product::factory()->for($fruits)->create(['name' => 'Premium Mangoes', 'price' => 400.00]);
        Product::factory()->for($drinks)->create(['name' => 'Sparkling Water', 'price' => 150.00]);

        $response = $this->get(route('shop.index', [
            'category' => 'fruits-vegetables',
            'min_price' => 100,
            'max_price' => 250,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Mid Avocados');
        $response->assertDontSee('Budget Tomatoes');
        $response->assertDontSee('Premium Mangoes');
        $response->assertDontSee('Sparkling Water');
    }

    public function test_shop_sorting_works(): void
    {
        $category = Category::factory()->create();

        Product::factory()->for($category)->create(['name' => 'Zebra Item', 'price' => 300.00]);
        Product::factory()->for($category)->create(['name' => 'Alpha Item', 'price' => 100.00]);

        $priceAsc = $this->get(route('shop.index', ['sort' => 'price_asc']));
        $priceAsc->assertStatus(200);
        $priceAsc->assertSeeInOrder(['Alpha Item', 'Zebra Item']);

        $priceDesc = $this->get(route('shop.index', ['sort' => 'price_desc']));
        $priceDesc->assertStatus(200);
        $priceDesc->assertSeeInOrder(['Zebra Item', 'Alpha Item']);

        $nameAsc = $this->get(route('shop.index', ['sort' => 'name_asc']));
        $nameAsc->assertStatus(200);
        $nameAsc->assertSeeInOrder(['Alpha Item', 'Zebra Item']);
    }

    public function test_shop_pagination_works_and_preserves_query_parameters(): void
    {
        $category = Category::factory()->create(['slug' => 'pantry']);
        Product::factory()->count(15)->for($category)->create(['name' => 'Pantry Item']);

        $page1 = $this->get(route('shop.index', ['category' => 'pantry', 'sort' => 'price_asc']));
        $page1->assertStatus(200);
        $page1->assertSee('page=2');
        $page1->assertSee('category=pantry');

        $page2 = $this->get(route('shop.index', ['category' => 'pantry', 'sort' => 'price_asc', 'page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Pantry Item');
    }

    public function test_product_detail_page_loads_by_slug_and_shows_related_products(): void
    {
        $category = Category::factory()->create(['name' => 'Dairy & Eggs']);
        $otherCategory = Category::factory()->create(['name' => 'Bakery']);

        $product = Product::factory()->for($category)->create([
            'name' => 'Fresh Milk 1L',
            'slug' => 'fresh-milk-1l',
            'price' => 125.00,
            'stock' => 25,
            'description' => 'Chilled whole cow milk.',
        ]);

        $related = Product::factory()->for($category)->create([
            'name' => 'Farm Eggs 12 Pack',
            'slug' => 'farm-eggs-12-pack',
        ]);

        Product::factory()->for($otherCategory)->create([
            'name' => 'Whole Wheat Bread',
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertStatus(200);
        $response->assertSee('Fresh Milk 1L');
        $response->assertSee('ETB 125.00');
        $response->assertSee('Chilled whole cow milk.');
        $response->assertSee('In Stock (25 available)');
        $response->assertSee($related->name);
        $response->assertDontSee('Whole Wheat Bread');
    }

    public function test_invalid_and_inactive_product_urls_return_404(): void
    {
        $activeCategory = Category::factory()->create(['is_active' => true]);
        $inactiveCategory = Category::factory()->inactive()->create();

        $inactiveProduct = Product::factory()->for($activeCategory)->inactive()->create([
            'slug' => 'inactive-product',
        ]);
        $productInInactiveCategory = Product::factory()->for($inactiveCategory)->create([
            'slug' => 'hidden-category-product',
            'is_active' => true,
        ]);

        $this->get('/products/non-existent-slug')->assertNotFound();
        $this->get(route('products.show', $inactiveProduct))->assertNotFound();
        $this->get(route('products.show', $productInInactiveCategory))->assertNotFound();
    }
}
