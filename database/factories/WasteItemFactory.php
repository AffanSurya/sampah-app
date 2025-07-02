<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WasteItem>
 */
class WasteItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['Plastik', 'Kertas', 'Kaca', 'Logam', 'Organik']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
