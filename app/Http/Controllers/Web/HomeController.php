<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'restaurants' => Restaurant::with('dishes')->where('is_active', true)->latest()->get(),
        ]);
    }
}
