<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Enums\PaymentStatus;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentService
{
    public function createPayment(User $user, array $data): Payment
    {
        if (! isset($data['plan_id']) || ! isset($data['method'])) {
            throw new \InvalidArgumentException('Payment plan and method are required.');
        }

        // Check active subscription
        if (
            $user->membership_end_date &&
            Carbon::parse($user->membership_end_date)->isFuture()
        ) {
            throw new \Exception("Active subscription exists");
        }

        // Check plan
        $plan = SubscriptionPlan::where('id', $data['plan_id'])
            ->where('is_active', 1)
            ->first();

        if (!$plan) {
            throw new \Exception("Plan not active");
        }

        // Check pending payment
        $existingPending = Payment::where('user_id', $user->getKey())
            ->where('status', PaymentStatus::PENDING)
            ->first();

        if ($existingPending) {
            throw new \Exception("Pending payment exists");
        }

        // Create payment
        return Payment::create([
            'user_id' => $user->getKey(),
            'plan_id' => $plan->getKey(),
            'amount' => $plan->price,
            'status' => PaymentStatus::PENDING,
            'method' => $data['method'],
            'transaction_id' => 'TXN-' . strtoupper(Str::random(14)),
            'description' => "{$plan->name} subscription payment",
            'date' => now(),
            'membership_start_date' => null,
            'membership_end_date' => null,
            'status_reason' => 'Payment initiated'
        ]);
    }
}