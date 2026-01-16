<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use App\Models\WasteOrder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'administrator',
            'email' => 'admin@gmail.com',
            'password' => 'admin',
            'usertype' => 'admin',
        ]);

        Product::factory(20)->create();

        // Seed CategoryWaste first before creating WasteOrders
        $this->call([
            CategoryWasteSeeder::class,
        ]);

        // User::factory()->count(10)->create(); // Membuat 10 User

        // Address::factory()->count(5)->create(); // Membuat 5 alamat

        WasteOrder::factory()
            ->count(20)
            ->has(OrderItem::factory()->count(3)) // Setiap order punya 3 order item
            ->create();
    }
}
