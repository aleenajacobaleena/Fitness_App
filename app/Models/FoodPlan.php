<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodPlan extends Model
{
    protected $fillable = [
        'name',
        'food_type',
        'meal_time',
        'food_items',
        'calories',
        'protein',
        'carbs',
        'fat',
        'description',
        'is_active',
    ];

    protected $casts = [
        'food_items' => 'array',
        'calories' => 'integer',
        'protein' => 'decimal:2',
        'carbs' => 'decimal:2',
        'fat' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public const FOOD_TYPES = [
        'Breakfast',
        'Lunch',
        'Dinner',
        'Snack',
    ];
}
