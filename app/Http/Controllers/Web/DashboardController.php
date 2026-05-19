<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $orders = Order::with(['restaurant', 'customer', 'delivery.driver'])->latest();

        if ($user->isRole('client')) {
            $orders->where('user_id', $user->id);
        }

        if ($user->isRole('restaurant')) {
            $restaurantIds = $user->restaurants()->pluck('id');
            $orders->whereIn('restaurant_id', $restaurantIds);
        }

        if ($user->isRole('livreur')) {
            $orders->whereHas('delivery', fn ($query) => $query->where('driver_id', $user->id));
        }

        return view('dashboard', [
            'orders' => $orders->take(8)->get(),
            'stats' => [
                'users' => User::count(),
                'restaurants' => Restaurant::count(),
                'orders' => Order::count(),
                'deliveries' => Delivery::count(),
                'revenue' => Order::where('status', 'livrée')->sum('total'),
            ],
        ]);
    }
}
