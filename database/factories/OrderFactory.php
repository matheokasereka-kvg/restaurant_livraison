<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 80, 360);

        return [
            'user_id' => User::factory()->state(['role' => 'client']),
            'restaurant_id' => Restaurant::factory(),
            'status' => fake()->randomElement(Order::STATUSES),
            'subtotal' => $subtotal,
            'delivery_fee' => 15,
            'total' => $subtotal + 15,
            'delivery_address' => fake()->address(),
            'delivery_phone' => fake()->phoneNumber(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
