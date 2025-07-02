<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'street' => $this->faker->streetAddress(),
            'rt' => $this->faker->randomNumber(nbDigits: 2),
            'rw' => $this->faker->randomNumber(nbDigits: 2),
            'district' => $this->faker->city(),
            'city' => $this->faker->city(),
            'province' => $this->faker->state(),
            'postal_code' => $this->faker->postcode(),
            'notes' => $this->faker->address(),
            'latitude' => $this->faker->latitude(-7.630854372113144, -7.685361919340013),
            'longitude' => $this->faker->longitude(111.52353047359256, 111.67733805149338),
        ];
    }
}
