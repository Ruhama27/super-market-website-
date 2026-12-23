<?php

namespace App\Services;

use App\Http\Controllers\ShopController;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Create a new product and store its uploaded image if provided.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $image = null): Product
    {
        $imagePath = $image ? $image->store('products') : null;

        $product = Product::query()->create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $imagePath,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        ShopController::clearHomeCache();

        return $product;
    }

    /**
     * Update an existing product, optionally replacing or removing its image.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Product $product, array $data, ?UploadedFile $image = null, bool $removeImage = false): Product
    {
        $imagePath = $product->image_path;

        if ($image) {
            $this->deleteImage($product->image_path);
            $imagePath = $image->store('products');
        } elseif ($removeImage) {
            $this->deleteImage($product->image_path);
            $imagePath = null;
        }

        $slug = $product->name !== $data['name']
            ? $this->generateUniqueSlug($data['name'], $product->id)
            : $product->slug;

        $product->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $imagePath,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        ShopController::clearHomeCache();

        return $product;
    }

    /**
     * Toggle whether a product is active on the public storefront.
     */
    public function toggleActive(Product $product): Product
    {
        $product->update(['is_active' => ! $product->is_active]);

        ShopController::clearHomeCache();

        return $product;
    }

    /**
     * Delete a product and remove its stored image file if present.
     */
    public function delete(Product $product): void
    {
        $imagePath = $product->image_path;

        $product->delete();
        $this->deleteImage($imagePath);

        ShopController::clearHomeCache();
    }

    /**
     * Generate a URL-safe unique slug for a product name.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Safely remove an image file from the configured default disk.
     */
    private function deleteImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::delete($path);
    }
}
