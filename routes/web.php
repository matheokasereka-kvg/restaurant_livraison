<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\RestaurantPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/restaurants/{restaurant}', [RestaurantPageController::class, 'show'])->name('restaurants.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/connexion', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
    Route::get('/inscription', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
    Route::get('/mot-de-passe-oublie', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [AuthController::class, 'forgot'])->name('password.email');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
    Route::post('/panier/{dish}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/panier/{dish}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/commande', [CartController::class, 'checkout'])->name('cart.checkout');
});
