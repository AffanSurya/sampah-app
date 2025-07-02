<?php

namespace Database\Factories;

use App\Models\WasteItem;
use App\Models\WasteOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'waste_order_id' => WasteOrder::factory(),
            'waste_item_id' => WasteItem::factory(),
            'weight' => $this->faker->randomFloat(2, 1, 20),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
