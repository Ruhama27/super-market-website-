<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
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
    public function home(Request $request): View|RedirectResponse
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        if ($search !== '' || $categorySlug !== '') {
            return redirect()->route('categories.index', array_filter([
                'category' => $categorySlug !== '' ? $categorySlug : null,
                'q' => $search !== '' ? $search : null,
            ]));
        }

        return view('shop.home', [
            'categories' => $this->getActiveCategories(),
        ]);
    }

    /**
     * Display the dedicated categories page and list products when filtered or searched.
     */
    public function categories(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $isUnfiltered = $search === '' && $categorySlug === '';

        $categories = $this->getActiveCategories();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $products = $isUnfiltered
            ? collect()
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
                ->get();

        return view('shop.categories', [
            'search' => $search,
            'activeCategory' => $activeCategory,
            'categories' => $categories,
            'products' => $products,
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
     * Fetch active categories with active product counts from cache.
     *
     * @return Collection<int, Category>
     */
    private function getActiveCategories(): Collection
    {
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

        return Category::hydrate($cachedCategories);
    }
}
