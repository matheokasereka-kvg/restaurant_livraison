<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Delivery::with(['order.restaurant', 'driver'])->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'driver_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', Rule::in(['assignée', 'en route', 'arrivée', 'terminée'])],
            'current_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'current_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        return response()->json(Delivery::create($data), 201);
    }

    public function show(Delivery $delivery): JsonResponse
    {
        return response()->json($delivery->load(['order.restaurant', 'driver']));
    }

    public function update(Request $request, Delivery $delivery): JsonResponse
    {
        $data = $request->validate([
            'driver_id' => ['nullable', 'exists:users,id'],
            'status' => ['sometimes', Rule::in(['assignée', 'en route', 'arrivée', 'terminée'])],
            'current_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'current_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        if (($data['status'] ?? null) === 'en route') {
            $data['picked_up_at'] = now();
        }

        if (($data['status'] ?? null) === 'terminée') {
            $data['delivered_at'] = now();
            $delivery->order()->update(['status' => 'livrée']);
        }

        $delivery->update($data);

        return response()->json($delivery);
    }

    public function destroy(Delivery $delivery): JsonResponse
    {
        $delivery->delete();

        return response()->json(status: 204);
    }
}
