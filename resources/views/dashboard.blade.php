@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-10">
    <div class="mb-8">
        <p class="font-bold uppercase tracking-widest text-emerald-700">{{ auth()->user()->role }}</p>
        <h1 class="text-4xl font-black">Dashboard</h1>
    </div>
    <div class="grid gap-4 md:grid-cols-5">
        @foreach ($stats as $label => $value)
            <div class="card p-5">
                <p class="text-sm uppercase text-zinc-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-black">{{ is_numeric($value) ? number_format((float) $value, 0, ',', ' ') : $value }}</p>
            </div>
        @endforeach
    </div>
    <div class="mt-8 overflow-hidden rounded border border-zinc-200 bg-white">
        <div class="border-b border-zinc-200 p-4"><h2 class="text-xl font-black">Commandes récentes</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-zinc-100 text-zinc-600"><tr><th class="p-4">#</th><th>Client</th><th>Restaurant</th><th>Statut</th><th>Livreur</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-t border-zinc-100">
                            <td class="p-4 font-bold">#{{ $order->id }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->restaurant->name }}</td>
                            <td><span class="rounded bg-amber-100 px-2 py-1 font-bold text-amber-800">{{ $order->status }}</span></td>
                            <td>{{ $order->delivery?->driver?->name ?? 'Non assigné' }}</td>
                            <td class="font-bold">{{ number_format((float) $order->total, 2) }} DH</td>
                        </tr>
                    @empty
                        <tr><td class="p-4 text-zinc-500" colspan="6">Aucune commande.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
