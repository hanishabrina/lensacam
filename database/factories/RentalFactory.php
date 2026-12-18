<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rental>
 */
class RentalFactory extends Factory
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
            'equipment_id' => Equipment::factory(),
            'rental_date' => now()->toDateString(),
            'return_date' => now()->addDays(2)->toDateString(),
            'total_price' => 300000,
            'status' => 'dipinjam',
        ];
    }
}
