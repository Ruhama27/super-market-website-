<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_expected_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'is_admin'));
        $this->assertTrue(Schema::hasColumns('categories', [
            'id', 'name', 'slug', 'description', 'image', 'is_active', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('products', [
            'id', 'category_id', 'name', 'slug', 'description', 'price', 'stock', 'image_path', 'is_active', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('orders', [
            'id', 'user_id', 'customer_name', 'phone', 'delivery_address', 'subtotal', 'total', 'payment_method', 'status', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('order_items', [
            'id', 'order_id', 'product_id', 'product_name', 'unit_price', 'quantity', 'subtotal', 'created_at', 'updated_at',
        ]));
    }

    public function test_eloquent_relationships_work_across_all_models(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 250.50,
            'stock' => 10,
        ]);

        $order = Order::factory()->for($user)->create([
            'subtotal' => 501.00,
            'total' => 501.00,
        ]);

        $orderItem = OrderItem::factory()->for($order)->for($product)->create([
            'product_name' => $product->name,
            'unit_price' => 250.50,
            'quantity' => 2,
            'subtotal' => 501.00,
        ]);

        $this->assertTrue($user->orders->contains($order));
        $this->assertTrue($order->user->is($user));
        $this->assertTrue($category->products->contains($product));
        $this->assertTrue($product->category->is($category));
        $this->assertTrue($order->items->contains($orderItem));
        $this->assertTrue($orderItem->order->is($order));
        $this->assertTrue($orderItem->product->is($product));
    }

    public function test_order_item_snapshot_is_preserved_when_product_is_deleted(): void
    {
        $product = Product::factory()->create([
            'name' => 'Yirgacheffe Coffee 500g',
            'price' => 580.00,
        ]);

        $order = Order::factory()->create([
            'subtotal' => 580.00,
            'total' => 580.00,
        ]);

        $item = OrderItem::factory()->for($order)->for($product)->create([
            'product_name' => 'Yirgacheffe Coffee 500g',
            'unit_price' => 580.00,
            'quantity' => 1,
            'subtotal' => 580.00,
        ]);

        $product->delete();
        $item->refresh();

        $this->assertNull($item->product_id);
        $this->assertSame('Yirgacheffe Coffee 500g', $item->product_name);
        $this->assertSame('580.00', $item->unit_price);
        $this->assertSame('580.00', $item->subtotal);
    }

    public function test_order_is_preserved_when_user_is_deleted(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();

        $user->delete();
        $order->refresh();

        $this->assertNull($order->user_id);
        $this->assertDatabaseHas('orders', ['id' => $order->id]);
    }

    public function test_model_scopes_filter_correctly(): void
    {
        $activeCategory = Category::factory()->create(['is_active' => true]);
        $inactiveCategory = Category::factory()->inactive()->create();

        $matchingProduct = Product::factory()->for($activeCategory)->create([
            'name' => 'White Teff Flour',
            'stock' => 15,
            'is_active' => true,
        ]);

        Product::factory()->for($activeCategory)->outOfStock()->create([
            'name' => 'Out of Stock Item',
            'is_active' => true,
        ]);

        Product::factory()->for($inactiveCategory)->create([
            'name' => 'Inactive Teff Item',
            'stock' => 10,
            'is_active' => false,
        ]);

        $this->assertCount(1, Category::query()->active()->get());
        $this->assertCount(2, Product::query()->active()->get());
        $this->assertCount(1, Product::query()->active()->inStock()->get());
        $this->assertTrue(Product::query()->active()->search('Teff')->get()->contains($matchingProduct));
        $this->assertCount(1, Product::query()->active()->search('Teff')->get());
    }

    public function test_seeders_create_categories_and_products_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(7, Category::query()->count());
        $this->assertSame(17, Product::query()->count());
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $user = User::create([
            'name' => 'Regular Customer',
            'email' => 'customer@example.com',
            'password' => 'password123',
            'is_admin' => true,
        ]);

        $user->refresh();

        $this->assertFalse($user->isAdmin());
    }
}
