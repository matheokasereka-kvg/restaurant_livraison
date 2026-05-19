<?php

namespace Database\Seeders;

use App\Models\Delivery;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Principal',
            'email' => 'admin@restaurant.test',
            'role' => 'admin',
        ]);

        $driver = User::factory()->create([
            'name' => 'Livreur Demo',
            'email' => 'livreur@restaurant.test',
            'role' => 'livreur',
        ]);

        $client = User::factory()->create([
            'name' => 'Client Demo',
            'email' => 'client@restaurant.test',
            'role' => 'client',
        ]);

        $restaurants = Restaurant::factory()
            ->count(6)
            ->create()
            ->each(fn (Restaurant $restaurant) => Dish::factory()->count(8)->create([
                'restaurant_id' => $restaurant->id,
            ]));

        $restaurants->take(3)->each(function (Restaurant $restaurant) use ($client, $driver): void {
            $order = Order::factory()->create([
                'user_id' => $client->id,
                'restaurant_id' => $restaurant->id,
            ]);

            $restaurant->dishes()->take(3)->get()->each(function (Dish $dish) use ($order): void {
                $quantity = random_int(1, 3);
                $order->items()->create([
                    'dish_id' => $dish->id,
                    'quantity' => $quantity,
                    'unit_price' => $dish->price,
                    'total' => $dish->price * $quantity,
                ]);
            });

            Delivery::factory()->create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'provider' => 'cash',
                'status' => 'payé',
                'amount' => $order->total,
            ]);
        });

        $this->command->info('Comptes demo: admin@restaurant.test, livreur@restaurant.test, client@restaurant.test / mot de passe: password');
    }
}
