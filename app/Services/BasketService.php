<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BasketService
{
    private const SESSION_KEY = 'basket';

    /**
     * Add a quantity of an active, in-stock product to the session basket.
     */
    public function add(Product $product, int $quantity = 1): void
    {
        $this->ensureProductIsOrderable($product);

        $basket = $this->raw();
        $currentQty = (int) ($basket[$product->id] ?? 0);
        $newQty = $currentQty + $quantity;

        if ($newQty > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} unit(s) of {$product->name} are currently available.",
            ]);
        }

        $basket[$product->id] = $newQty;
        session()->put(self::SESSION_KEY, $basket);
    }

    /**
     * Update the quantity for a product already in the basket.
     */
    public function update(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($product);

            return;
        }

        $this->ensureProductIsOrderable($product);

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} unit(s) of {$product->name} are currently available.",
            ]);
        }

        $basket = $this->raw();
        $basket[$product->id] = $quantity;
        session()->put(self::SESSION_KEY, $basket);
    }

    /**
     * Remove a product from the session basket.
     */
    public function remove(Product $product): void
    {
        $basket = $this->raw();
        unset($basket[$product->id]);

        if ($basket === []) {
            $this->clear();

            return;
        }

        session()->put(self::SESSION_KEY, $basket);
    }

    /**
     * Remove all items from the session basket.
     */
    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Total quantity of items currently stored in the session basket.
     */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * Determine whether the basket has no items.
     */
    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /**
     * Return raw [product_id => quantity] map from session.
     *
     * @return array<int, int>
     */
    public function raw(): array
    {
        $raw = session(self::SESSION_KEY, []);

        if (! is_array($raw)) {
            return [];
        }

        $normalized = [];
        foreach ($raw as $productId => $qty) {
            $id = (int) $productId;
            $q = (int) $qty;
            if ($id > 0 && $q > 0) {
                $normalized[$id] = $q;
            }
        }

        return $normalized;
    }

    /**
     * Hydrate basket items from the database and compute server-side totals.
     *
     * @return array{
     *     items: Collection<int, array{product: Product, quantity: int, unit_price: float, subtotal: float}>,
     *     subtotal: float,
     *     total: float,
     *     total_quantity: int
     * }
     */
    public function summary(): array
    {
        $raw = $this->raw();

        if ($raw === []) {
            return [
                'items' => collect(),
                'subtotal' => 0.0,
                'total' => 0.0,
                'total_quantity' => 0,
            ];
        }

        $products = Product::query()
            ->with('category')
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = collect();
        $subtotal = 0.0;
        $totalQuantity = 0;

        foreach ($raw as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product) {
                continue;
            }

            $unitPrice = (float) $product->price;
            $lineSubtotal = round($unitPrice * $quantity, 2);
            $subtotal = round($subtotal + $lineSubtotal, 2);
            $totalQuantity += $quantity;

            $items->push([
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $lineSubtotal,
            ]);
        }

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'total_quantity' => $totalQuantity,
        ];
    }

    /**
     * Ensure a product is active, belongs to an active category, and has stock.
     */
    private function ensureProductIsOrderable(Product $product): void
    {
        $product->loadMissing('category');

        if (! $product->is_active || ! $product->category?->is_active) {
            throw ValidationException::withMessages([
                'product' => 'This product is no longer available.',
            ]);
        }

        if ($product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => "{$product->name} is currently out of stock.",
            ]);
        }
    }
}
