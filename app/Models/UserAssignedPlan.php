<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAssignedPlan extends Model
{
    protected $table = 'user_assigned_plans';

    protected $fillable = [
        'user_id',
        'coach_id',
        'food_plan_id',
        'workout_plan_id',
         'day_number',
        'assigned_date',
        'completed',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'assigned_date' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function foodPlan(): BelongsTo
    {
        return $this->belongsTo(FoodPlan::class, 'food_plan_id');
    }

    public function workoutPlan(): BelongsTo
    {
        return $this->belongsTo(WorkoutMaster::class, 'workout_plan_id');
    }
}