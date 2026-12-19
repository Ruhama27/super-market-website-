<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $response->assertSee('Everything You Need,');
        $response->assertSee('Browse Products');
        $response->assertSee('About Us');
        $response->assertSee('Ethiopian Birr (ETB)');
        $response->assertDontSee('Basket');
        $response->assertDontSee('>Shop<', false);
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

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee($activeCategory->name);
        $response->assertSee($activeProduct->name);
        $response->assertSee('ETB 145.00');
        $response->assertDontSee($inactiveCategory->name);
        $response->assertDontSee('Archived Product');
    }

    public function test_home_page_search_filters_products(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['name' => 'Yirgacheffe Coffee']);
        Product::factory()->for($category)->create(['name' => 'Roma Tomatoes']);

        $response = $this->get(route('home', ['q' => 'Coffee']));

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
