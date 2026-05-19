<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Payment::with('order')->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'provider' => ['required', 'in:cash,stripe'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        $data['status'] = $data['provider'] === 'stripe' ? 'payé' : 'en attente';
        $data['transaction_id'] = $data['provider'] === 'stripe' ? 'stripe_demo_'.Str::uuid() : null;

        return response()->json(Payment::create($data), 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        return response()->json($payment->load('order'));
    }

    public function update(Request $request, Payment $payment): JsonResponse
    {
        $payment->update($request->validate([
            'status' => ['sometimes', 'in:en attente,payé,échoué,remboursé'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'payload' => ['nullable', 'array'],
        ]));

        return response()->json($payment);
    }

    public function destroy(Payment $payment): JsonResponse
    {
        $payment->delete();

        return response()->json(status: 204);
    }
}
