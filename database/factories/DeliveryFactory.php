<?php

namespace Database\Factories;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Delivery> */
class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'driver_id' => User::factory()->state(['role' => 'livreur']),
            'status' => fake()->randomElement(['assignée', 'en route', 'arrivée', 'terminée']),
            'current_latitude' => fake()->latitude(33.45, 33.65),
            'current_longitude' => fake()->longitude(-7.75, -7.45),
        ];
    }
}
