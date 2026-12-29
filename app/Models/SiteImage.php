<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

#[Fillable(['key', 'label', 'group', 'default_path', 'image_path', 'alt_text'])]
class SiteImage extends Model
{
    public const CACHE_KEY = 'hulumart.site_images';

    /**
     * Resolve the public URL for this image slot (custom upload or default asset).
     */
    public function url(): string
    {
        if (filled($this->image_path)) {
            return Storage::url($this->image_path);
        }

        return asset($this->default_path);
    }

    /**
     * Get the public URL for a named site image slot, falling back safely to the default asset path.
     */
    public static function urlFor(string $key, string $fallbackAsset): string
    {
        $map = self::cachedMap();
        $path = $map[$key]['image_path'] ?? null;

        if (filled($path)) {
            return Storage::url($path);
        }

        return asset($fallbackAsset);
    }

    /**
     * Get the alt text for a named site image slot, falling back to the provided default.
     */
    public static function altFor(string $key, string $fallbackAlt): string
    {
        $map = self::cachedMap();
        $alt = trim((string) ($map[$key]['alt_text'] ?? ''));

        return $alt !== '' ? $alt : $fallbackAlt;
    }

    /**
     * Clear the cached site images map.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Return a plain scalar array map of all site images keyed by slot key.
     *
     * @return array<string, array{image_path: string|null, alt_text: string|null}>
     */
    private static function cachedMap(): array
    {
        if (! Schema::hasTable('site_images')) {
            return [];
        }

        return Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes(30),
            fn (): array => self::query()
                ->get(['key', 'image_path', 'alt_text'])
                ->mapWithKeys(static fn (self $item): array => [
                    $item->key => [
                        'image_path' => $item->image_path,
                        'alt_text' => $item->alt_text,
                    ],
                ])
                ->all()
        );
    }
}
