<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 150, 5000);

        return [
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'phone' => '09'.fake()->numerify('########'),
            'delivery_address' => 'Bole Sub-city, Addis Ababa',
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'payment_method' => Order::PAYMENT_CASH_ON_DELIVERY,
            'status' => Order::STATUS_PENDING,
        ];
    }
}
