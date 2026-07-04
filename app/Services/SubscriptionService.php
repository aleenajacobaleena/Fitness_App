<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Enums\PaymentStatus;
use Carbon\Carbon;

class SubscriptionService
{
    public function activate(Payment $payment): array
    {
        if ($payment->getAttribute('status') === 'success') {
            throw new \Exception("Payment already processed");
        }

        $user = $payment->user;

        if (! $user) {
            throw new \Exception('Payment is not linked to a valid user.');
        }

        if (
            $user->membership_end_date &&
            $user->membership_end_date < now()
        ) {
            $user->update(['is_active' => 0]);
        }

    if (
        $user->is_active &&
        $user->membership_end_date &&
        $user->membership_end_date > now()
    ) {
        throw new \Exception("Active subscription exists");
    }

    $plan = SubscriptionPlan::findOrFail($payment->getAttribute('plan_id'));

    $startDate = now();
    $endDate = (clone $startDate)->addDays($plan->duration_in_days);

    $payment->update([
        'status' => 'success',
        'membership_start_date' => $startDate,
        'membership_end_date' => $endDate,
        'status_reason' => 'Subscription activated'
    ]);

    $user->update([
        'plan_id' => $plan->id,
        'membership_tier' => $plan->name,
        'membership_start_date' => $startDate,
        'membership_end_date' => $endDate,
        'is_active' => 1
    ]);

    return [
        'plan_name' => $plan->name,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'duration_days' => $plan->duration_in_days
    ];
}
    public function fail(Payment $payment): void
    {
        $payment->update([
            'status' => PaymentStatus::FAILED,
            'status_reason' => 'Payment failed - retry allowed'
        ]);
    }

    public function refund(Payment $payment): void
    {
        $payment->update([
            'status' => PaymentStatus::REFUNDED,
            'membership_start_date' => null,
            'membership_end_date' => null,
            'status_reason' => 'Refunded'
        ]);
    }
}