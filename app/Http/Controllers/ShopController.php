<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the Hulu Mart customer-facing homepage.
     */
    public function home(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $featuredProducts = Product::query()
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

        $freshArrivals = ($search === '' && $categorySlug === '')
            ? Product::query()
                ->with('category')
                ->active()
                ->whereHas('category', fn ($query) => $query->active())
                ->latest('id')
                ->take(4)
                ->get()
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
}
