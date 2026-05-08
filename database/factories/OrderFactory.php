<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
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
            'order_date' => fake()->dateTimeBetween('-4 months'),
            'shipping_address' => fake()->address(),
            'total_item_amount' => 0,
            'status' => fake()->randomElement(['CART', 'PROCESSING', 'SHIPPED', 'DELIVERED']),
        ];
    }
}
