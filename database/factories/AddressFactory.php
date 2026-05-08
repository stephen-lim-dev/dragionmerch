<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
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
            'uid' => User::inRandomOrder()->value('id') ?? User::factory(),
            'address' => fake()->address(),
            'zip_code' => fake()->numberBetween(4100, 4200)
        ];
    }
}
