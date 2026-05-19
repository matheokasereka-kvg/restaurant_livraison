<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Dish::with('restaurant')->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(Dish::create($this->validated($request)), 201);
    }

    public function show(Dish $dish): JsonResponse
    {
        return response()->json($dish->load('restaurant'));
    }

    public function update(Request $request, Dish $dish): JsonResponse
    {
        $dish->update($this->validated($request, true));

        return response()->json($dish);
    }

    public function destroy(Dish $dish): JsonResponse
    {
        $dish->delete();

        return response()->json(status: 204);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $prefix = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'restaurant_id' => [$prefix, 'exists:restaurants,id'],
            'name' => [$prefix, 'string', 'max:255'],
            'description' => [$prefix, 'string'],
            'category' => [$prefix, 'string', 'max:100'],
            'price' => [$prefix, 'numeric', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'is_available' => ['sometimes', 'boolean'],
        ]);
    }
}
