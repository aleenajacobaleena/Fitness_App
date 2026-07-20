<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        if (! $signature) {
            return response()->json(['status' => false, 'message' => 'Missing signature'], 400);
        }

        $event = json_decode($payload, true);

        if (! $event) {
            return response()->json(['status' => false, 'message' => 'Invalid payload'], 400);
        }

        return response()->json(['status' => true, 'message' => 'Webhook received', 'event' => $event['type'] ?? 'unknown']);
    }
}
