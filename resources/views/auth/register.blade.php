@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-14">
    <h1 class="text-4xl font-black">Créer un compte</h1>
    <form method="POST" action="{{ route('register.store') }}" class="card mt-8 grid gap-4 p-6 md:grid-cols-2">
        @csrf
        <div><label class="form-label">Nom</label><input class="form-input" name="name" value="{{ old('name') }}" required></div>
        <div><label class="form-label">Email</label><input class="form-input" type="email" name="email" value="{{ old('email') }}" required></div>
        <div><label class="form-label">Téléphone</label><input class="form-input" name="phone" value="{{ old('phone') }}"></div>
        <div><label class="form-label">Rôle</label><select class="form-input" name="role"><option value="client">Client</option><option value="restaurant">Restaurant</option><option value="livreur">Livreur</option></select></div>
        <div><label class="form-label">Mot de passe</label><input class="form-input" type="password" name="password" required></div>
        <div><label class="form-label">Confirmation</label><input class="form-input" type="password" name="password_confirmation" required></div>
        @if ($errors->any()) <div class="md:col-span-2 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div> @endif
        <button class="btn-primary md:col-span-2">Créer le compte</button>
    </form>
</section>
@endsection
