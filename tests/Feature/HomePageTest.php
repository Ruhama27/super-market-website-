<?php

namespace Tests\Feature;

use App\Http\Controllers\ShopController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_brand_layout_and_hero(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('HULU');
        $response->assertSee('MART');
        $response->assertSee('All You Need');
        $response->assertSee('The Best and the Only');
        $response->assertSee('Supermarket in Debre Birhan.');
        $response->assertSee('Browse Products');
        $response->assertSee('About Us');
        $response->assertSee('Ethiopian Birr (ETB)');
        $response->assertDontSee('Basket');
        $response->assertDontSee('Cash on Delivery');
        $response->assertDontSee('Guest Checkout');
        $response->assertDontSee('>Shop<', false);
        $response->assertSee('Call to order');
        $response->assertSee('tel:+251951379815');
    }

    public function test_home_page_shows_telegram_button_only_when_configured(): void
    {
        config(['hulumart.contact.telegram_url' => null]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertDontSee('Order on Telegram');

        config(['hulumart.contact.telegram_url' => 'https://t.me/hulumart_store']);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Order on Telegram')
            ->assertSee('https://t.me/hulumart_store');
    }

    public function test_home_page_caches_categories_and_products_and_sets_image_performance_attributes(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        Product::factory()->for($category)->create(['is_active' => true]);

        ShopController::clearHomeCache();
        $this->assertFalse(Cache::has(ShopController::CACHE_KEY_CATEGORIES));

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('fetchpriority="high"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('width="1280"', false);
        $response->assertSee('height="960"', false);

        $this->assertTrue(Cache::has(ShopController::CACHE_KEY_CATEGORIES));

        ShopController::clearHomeCache();
        $this->assertFalse(Cache::has(ShopController::CACHE_KEY_CATEGORIES));
    }

    public function test_home_page_displays_only_active_categories_and_products_from_database(): void
    {
        $activeCategory = Category::factory()->create(['name' => 'Fruits & Vegetables', 'is_active' => true]);
        $inactiveCategory = Category::factory()->inactive()->create(['name' => 'Hidden Category']);

        $activeProduct = Product::factory()->for($activeCategory)->create([
            'name' => 'Fresh Hass Avocados',
            'price' => 145.00,
            'stock' => 20,
            'is_active' => true,
        ]);

        Product::factory()->for($activeCategory)->inactive()->create([
            'name' => 'Archived Product',
        ]);

        $response = $this->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertSee($activeCategory->name);
        $response->assertDontSee($inactiveCategory->name);
        $response->assertDontSee($activeProduct->name);
        $response->assertDontSee('Archived Product');

        $categoryResponse = $this->get(route('categories.index', ['category' => $activeCategory->slug]));

        $categoryResponse->assertStatus(200);
        $categoryResponse->assertSee($activeProduct->name);
        $categoryResponse->assertSee('ETB 145.00');
        $categoryResponse->assertDontSee('Archived Product');
    }

    public function test_home_page_search_filters_products(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['name' => 'Yirgacheffe Coffee']);
        Product::factory()->for($category)->create(['name' => 'Roma Tomatoes']);

        $response = $this->get(route('categories.index', ['q' => 'Coffee']));

        $response->assertStatus(200);
        $response->assertSee('Yirgacheffe Coffee');
        $response->assertDontSee('Roma Tomatoes');
    }

    public function test_authentication_routes_and_links_are_removed(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee('Sign in');
        $response->assertDontSee('>Register<', false);

        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/dashboard')->assertNotFound();
    }
}
