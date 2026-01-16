<?php

namespace Database\Factories;

use App\Models\CategoryWaste;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CategoryWaste>
 */
class CategoryWasteFactory extends Factory
{
    protected $model = CategoryWaste::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            // Organik
            [
                'name' => 'Sisa Makanan/Sayur',
                'price_per_kg' => 800,
                'type' => 'Organik'
            ],
            [
                'name' => 'Serasah Daun/Ranting',
                'price_per_kg' => 500,
                'type' => 'Organik'
            ],
            // Kertas (Anorganik)
            [
                'name' => 'Kertas',
                'price_per_kg' => 2000,
                'type' => 'Anorganik'
            ],
            // Anorganik - Plastik
            [
                'name' => 'Plastik PP',
                'price_per_kg' => 4000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Plastik PET',
                'price_per_kg' => 3000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Plastik PVC',
                'price_per_kg' => 1000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Plastik HDPE',
                'price_per_kg' => 2000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Plastik LDPE',
                'price_per_kg' => 1000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Plastik PS',
                'price_per_kg' => 1000,
                'type' => 'Anorganik'
            ],
            // Anorganik - Logam
            [
                'name' => 'Besi',
                'price_per_kg' => 2000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Aluminium',
                'price_per_kg' => 5000,
                'type' => 'Anorganik'
            ],
            [
                'name' => 'Tembaga',
                'price_per_kg' => 8000,
                'type' => 'Anorganik'
            ],
            // Elektronik
            [
                'name' => 'Elektronik',
                'price_per_kg' => 5000,
                'type' => 'Elektronik'
            ],
            // Anorganik - Kaca
            [
                'name' => 'Kaca',
                'price_per_kg' => 2000,
                'type' => 'Anorganik'
            ]
        ];

        $selectedCategory = fake()->randomElement($categories);

        return [
            'name' => $selectedCategory['name'],
            'price_per_kg' => $selectedCategory['price_per_kg'],
            'type' => $selectedCategory['type']
        ];
    }
}
