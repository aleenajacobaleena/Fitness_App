<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class StripePaymentController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|size:3',
        ]);

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount' => $request->amount,
            'status' => 'pending',
            'method' => 'stripe',
            'transaction_id' => 'stripe-' . uniqid(),
            'description' => 'Stripe checkout',
            'date' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Stripe session created',
            'data' => [
                'payment_id' => $payment->id,
                'checkout_url' => config('app.url') . '/api/stripe/webhook',
            ],
        ], 201);
    }
}
