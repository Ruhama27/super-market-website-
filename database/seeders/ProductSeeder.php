<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Clear sample products so Featured Products and Fresh Arrivals stay empty until real items are added.
     */
    public function run(): void
    {
        Product::query()->delete();
    }
}
