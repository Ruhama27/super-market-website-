<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Place a Cash-on-Delivery guest order inside a database transaction.
     *
     * @param  array{customer_name: string, phone: string, delivery_address: string, delivery_notes?: ?string}  $customerData
     */
    public function placeOrder(array $customerData, BasketService $basket): Order
    {
        $rawBasket = $basket->raw();

        if ($rawBasket === []) {
            throw ValidationException::withMessages([
                'basket' => 'Your shopping basket is empty.',
            ]);
        }

        $order = DB::transaction(function () use ($customerData, $rawBasket): Order {
            $products = Product::query()
                ->with('category')
                ->whereIn('id', array_keys($rawBasket))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $subtotal = 0.0;

            foreach ($rawBasket as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active || ! $product->category?->is_active) {
                    throw ValidationException::withMessages([
                        'basket' => 'One or more products in your basket are no longer available.',
                    ]);
                }

                if ($quantity < 1 || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'basket' => "Insufficient stock for {$product->name}. Available: {$product->stock}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineSubtotal = round($unitPrice * $quantity, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $lineItems[] = [
                    'product' => $product,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $order = Order::query()->create([
                'order_reference' => $this->generateUniqueReference(),
                'user_id' => null,
                'customer_name' => $customerData['customer_name'],
                'phone' => $customerData['phone'],
                'delivery_address' => $customerData['delivery_address'],
                'delivery_notes' => $customerData['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'payment_method' => Order::PAYMENT_CASH_ON_DELIVERY,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($lineItems as $item) {
                /** @var Product $product */
                $product = $item['product'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $item['product_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $order->load('items');
        });

        $basket->clear();

        return $order;
    }

    /**
     * Generate a unique, customer-friendly Hulu Mart order reference.
     */
    private function generateUniqueReference(): string
    {
        do {
            $reference = 'HM-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::query()->where('order_reference', $reference)->exists());

        return $reference;
    }
}
