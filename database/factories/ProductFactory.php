<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
            'uid' => User::inRandomOrder()->value('id') ?? User::factory(),
            'p_name' => fake()->company(),
            'p_description' => fake()->sentence(),
            'base_price' => fake()->randomFloat(2, 0, 1000),
            'stock' => fake()->randomNumber(2)
        ];
    }
}
