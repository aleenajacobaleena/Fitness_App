<?php

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $plan_id
 * @property string $status
 * @property string|null $method
 * @property string|null $transaction_id
 * @property string|null $description
 * @property float $amount
 * @property \Illuminate\Support\Carbon|null $date
 * @property \Illuminate\Support\Carbon|null $membership_start_date
 * @property \Illuminate\Support\Carbon|null $membership_end_date
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\SubscriptionPlan;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'amount',
        'status',
        'method',
        'transaction_id',
        'description',
        'date',
        'membership_start_date',   
        'membership_end_date',
        'status_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'datetime',
        'membership_start_date' => 'datetime',
        'membership_end_date' => 'datetime',
    ];

    public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}

    /**
     * Subscription plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function markSuccessful(): void
    {
        $user = $this->user;
        $plan = $this->plan;

        if (!$user || !$plan) {
            if ($this->status !== 'success') {
                $this->update(['status' => 'success']);
            }

            return;
        }

        $startDate = $this->membership_start_date ?? $this->date ?? now();
        $endDate = $this->membership_end_date ?? $startDate->copy()->addDays($plan->duration_in_days);

        $this->update([
            'status' => 'success',
            'membership_start_date' => $startDate,
            'membership_end_date' => $endDate,
        ]);

        $user->update([
            'plan_id' => $plan->id,
            'membership_tier' => $plan->name,
            'membership_start_date' => $startDate,
            'membership_end_date' => $endDate,
            'is_active' => 1,
        ]);
    }

    public function displayMembershipEndDate()
    {
        if ($this->membership_end_date) {
            return $this->membership_end_date;
        }

        if ($this->status === 'success' && $this->date && $this->plan) {
            return $this->date->copy()->addDays($this->plan->duration_in_days);
        }

        return null;
    }

    public function markFailed(): void
    {
        $this->update([
            'status' => 'failed'
        ]);
    }
}
