<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShopFilterRequest;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the Hulu Mart customer-facing homepage.
     */
    public function home(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $featuredProducts = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->search($search)
            ->orderBy('id')
            ->take(8)
            ->get();

        $freshArrivals = $search === ''
            ? Product::query()
                ->with('category')
                ->active()
                ->whereHas('category', fn ($query) => $query->active())
                ->latest('id')
                ->take(4)
                ->get()
            : collect();

        $bestSellers = $this->loadBestSellers($search);

        return view('shop.home', [
            'search' => $search,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'freshArrivals' => $freshArrivals,
            'bestSellers' => $bestSellers,
        ]);
    }

    /**
     * Display the filterable, searchable, paginated product catalogue.
     */
    public function index(ShopFilterRequest $request): View
    {
        $filters = $request->filters();

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $activeCategory = $filters['category'] !== ''
            ? $categories->firstWhere('slug', $filters['category'])
            : null;

        $productsQuery = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->search($filters['q'])
            ->when(
                $filters['category'] !== '',
                fn ($query) => $query->whereHas('category', fn ($q) => $q->active()->where('slug', $filters['category']))
            )
            ->when($filters['min_price'] !== null, fn ($query) => $query->where('price', '>=', $filters['min_price']))
            ->when($filters['max_price'] !== null, fn ($query) => $query->where('price', '<=', $filters['max_price']));

        match ($filters['sort']) {
            'price_asc' => $productsQuery->orderBy('price', 'asc')->orderBy('id', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc')->orderBy('id', 'asc'),
            'name_asc' => $productsQuery->orderBy('name', 'asc')->orderBy('id', 'asc'),
            'newest' => $productsQuery->orderByDesc('created_at')->orderByDesc('id'),
            default => $productsQuery->orderBy('id', 'asc'),
        };

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'filters' => $filters,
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
     * Load best-selling active products only when real order data exists.
     */
    private function loadBestSellers(string $search): Collection
    {
        if ($search !== '' || ! OrderItem::query()->exists()) {
            return collect();
        }

        return Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->withSum('orderItems as total_sold', 'quantity')
            ->having('total_sold', '>', 0)
            ->orderByDesc('total_sold')
            ->take(4)
            ->get();
    }
}
