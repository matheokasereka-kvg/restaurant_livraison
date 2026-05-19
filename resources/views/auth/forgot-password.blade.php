@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-xl px-4 py-14">
    <h1 class="text-3xl font-black">Récupération du mot de passe</h1>
    <form method="POST" action="{{ route('password.email') }}" class="card mt-8 p-6">
        @csrf
        <label class="form-label">Email</label>
        <input class="form-input" type="email" name="email" required>
        <button class="btn-primary mt-5 w-full">Envoyer le lien</button>
    </form>
</section>
@endsection
