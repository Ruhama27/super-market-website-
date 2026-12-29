<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $categoryService) {}

    /**
     * Display a list of all categories with product counts.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = $this->categoryService->create(
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "Category \"{$category->name}\" has been created.");
    }

    /**
     * Show the form for editing an existing category.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update an existing category.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->categoryService->update(
            $category,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "Category \"{$category->name}\" has been updated.");
    }

    /**
     * Toggle active/inactive visibility for a category.
     */
    public function toggle(Category $category): RedirectResponse
    {
        $category = $this->categoryService->toggleActive($category);
        $label = $category->is_active ? 'activated' : 'deactivated';

        return back()->with('status', "Category \"{$category->name}\" {$label}.");
    }

    /**
     * Delete a category if it contains no products.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $name = $category->name;

        if (! $this->categoryService->delete($category)) {
            return back()->with('error', "Cannot delete \"{$name}\" while it still has products. Move or delete its products first.");
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "Category \"{$name}\" has been deleted.");
    }
}
