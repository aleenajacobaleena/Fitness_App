<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutMaster extends Model
{
    protected $table = 'workout_masters';

    protected $fillable = [
        'name',
        'category_id',
        'default_reps',
        'default_sets',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_reps' => 'integer',
        'default_sets' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
}