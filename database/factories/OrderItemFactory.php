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
            'nasabah_points' => $weight,
            'petugas_points' => $weight * 0.1, // Example: 10% of weight for petugas
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
