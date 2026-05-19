<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Restaurant::with('owner')->latest()->paginate(12));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        return response()->json(Restaurant::create($data), 201);
    }

    public function show(Restaurant $restaurant): JsonResponse
    {
        return response()->json($restaurant->load(['owner', 'dishes', 'orders']));
    }

    public function update(Request $request, Restaurant $restaurant): JsonResponse
    {
        $restaurant->update($this->validated($request, true));

        return response()->json($restaurant);
    }

    public function destroy(Restaurant $restaurant): JsonResponse
    {
        $restaurant->delete();

        return response()->json(status: 204);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $prefix = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'user_id' => [$prefix, 'exists:users,id'],
            'name' => [$prefix, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'address' => [$prefix, 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => [$prefix, 'string', 'max:40'],
            'email' => ['nullable', 'email'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
