<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_expected_tables_and_columns_exist_and_unused_order_tables_are_dropped(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'is_admin'));
        $this->assertTrue(Schema::hasColumns('categories', [
            'id', 'name', 'slug', 'description', 'image', 'is_active', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('products', [
            'id', 'category_id', 'name', 'slug', 'description', 'price', 'stock', 'image_path', 'is_active', 'created_at', 'updated_at',
        ]));

        $this->assertFalse(Schema::hasTable('orders'));
        $this->assertFalse(Schema::hasTable('order_items'));
    }

    public function test_category_and_product_relationships_work(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 250.50,
            'stock' => 10,
        ]);

        $this->assertTrue($category->products->contains($product));
        $this->assertTrue($product->category->is($category));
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

        $this->assertSame(
            ['Beverages', 'Cleaning', 'Dairy', 'General', 'PASTINA', 'Pantry & Grains'],
            Category::query()->orderBy('id')->pluck('name')->all()
        );
        $this->assertSame(0, Product::query()->count());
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
