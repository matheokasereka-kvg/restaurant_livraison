@extends('layouts.app')

@section('content')
<section class="mx-auto grid max-w-6xl gap-8 px-4 py-12 lg:grid-cols-[1fr_360px]">
    <div>
        <h1 class="text-4xl font-black">Panier</h1>
        <div class="mt-6 space-y-3">
            @forelse ($cart['items'] as $item)
                <div class="card flex items-center justify-between gap-4 p-4">
                    <div><h2 class="font-black">{{ $item['name'] }}</h2><p class="text-sm text-zinc-600">{{ number_format($item['price'], 2) }} DH</p></div>
                    <form method="POST" action="{{ route('cart.update', $item['dish_id']) }}" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <input class="form-input w-20" type="number" name="quantity" min="0" max="20" value="{{ $item['quantity'] }}">
                        <button class="btn-secondary">OK</button>
                    </form>
                </div>
            @empty
                <div class="card p-6 text-zinc-600">Votre panier est vide.</div>
            @endforelse
        </div>
    </div>
    <form method="POST" action="{{ route('cart.checkout') }}" class="card h-fit p-6">
        @csrf
        <h2 class="text-xl font-black">Commande</h2>
        <div class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between"><span>Sous-total</span><strong>{{ number_format($cart['subtotal'], 2) }} DH</strong></div>
            <div class="flex justify-between"><span>Livraison</span><strong>{{ number_format($cart['delivery_fee'], 2) }} DH</strong></div>
            <div class="flex justify-between border-t border-zinc-200 pt-3 text-lg"><span>Total</span><strong>{{ number_format($cart['total'], 2) }} DH</strong></div>
        </div>
        <label class="form-label mt-5">Adresse</label>
        <input class="form-input" name="delivery_address" required>
        <label class="form-label mt-4">Téléphone</label>
        <input class="form-input" name="delivery_phone" value="{{ auth()->user()->phone }}" required>
        <label class="form-label mt-4">Notes</label>
        <textarea class="form-input" name="notes" rows="3"></textarea>
        <button class="btn-primary mt-5 w-full" @disabled($cart['items']->isEmpty())>Passer commande</button>
    </form>
</section>
@endsection
