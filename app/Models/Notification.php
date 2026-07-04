<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type_id',
        'category',
        'extra_data',
        'created_by',
        'type',
        'sub_type',
        'meta',
        'description',
        'is_active',
    ];

    protected $casts = [
        'meta' => 'array',
        'extra_data' => 'array',
        'is_active' => 'boolean',
    ];

    public function notificationType(): BelongsTo
    {
        return $this->belongsTo(NotificationType::class, 'type_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'notification_id');
    }
}
