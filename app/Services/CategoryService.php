<?php

namespace App\Services;

use App\Http\Controllers\ShopController;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryService
{
    /**
     * Create a new category with a unique slug.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Category
    {
        $category = Category::query()->create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        ShopController::clearHomeCache();

        return $category;
    }

    /**
     * Update an existing category.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Category $category, array $data): Category
    {
        $slug = $category->name !== $data['name']
            ? $this->generateUniqueSlug($data['name'], $category->id)
            : $category->slug;

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        ShopController::clearHomeCache();

        return $category;
    }

    /**
     * Toggle whether a category is visible on the storefront.
     */
    public function toggleActive(Category $category): Category
    {
        $category->update(['is_active' => ! $category->is_active]);

        ShopController::clearHomeCache();

        return $category;
    }

    /**
     * Delete a category only when it has no associated products.
     */
    public function delete(Category $category): bool
    {
        if ($category->products()->exists()) {
            return false;
        }

        $category->delete();
        ShopController::clearHomeCache();

        return true;
    }

    /**
     * Generate a unique URL-safe slug for a category name.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
