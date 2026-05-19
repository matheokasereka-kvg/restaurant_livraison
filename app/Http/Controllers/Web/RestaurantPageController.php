<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\View\View;

class RestaurantPageController extends Controller
{
    public function show(Restaurant $restaurant): View
    {
        return view('restaurants.show', [
            'restaurant' => $restaurant->load('dishes'),
        ]);
    }
}
