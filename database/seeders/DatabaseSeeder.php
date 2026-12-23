<?php

namespace Database\Seeders;

use App\Http\Controllers\ShopController;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call([
                CategorySeeder::class,
                ProductSeeder::class,
                AdminUserSeeder::class,
            ]);
        });

        ShopController::clearHomeCache();
    }
}
