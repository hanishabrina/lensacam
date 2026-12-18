<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('EQP-###')),
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Kamera', 'Lensa', 'Tenda Camping', 'Tas & Carrier', 'Aksesoris']),
            'price_per_day' => fake()->numberBetween(50000, 350000),
            'stock' => fake()->numberBetween(1, 10),
        ];
    }
}
