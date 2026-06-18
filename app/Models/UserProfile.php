<?php

namespace App\Models;

use App\Enums\FitnessGoal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'avatar_path',
        'weight_kg',
        'height_cm',
        'fitness_goal',
        'daily_calorie_target',
        'daily_protein_target',
        'daily_carbs_target',
        'daily_fat_target',
        'diet_method',
        'diet_schedule',
        'diet_active',
        'connected_apps',
        'is_premium',
        'meal_reminder_active',
        'reminder_time',
        'member_since',
    ];

    protected function casts(): array
    {
        return [
            'fitness_goal' => FitnessGoal::class,
            'weight_kg' => 'float',
            'height_cm' => 'float',
            'daily_calorie_target' => 'integer',
            'daily_protein_target' => 'integer',
            'daily_carbs_target' => 'integer',
            'daily_fat_target' => 'integer',
            'diet_active' => 'boolean',
            'connected_apps' => 'array',
            'is_premium' => 'boolean',
            'meal_reminder_active' => 'boolean',
            'reminder_time' => 'datetime',
            'member_since' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
