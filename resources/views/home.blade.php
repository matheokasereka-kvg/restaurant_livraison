@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1800&q=80')] bg-cover bg-center opacity-35"></div>
    <div class="relative mx-auto grid min-h-[560px] max-w-7xl content-center gap-8 px-4 py-20">
        <div class="max-w-3xl" data-reveal>
            <p class="mb-4 text-sm font-bold uppercase tracking-widest text-emerald-300">Livraison intelligente</p>
            <h1 class="text-4xl font-black leading-tight md:text-6xl">Système de gestion des livraisons de restaurants</h1>
            <p class="mt-5 max-w-2xl text-lg text-zinc-200">Commandes, restaurants, livreurs, paiements et suivi en temps réel dans une plateforme Laravel moderne.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#restaurants" class="btn-primary">Voir les restaurants</a>
                <a href="{{ route('dashboard') }}" class="btn-light">Dashboard</a>
            </div>
        </div>
    </div>
</section>

<section id="restaurants" class="mx-auto max-w-7xl px-4 py-12">
    <div class="mb-8 flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div>
            <h2 class="text-3xl font-black">Restaurants disponibles</h2>
            <p class="text-zinc-600">Cartes responsive, menus et panier moderne.</p>
        </div>
        <span class="rounded bg-zinc-900 px-3 py-1 text-sm font-bold text-white">{{ $restaurants->count() }} restaurants</span>
    </div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($restaurants as $restaurant)
            <article class="card group overflow-hidden" data-reveal>
                <div class="h-44 bg-cover bg-center transition duration-300 group-hover:scale-105" style="background-image:url('{{ $restaurant->cover_image ?: 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=900&q=80' }}')"></div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-black">{{ $restaurant->name }}</h3>
                            <p class="mt-1 text-sm text-zinc-600">{{ $restaurant->city }} - {{ $restaurant->phone }}</p>
                        </div>
                        <span class="rounded bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-700">Ouvert</span>
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm text-zinc-600">{{ $restaurant->description }}</p>
                    <a class="mt-5 inline-flex font-bold text-emerald-700" href="{{ route('restaurants.show', $restaurant) }}">Voir le menu</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
