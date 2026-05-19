<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Order::with(['customer', 'restaurant', 'items.dish', 'delivery', 'payment'])->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_phone' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.dish_id' => ['required', 'exists:dishes,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $order = DB::transaction(function () use ($data): Order {
            $dishes = Dish::whereIn('id', collect($data['items'])->pluck('dish_id'))->get()->keyBy('id');
            $subtotal = collect($data['items'])->sum(fn ($item) => $dishes[$item['dish_id']]->price * $item['quantity']);
            $deliveryFee = 15;

            $order = Order::create([
                'user_id' => $data['user_id'],
                'restaurant_id' => $data['restaurant_id'],
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'delivery_address' => $data['delivery_address'],
                'delivery_phone' => $data['delivery_phone'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $dish = $dishes[$item['dish_id']];
                $order->items()->create([
                    'dish_id' => $dish->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $dish->price,
                    'total' => $dish->price * $item['quantity'],
                ]);
            }

            $order->payment()->create(['amount' => $order->total]);

            return $order;
        });

        return response()->json($order->load(['items.dish', 'payment']), 201);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json($order->load(['customer', 'restaurant', 'items.dish', 'delivery.driver', 'payment']));
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(Order::STATUSES)],
            'delivery_address' => ['sometimes', 'string', 'max:255'],
            'delivery_phone' => ['sometimes', 'string', 'max:40'],
            'notes' => ['nullable', 'string'],
        ]);

        $order->update($data);

        return response()->json($order);
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json(status: 204);
    }
}
