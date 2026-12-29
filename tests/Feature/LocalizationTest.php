<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_switch_between_english_and_amharic(): void
    {
        $category = Category::factory()->create(['name' => 'Fruits & Vegetables', 'is_active' => true]);
        Product::factory()->for($category)->create(['name' => 'Fresh Avocados', 'is_active' => true]);

        // Default English
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('The Best and the Only')
            ->assertSee('Browse Products');

        // Switch to Amharic
        $this->get(route('locale.switch', 'am'))
            ->assertRedirect();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('ምርጡ እና ብቸኛው')
            ->assertSee('ምርቶችን ያስሱ');

        $this->get(route('categories.index'))
            ->assertStatus(200)
            ->assertSee('አትክልት እና ፍራፍሬ');

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('ስለ ሁሉ ማርት');

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('ያግኙን');

        // Switch back to English
        $this->get(route('locale.switch', 'en'))
            ->assertRedirect();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('The Best and the Only');
    }

    public function test_unsupported_locale_returns_404(): void
    {
        $this->get('/locale/fr')->assertNotFound();
    }
}
