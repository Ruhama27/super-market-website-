<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToBasketRequest;
use App\Http\Requests\UpdateBasketRequest;
use App\Models\Product;
use App\Services\BasketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BasketController extends Controller
{
    public function __construct(private readonly BasketService $basket) {}

    /**
     * Display the customer's shopping basket.
     */
    public function index(): View
    {
        return view('basket.index', [
            'summary' => $this->basket->summary(),
        ]);
    }

    /**
     * Add a product to the session-based shopping basket.
     */
    public function store(AddToBasketRequest $request): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->validated('product_id'));
        $quantity = (int) ($request->validated('quantity') ?? 1);

        $this->basket->add($product, $quantity);

        return back()->with('success', "{$product->name} added to your basket.");
    }

    /**
     * Update the quantity of a product in the basket.
     */
    public function update(UpdateBasketRequest $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->validated('quantity');

        $this->basket->update($product, $quantity);

        $message = $quantity > 0
            ? "Updated quantity for {$product->name}."
            : "{$product->name} removed from your basket.";

        return redirect()->route('basket.index')->with('success', $message);
    }

    /**
     * Remove a single product from the basket.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->basket->remove($product);

        return redirect()->route('basket.index')->with('success', "{$product->name} removed from your basket.");
    }

    /**
     * Clear all items from the basket.
     */
    public function clear(): RedirectResponse
    {
        $this->basket->clear();

        return redirect()->route('basket.index')->with('success', 'Your basket has been cleared.');
    }
}
