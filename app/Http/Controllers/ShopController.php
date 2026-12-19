<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ShopController extends Controller
{
    public const CACHE_KEY_CATEGORIES = 'hulumart.home.categories';

    public const CACHE_KEY_FEATURED_PRODUCTS = 'hulumart.home.featured_products';

    public const CACHE_KEY_FRESH_ARRIVALS = 'hulumart.home.fresh_arrivals';

    /**
     * Display the Hulu Mart customer-facing homepage.
     */
    public function home(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $isUnfiltered = $search === '' && $categorySlug === '';

        // Cache plain arrays so Laravel 13's safe unserialization (allowed_classes=false) works on database cache.
        $cachedCategories = Cache::remember(
            self::CACHE_KEY_CATEGORIES,
            now()->addMinutes(10),
            fn (): array => Category::query()
                ->active()
                ->withCount(['products' => fn ($query) => $query->active()])
                ->orderBy('id')
                ->get()
                ->map(static fn (Category $category): array => $category->toArray())
                ->all()
        );

        $categories = Category::hydrate($cachedCategories);

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $featuredProducts = $isUnfiltered
            ? $this->hydrateProducts(Cache::remember(
                self::CACHE_KEY_FEATURED_PRODUCTS,
                now()->addMinutes(10),
                fn (): array => $this->serializeProducts(
                    Product::query()
                        ->with('category')
                        ->active()
                        ->whereHas('category', fn ($query) => $query->active())
                        ->orderBy('id')
                        ->take(12)
                        ->get()
                )
            ))
            : Product::query()
                ->with('category')
                ->active()
                ->whereHas('category', fn ($query) => $query->active())
                ->when(
                    $categorySlug !== '',
                    fn ($query) => $query->whereHas('category', fn ($q) => $q->active()->where('slug', $categorySlug))
                )
                ->search($search)
                ->orderBy('id')
                ->take(12)
                ->get();

        $freshArrivals = $isUnfiltered
            ? $this->hydrateProducts(Cache::remember(
                self::CACHE_KEY_FRESH_ARRIVALS,
                now()->addMinutes(10),
                fn (): array => $this->serializeProducts(
                    Product::query()
                        ->with('category')
                        ->active()
                        ->whereHas('category', fn ($query) => $query->active())
                        ->latest('id')
                        ->take(4)
                        ->get()
                )
            ))
            : collect();

        return view('shop.home', [
            'search' => $search,
            'activeCategory' => $activeCategory,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'freshArrivals' => $freshArrivals,
        ]);
    }

    /**
     * Display an individual active product detail page with related items.
     */
    public function show(Product $product): View
    {
        $product->loadMissing('category');

        if (! $product->is_active || ! $product->category?->is_active) {
            abort(404);
        }

        $relatedProducts = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderByDesc('stock')
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Clear cached homepage categories and product lists.
     */
    public static function clearHomeCache(): void
    {
        Cache::forget(self::CACHE_KEY_CATEGORIES);
        Cache::forget(self::CACHE_KEY_FEATURED_PRODUCTS);
        Cache::forget(self::CACHE_KEY_FRESH_ARRIVALS);
    }

    /**
     * Convert a product collection into plain scalar arrays for safe caching.
     *
     * @return array<int, array<string, mixed>>
     */
    private function serializeProducts(Collection $products): array
    {
        return $products->map(static function (Product $product): array {
            $data = $product->getAttributes();
            $data['category_data'] = $product->category?->getAttributes();

            return $data;
        })->all();
    }

    /**
     * Hydrate cached product arrays back into Product models with their Category relation.
     *
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function hydrateProducts(array $rows): Collection
    {
        return collect($rows)->map(static function (array $row): Product {
            $categoryData = $row['category_data'] ?? null;
            unset($row['category_data']);

            $product = (new Product)->newFromBuilder($row);

            if (is_array($categoryData)) {
                $product->setRelation('category', (new Category)->newFromBuilder($categoryData));
            }

            return $product;
        });
    }
}
