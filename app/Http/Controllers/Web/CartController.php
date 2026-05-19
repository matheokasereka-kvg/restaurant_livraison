<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('cart.index', ['cart' => $this->cart($request)]);
    }

    public function add(Request $request, Dish $dish): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $cart[$dish->id] = [
            'dish_id' => $dish->id,
            'restaurant_id' => $dish->restaurant_id,
            'name' => $dish->name,
            'price' => (float) $dish->price,
            'quantity' => ($cart[$dish->id]['quantity'] ?? 0) + 1,
        ];

        $request->session()->put('cart', $cart);

        return back()->with('status', 'Plat ajouté au panier.');
    }

    public function update(Request $request, Dish $dish): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:20']]);
        $cart = $request->session()->get('cart', []);

        if ($data['quantity'] === 0) {
            unset($cart[$dish->id]);
        } elseif (isset($cart[$dish->id])) {
            $cart[$dish->id]['quantity'] = $data['quantity'];
        }

        $request->session()->put('cart', $cart);

        return back();
    }

    public function checkout(Request $request): RedirectResponse
    {
        $cart = $this->cart($request);
        abort_if($cart['items']->isEmpty(), 422, 'Panier vide.');

        $data = $request->validate([
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_phone' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($request, $cart, $data): Order {
            $restaurantId = $cart['items']->first()['restaurant_id'];
            $order = Order::create([
                'user_id' => $request->user()->id,
                'restaurant_id' => $restaurantId,
                'subtotal' => $cart['subtotal'],
                'delivery_fee' => $cart['delivery_fee'],
                'total' => $cart['total'],
                ...$data,
            ]);

            foreach ($cart['items'] as $item) {
                $order->items()->create([
                    'dish_id' => $item['dish_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            $order->payment()->create([
                'provider' => 'cash',
                'status' => 'en attente',
                'amount' => $order->total,
            ]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('dashboard')->with('status', "Commande #{$order->id} créée.");
    }

    private function cart(Request $request): array
    {
        $items = collect($request->session()->get('cart', []));
        $subtotal = $items->sum(fn ($item) => $item['price'] * $item['quantity']);
        $deliveryFee = $items->isEmpty() ? 0 : 15;

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $subtotal + $deliveryFee,
        ];
    }
}
