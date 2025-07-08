<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WasteOrder>
 */
class WasteOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nasabah_id' => User::factory(),
            'petugas_id' => null,
            'address_id' => Address::factory(),
            'status' => $this->faker->randomElement(['pending', 'in_progress', 'completed']),
            'category' => $this->faker->randomElement(['organik', 'anorganik', 'campuran', 'B3', 'Elektronik']),
            'location' => $this->faker->address,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
