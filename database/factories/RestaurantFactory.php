<?php

namespace Database\Factories;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Restaurant> */
class RestaurantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'restaurant']),
            'name' => fake()->company(),
            'description' => fake()->sentence(12),
            'logo' => null,
            'cover_image' => null,
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'latitude' => fake()->latitude(33.45, 33.65),
            'longitude' => fake()->longitude(-7.75, -7.45),
            'is_active' => true,
        ];
    }
}
