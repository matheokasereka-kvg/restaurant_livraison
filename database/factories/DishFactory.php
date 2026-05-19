<?php

namespace Database\Factories;

use App\Models\Dish;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Dish> */
class DishFactory extends Factory
{
    public function definition(): array
    {
        return [
            'restaurant_id' => Restaurant::factory(),
            'name' => fake()->randomElement(['Burger maison', 'Tacos poulet', 'Pizza royale', 'Salade fraîche', 'Pâtes pesto']),
            'description' => fake()->sentence(10),
            'category' => fake()->randomElement(['Burgers', 'Pizzas', 'Tacos', 'Salades', 'Desserts']),
            'price' => fake()->randomFloat(2, 35, 145),
            'image' => null,
            'is_available' => true,
        ];
    }
}
