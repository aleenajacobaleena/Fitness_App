<?php

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $role_id
 * @property bool $is_active
 * @property string|null $membership_tier
 * @property \Illuminate\Support\Carbon|null $membership_start_date
 * @property \Illuminate\Support\Carbon|null $membership_end_date
 * @property int|null $plan_id
 * @property int|null $goal_id
 * @property int|null $coach_id
 */
namespace App\Models;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, CanResetPassword;
    use HasApiTokens;

    const ROLE_ADMIN = 1;
    const ROLE_CLIENT = 2;
    const ROLE_TRAINER = 3;
    // Backwards-compatible aliases used in some views/seeders
    const ROLE_SUPER_ADMIN = self::ROLE_ADMIN;
    const ROLE_CUSTOMER = self::ROLE_CLIENT;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'membership_tier',
        'join_date',
        'is_active',
        'plan_id',
        'goal_id',
        'coach_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'join_date' => 'datetime',
        'membership_start_date' => 'datetime',
        'membership_end_date' => 'datetime',
        'is_active' => 'boolean',
    ];


    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class, 'goal_id');
    }

   

    public function workouts(): HasMany
    {
        return $this->hasMany(WorkoutMaster::class, 'user_id');
    }

    

    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id');
    }
    public function unreadNotifications()
{
    return $this->notifications()->where('is_read', false);
}

    


    public function isSuperAdmin(): bool
    {
        return $this->role_id === self::ROLE_ADMIN;
    }

    public function isTrainer(): bool
    {
        return $this->role_id === self::ROLE_TRAINER;
    }

    public function isCustomer(): bool
    {
        return $this->role_id === self::ROLE_CLIENT;
    }

    public function isClient(): bool
    {
        return $this->isCustomer();
    }


    public function isMembershipActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->membership_end_date === null) {
            return false;
        }

        return $this->membership_end_date->isFuture();
    }

    public function getMembershipStatus(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if ($this->membership_end_date === null) {
            return 'no_plan';
        }

        return $this->membership_end_date->isFuture() ? 'active' : 'expired';
    }
    public function assignedPlans()
{
    return $this->hasMany(UserAssignedPlan::class);
}

public function coachedPlans()
{
    return $this->hasMany(UserAssignedPlan::class, 'coach_id');
}
public function detail()
{
    return $this->hasOne(UserDetail::class, 'user_id');
}

public function payments()
{
    return $this->hasMany(Payment::class, 'user_id');
}

public function coach()
{
    return $this->belongsTo(User::class, 'coach_id');
}
}