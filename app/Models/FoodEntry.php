<?php

namespace App\Models;

use App\Enums\MealTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'meal_time',
        'name',
        'calories',
        'protein',
        'carbs',
        'fat',
        'raw_gemini_response',
        'consumed_at',
    ];

    protected function casts(): array
    {
        return [
            'meal_time' => MealTime::class,
            'calories' => 'integer',
            'protein' => 'integer',
            'carbs' => 'integer',
            'fat' => 'integer',
            'raw_gemini_response' => 'array',
            'consumed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FoodItem::class);
    }
}
