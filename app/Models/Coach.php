<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coach extends Model
{
    protected $fillable = [
        'user_id', 
        'name',
        'email',
        'phone',
        'image',
        'specialities',
        'philosophy_quote',
        'is_personal_trainer',
        'is_active',
        'sessions_remaining',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_personal_trainer' => 'boolean',
        'specialities' => 'array',
    ];

    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    
    public function clients()
{
    return $this->hasMany(User::class, 'coach_id');
}
    public function users()
{
    return $this->hasMany(User::class, 'coach_id');
}
public function coachProfile()
{
    return $this->hasOne(Coach::class, 'user_id');
}
}