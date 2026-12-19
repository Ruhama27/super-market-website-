<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasketAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_customers_can_add_update_remove_and_clear_basket_items(): void
    {
        $category = Category::factory()->create();
        $milk = Product::factory()->for($category)->create([
            'name' => 'Fresh Milk 1L',
            'price' => 125.00,
            'stock' => 10,
        ]);
        $bread = Product::factory()->for($category)->create([
            'name' => 'Whole Wheat Loaf',
            'price' => 95.00,
            'stock' => 10,
        ]);

        // Add items
        $this->post(route('basket.store'), ['product_id' => $milk->id, 'quantity' => 2])
            ->assertRedirect();
        $this->post(route('basket.store'), ['product_id' => $bread->id, 'quantity' => 1])
            ->assertRedirect();

        // Persistence across pages & header badge count
        $this->get(route('shop.index'))
            ->assertStatus(200)
            ->assertSee('Shopping basket (3 items)');

        $this->get(route('basket.index'))
            ->assertStatus(200)
            ->assertSee('Fresh Milk 1L')
            ->assertSee('Whole Wheat Loaf')
            ->assertSee('ETB 345.00');

        // Update quantity
        $this->patch(route('basket.update', $milk), ['quantity' => 3])
            ->assertRedirect(route('basket.index'));

        $this->get(route('basket.index'))
            ->assertSee('ETB 470.00');

        // Remove single item
        $this->delete(route('basket.destroy', $bread))
            ->assertRedirect(route('basket.index'));

        $this->get(route('basket.index'))
            ->assertDontSee('ETB 95.00')
            ->assertSee('ETB 375.00');

        // Clear basket
        $this->delete(route('basket.clear'))
            ->assertRedirect(route('basket.index'));

        $this->get(route('basket.index'))
            ->assertSee('Your basket is empty');
    }

    public function test_inactive_and_out_of_stock_products_cannot_be_added_to_basket(): void
    {
        $activeCategory = Category::factory()->create(['is_active' => true]);
        $inactiveCategory = Category::factory()->inactive()->create();

        $inactiveProduct = Product::factory()->for($activeCategory)->inactive()->create(['stock' => 10]);
        $hiddenCategoryProduct = Product::factory()->for($inactiveCategory)->create(['stock' => 10]);
        $outOfStockProduct = Product::factory()->for($activeCategory)->outOfStock()->create();

        $this->post(route('basket.store'), ['product_id' => $inactiveProduct->id, 'quantity' => 1])
            ->assertSessionHasErrors('product');

        $this->post(route('basket.store'), ['product_id' => $hiddenCategoryProduct->id, 'quantity' => 1])
            ->assertSessionHasErrors('product');

        $this->post(route('basket.store'), ['product_id' => $outOfStockProduct->id, 'quantity' => 1])
            ->assertSessionHasErrors('quantity');
    }

    public function test_basket_prevents_quantities_above_available_stock(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock' => 3]);

        $this->post(route('basket.store'), ['product_id' => $product->id, 'quantity' => 4])
            ->assertSessionHasErrors('quantity');

        $this->post(route('basket.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertSessionHasNoErrors();

        $this->patch(route('basket.update', $product), ['quantity' => 5])
            ->assertSessionHasErrors('quantity');
    }

    public function test_checkout_requires_non_empty_basket_and_validates_fields_and_ethiopian_phone(): void
    {
        $this->get(route('checkout.index'))
            ->assertRedirect(route('basket.index'));

        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock' => 5, 'price' => 200.00]);

        $this->post(route('basket.store'), ['product_id' => $product->id, 'quantity' => 1]);

        $this->get(route('checkout.index'))->assertStatus(200);
        $token = session('checkout_token');

        // Missing required fields + invalid phone
        $this->post(route('checkout.store'), [
            'customer_name' => '',
            'phone' => '12345',
            'delivery_address' => '',
            'checkout_token' => $token,
        ])->assertSessionHasErrors(['customer_name', 'phone', 'delivery_address']);

        // +2519XXXXXXXX format works
        $this->post(route('checkout.store'), [
            'customer_name' => 'Selamawit Tadesse',
            'phone' => '+251911223344',
            'delivery_address' => 'Bole Medhanialem, Addis Ababa',
            'delivery_notes' => 'Call on arrival',
            'checkout_token' => $token,
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Selamawit Tadesse',
            'phone' => '+251911223344',
            'payment_method' => Order::PAYMENT_CASH_ON_DELIVERY,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_successful_cod_order_calculates_server_totals_reduces_stock_clears_basket_and_shows_confirmation(): void
    {
        $category = Category::factory()->create();
        $coffee = Product::factory()->for($category)->create([
            'name' => 'Yirgacheffe Coffee 500g',
            'price' => 580.00,
            'stock' => 10,
        ]);
        $honey = Product::factory()->for($category)->create([
            'name' => 'Tigray White Honey',
            'price' => 950.00,
            'stock' => 4,
        ]);

        $this->post(route('basket.store'), ['product_id' => $coffee->id, 'quantity' => 2]);
        $this->post(route('basket.store'), ['product_id' => $honey->id, 'quantity' => 1]);

        $this->get(route('checkout.index'))->assertStatus(200);
        $token = session('checkout_token');

        // Even if tampered price/total are sent, server ignores them
        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Dawit Bekele',
            'phone' => '0912345678',
            'delivery_address' => 'Kazanchis, Addis Ababa',
            'delivery_notes' => 'Leave at reception',
            'subtotal' => 1.00,
            'total' => 1.00,
            'checkout_token' => $token,
        ]);

        $order = Order::query()->with('items')->first();
        $this->assertNotNull($order);
        $this->assertNull($order->user_id);
        $this->assertStringStartsWith('HM-', $order->order_reference);
        $this->assertSame('2110.00', $order->subtotal);
        $this->assertSame('2110.00', $order->total);
        $this->assertSame(Order::PAYMENT_CASH_ON_DELIVERY, $order->payment_method);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertCount(2, $order->items);

        // Stock reduced
        $this->assertSame(8, $coffee->fresh()->stock);
        $this->assertSame(3, $honey->fresh()->stock);

        // Basket cleared
        $this->assertEmpty(session('basket', []));

        // Confirmation page renders
        $response->assertRedirect(route('checkout.confirmation', $order));
        $this->get(route('checkout.confirmation', $order))
            ->assertStatus(200)
            ->assertSee($order->order_reference)
            ->assertSee('Dawit Bekele')
            ->assertSee('Yirgacheffe Coffee 500g')
            ->assertSee('ETB 2,110.00')
            ->assertSee('Cash on Delivery');

        // Duplicate submission with consumed token does not create a second order
        $this->post(route('checkout.store'), [
            'customer_name' => 'Dawit Bekele',
            'phone' => '0912345678',
            'delivery_address' => 'Kazanchis, Addis Ababa',
            'checkout_token' => $token,
        ])->assertRedirect(route('checkout.confirmation', $order));

        $this->assertSame(1, Order::query()->count());
    }

    public function test_insufficient_stock_during_checkout_rolls_back_without_partial_order(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Fresh Avocados',
            'price' => 145.00,
            'stock' => 5,
        ]);

        $this->post(route('basket.store'), ['product_id' => $product->id, 'quantity' => 4]);
        $this->get(route('checkout.index'));
        $token = session('checkout_token');

        // Simulate concurrent purchase reducing stock before checkout submits
        $product->update(['stock' => 2]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Meron Alemu',
            'phone' => '0911001100',
            'delivery_address' => 'CMC, Addis Ababa',
            'checkout_token' => $token,
        ])->assertSessionHasErrors('basket');

        $this->assertSame(0, Order::query()->count());
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertNotEmpty(session('basket', []));
    }

    public function test_order_confirmation_cannot_be_viewed_from_another_session(): void
    {
        $order = Order::factory()->create([
            'order_reference' => 'HM-20261219-SECRET',
        ]);

        $this->get(route('checkout.confirmation', $order))
            ->assertNotFound();
    }
}
