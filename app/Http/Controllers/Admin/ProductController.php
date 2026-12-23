<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    /**
     * Display a paginated, filterable list of all products.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $products = Product::query()
            ->with('category')
            ->search($search)
            ->when(filled($categoryId), fn ($query) => $query->where('category_id', (int) $categoryId))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($status === 'low_stock', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<=', 5))
            ->when($status === 'out_of_stock', fn ($query) => $query->where('stock', '<=', 0))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategoryId' => $categoryId,
            'selectedStatus' => $status,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $product = $this->productService->create(
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Product \"{$product->name}\" has been added.");
    }

    /**
     * Show the form for editing an existing product.
     */
    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update an existing product's details, price, stock, or image.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $this->productService->update(
            $product,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Product \"{$product->name}\" has been updated.");
    }

    /**
     * Toggle active/inactive visibility for a product.
     */
    public function toggle(Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $product = $this->productService->toggleActive($product);
        $label = $product->is_active ? 'activated' : 'deactivated';

        return back()->with('status', "Product \"{$product->name}\" {$label}.");
    }

    /**
     * Delete a product and its stored image.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $name = $product->name;
        $this->productService->delete($product);

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Product \"{$name}\" has been deleted.");
    }
}
