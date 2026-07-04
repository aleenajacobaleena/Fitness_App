<?php

/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property bool $is_active
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationType extends Model
{
    public const CATEGORY_ALERTS = 'alerts';
    public const CATEGORY_TRAINING = 'training';
    public const CATEGORY_MOTIVATION = 'motivation';
    public const CATEGORY_WORKOUT_REMINDER = 'workout_reminder';
    public const CATEGORY_COMMUNITY = 'community';

    public const NAME_MEMBERSHIP_EXPIRING = 'Membership Expiring';
    public const NAME_MEMBERSHIP_EXPIRED = 'Membership Expired';
    public const NAME_PAYMENT_OVERDUE = 'Payment Overdue';
    public const NAME_MESSAGE_FROM_COACH = 'Message from Trainer/Coach';
    public const NAME_SESSION_SCHEDULED = 'Session Scheduled';
    public const NAME_STREAK_MILESTONE = 'Streak Milestone';
    public const NAME_DAILY_WORKOUT_REMINDER = 'Daily Workout Reminder';
    public const NAME_COMMUNITY_BROADCAST = 'Community Broadcast';

    protected $fillable = [
        'name',
        'key',
        'category',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'type_id');
    }
}
