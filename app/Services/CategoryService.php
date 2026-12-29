<?php

namespace App\Services;

use App\Http\Controllers\ShopController;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryService
{
    /**
     * Create a new category with a unique slug and optional background image.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $image = null): Category
    {
        $imagePath = $image ? $image->store('categories') : null;

        $category = Category::query()->create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'image' => $imagePath,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        ShopController::clearHomeCache();

        return $category;
    }

    /**
     * Update an existing category, optionally replacing or removing its background image.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Category $category, array $data, ?UploadedFile $image = null, bool $removeImage = false): Category
    {
        $imagePath = $category->image;

        if ($image) {
            $this->deleteImage($category->image);
            $imagePath = $image->store('categories');
        } elseif ($removeImage) {
            $this->deleteImage($category->image);
            $imagePath = null;
        }

        $slug = $category->name !== $data['name']
            ? $this->generateUniqueSlug($data['name'], $category->id)
            : $category->slug;

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'image' => $imagePath,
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

        $imagePath = $category->image;

        $category->delete();
        $this->deleteImage($imagePath);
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

    private function deleteImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::delete($path);
    }
}
