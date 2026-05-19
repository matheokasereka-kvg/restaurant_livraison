@extends('layouts.app')

@section('content')
<section class="bg-zinc-950 text-white">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 md:grid-cols-[1fr_380px]">
        <div>
            <h1 class="text-4xl font-black">{{ $restaurant->name }}</h1>
            <p class="mt-3 text-zinc-300">{{ $restaurant->description }}</p>
            <p class="mt-4 text-sm text-emerald-300">{{ $restaurant->address }} - {{ $restaurant->phone }}</p>
        </div>
        <div id="delivery-map" class="h-64 rounded bg-zinc-800" data-lat="{{ $restaurant->latitude }}" data-lng="{{ $restaurant->longitude }}" data-key="{{ config('services.google_maps.key') }}"></div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-4 py-10">
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($restaurant->dishes as $dish)
            <article class="card p-5">
                <div class="mb-4 h-36 rounded bg-cover bg-center" style="background-image:url('{{ $dish->image ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80' }}')"></div>
                <p class="text-sm font-bold text-emerald-700">{{ $dish->category }}</p>
                <h2 class="mt-1 text-xl font-black">{{ $dish->name }}</h2>
                <p class="mt-2 text-sm text-zinc-600">{{ $dish->description }}</p>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-lg font-black">{{ number_format((float) $dish->price, 2) }} DH</span>
                    @auth
                        <form method="POST" action="{{ route('cart.add', $dish) }}">@csrf <button class="btn-primary">Ajouter</button></form>
                    @else
                        <a class="btn-primary" href="{{ route('login') }}">Ajouter</a>
                    @endauth
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
