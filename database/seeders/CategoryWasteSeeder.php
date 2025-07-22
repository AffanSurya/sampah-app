<?php

namespace Database\Seeders;

use App\Models\CategoryWaste;
use Illuminate\Database\Seeder;

class CategoryWasteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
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

        foreach ($categories as $category) {
            CategoryWaste::create($category);
        }
    }
}
