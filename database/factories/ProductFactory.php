<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sampah>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lokasi' => $this->faker->randomElement(['Slagreng', 'Kopek', 'Kwarigan', 'Sampung']),
            'petugas' => $this->faker->name(),
            'organik' => $this->faker->randomElement(['1', '2', '3', '4']),
            'anorganik' => $this->faker->randomElement(['1', '2', '3', '4']),
            'mix' => $this->faker->randomElement(['1', '2', '3', '4']),
            'tanggal' => $this->faker->date('Y-m-d', '2025-12-31'),  // Tahun antara 2020 dan 2025
        ];
    }
}
