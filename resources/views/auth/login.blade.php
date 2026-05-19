@extends('layouts.app')

@section('content')
<section class="mx-auto grid max-w-5xl gap-8 px-4 py-14 md:grid-cols-[1fr_420px]">
    <div class="content-center">
        <h1 class="text-4xl font-black">Connexion</h1>
        <p class="mt-3 text-zinc-600">Accédez à votre espace admin, restaurant, livreur ou client.</p>
        <p class="mt-6 rounded border border-zinc-200 bg-white p-4 text-sm text-zinc-600">Demo: admin@restaurant.test, client@restaurant.test ou livreur@restaurant.test / password</p>
    </div>
    <form method="POST" action="{{ route('login.store') }}" class="card p-6">
        @csrf
        <label class="form-label">Email</label>
        <input class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label class="form-label mt-4">Mot de passe</label>
        <input class="form-input" type="password" name="password" required>
        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        <div class="mt-4 flex items-center justify-between text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Se souvenir</label>
            <a class="font-bold text-emerald-700" href="{{ route('password.request') }}">Mot de passe oublié</a>
        </div>
        <button class="btn-primary mt-6 w-full">Connexion</button>
    </form>
</section>
@endsection
