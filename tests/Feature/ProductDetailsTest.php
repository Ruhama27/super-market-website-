<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    use RefreshDatabase;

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
        $response->assertDontSee('Add to Basket');
    }

    public function test_product_detail_page_displays_call_and_telegram_order_buttons(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Yirgacheffe Coffee 500g',
            'slug' => 'yirgacheffe-coffee-500g',
        ]);

        // Hidden when Telegram URL is empty
        config(['hulumart.contact.telegram_url' => '']);
        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertSee('Call to order')
            ->assertSee('tel:+251951379815')
            ->assertDontSee('Order on Telegram');

        // Shown with pre-filled product name when configured
        config(['hulumart.contact.telegram_url' => 'https://t.me/hulumart_store']);
        $expectedUrl = 'https://t.me/hulumart_store?text='.rawurlencode('I want to order: Yirgacheffe Coffee 500g');

        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertSee('Order on Telegram')
            ->assertSee($expectedUrl, false);
    }

    public function test_shop_basket_and_checkout_routes_are_removed(): void
    {
        $this->get('/shop')->assertNotFound();
        $this->get('/basket')->assertNotFound();
        $this->post('/basket', [])->assertNotFound();
        $this->get('/checkout')->assertNotFound();
        $this->post('/checkout', [])->assertNotFound();
    }
}
