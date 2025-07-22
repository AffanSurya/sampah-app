<?php

namespace Database\Factories;

use App\Models\WasteOrder;
use App\Models\CategoryWaste;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $weight = $this->faker->randomFloat(2, 0.5, 20);

        return [
            'waste_order_id' => WasteOrder::factory(),
            'category_waste_id' => CategoryWaste::inRandomOrder()->first()?->id ?? CategoryWaste::factory(),
            'weight' => $weight,
            'nasabah_saldo' => (int) ($weight * $this->faker->numberBetween(500, 2000)),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
