<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Système de gestion des livraisons de restaurants' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
    <nav class="sticky top-0 z-40 border-b border-zinc-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-black">
                <span class="grid h-10 w-10 place-items-center rounded bg-emerald-600 text-white">RL</span>
                <span class="hidden sm:inline">Restaurant Livraison</span>
            </a>
            <button class="rounded p-2 md:hidden" data-menu-button aria-label="Menu">
                <span class="block h-0.5 w-6 bg-zinc-900"></span>
                <span class="mt-1.5 block h-0.5 w-6 bg-zinc-900"></span>
            </button>
            <div class="hidden items-center gap-2 md:flex" data-menu>
                <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('cart.index') }}">Panier</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn-secondary">Déconnexion</button></form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    <a class="btn-primary" href="{{ route('register') }}">Inscription</a>
                @endauth
            </div>
        </div>
        <div class="hidden border-t border-zinc-200 bg-white px-4 py-3 md:hidden" data-mobile-menu>
            <div class="flex flex-col gap-2">
                <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('cart.index') }}">Panier</a>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="mx-auto mt-4 max-w-7xl px-4"><div class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div></div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-zinc-200 bg-white py-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 text-sm text-zinc-600 md:flex-row md:items-center md:justify-between">
            <p>Laravel 12, Sanctum, Tailwind CSS, MySQL, Stripe, Twilio et Google Maps.</p>
            <p>Projet prêt pour XAMPP ou Laragon.</p>
        </div>
    </footer>
</body>
</html>
