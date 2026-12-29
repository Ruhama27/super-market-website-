<?php

namespace App\Services;

use App\Models\SiteImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SiteImageService
{
    /**
     * Default editable image slots across the public storefront.
     *
     * @return array<int, array{key: string, label: string, group: string, default_path: string, alt_text: string}>
     */
    public function slots(): array
    {
        return [
            [
                'key' => 'hero_storefront',
                'label' => 'Homepage Hero Image',
                'group' => 'Hero',
                'default_path' => 'images/hero-storefront.jpg',
                'alt_text' => 'Hulu Mart storefront — All You Need, Debre Birhan',
            ],
            [
                'key' => 'about_home',
                'label' => 'Homepage About Section Image',
                'group' => 'About',
                'default_path' => 'images/about-shelves.jpg',
                'alt_text' => 'Well-stocked Hulu Mart shelves with pantry staples, grains, pasta, and baby care',
            ],
            [
                'key' => 'about_story',
                'label' => 'About Us Page Image',
                'group' => 'About',
                'default_path' => 'images/about-story-shelves.jpg',
                'alt_text' => 'Hulu Mart shelves with pantry essentials, baby care, dairy powder, and cleaning supplies',
            ],
            [
                'key' => 'gallery_home',
                'label' => 'Gallery 1 — Home Goods & Bedding',
                'group' => 'Gallery',
                'default_path' => 'images/gallery-store-home.jpg',
                'alt_text' => 'Hulu Mart pillows, bedding, and home goods display',
            ],
            [
                'key' => 'gallery_pantry',
                'label' => 'Gallery 2 — Pantry & Baby Care',
                'group' => 'Gallery',
                'default_path' => 'images/gallery-store-pantry.jpg',
                'alt_text' => 'Hulu Mart pantry shelves with dairy powder, oats, sauces, and cooking oils',
            ],
            [
                'key' => 'gallery_beverages',
                'label' => 'Gallery 3 — Beverages & Drinks',
                'group' => 'Gallery',
                'default_path' => 'images/gallery-store-beverages.jpg',
                'alt_text' => 'Hulu Mart beverages, wine, and spirits shelf',
            ],
            [
                'key' => 'gallery_personal_care',
                'label' => 'Gallery 4 — Personal Care & Skincare',
                'group' => 'Gallery',
                'default_path' => 'images/gallery-store-personal-care.jpg',
                'alt_text' => 'Hulu Mart personal care, lotions, shampoos, and skincare shelves',
            ],
        ];
    }

    /**
     * Ensure all editable site image slots exist in the database.
     */
    public function syncDefaults(): void
    {
        foreach ($this->slots() as $slot) {
            SiteImage::query()->firstOrCreate(
                ['key' => $slot['key']],
                [
                    'label' => $slot['label'],
                    'group' => $slot['group'],
                    'default_path' => $slot['default_path'],
                    'alt_text' => $slot['alt_text'],
                ]
            );
        }
    }

    /**
     * Update a site image slot with a new uploaded file or reset it back to the default asset.
     */
    public function update(SiteImage $siteImage, ?UploadedFile $image = null, ?string $altText = null, bool $resetToDefault = false): SiteImage
    {
        $imagePath = $siteImage->image_path;

        if ($image) {
            $this->deleteImage($siteImage->image_path);
            $imagePath = $image->store('site-images');
        } elseif ($resetToDefault) {
            $this->deleteImage($siteImage->image_path);
            $imagePath = null;
        }

        $siteImage->update([
            'image_path' => $imagePath,
            'alt_text' => $altText !== null ? trim($altText) : $siteImage->alt_text,
        ]);

        SiteImage::clearCache();

        return $siteImage;
    }

    private function deleteImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::delete($path);
    }
}
