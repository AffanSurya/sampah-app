<?php

namespace Database\Factories;

use App\Models\WasteOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['Organik', 'Anorganik', 'B3 (Berbahaya)', 'Elektronik', 'Campuran'];

        $category = $this->faker->randomElement($categories);

        $weight = $this->faker->randomFloat(2, 1, 20);

        return [
            'waste_order_id' => WasteOrder::factory(),
            'category' => $category,
            'weight' => $weight,
            'points' => $weight,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
