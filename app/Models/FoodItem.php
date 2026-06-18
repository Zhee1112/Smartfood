<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodItem extends Model
{
    protected $fillable = [
        'food_entry_id',
        'name',
        'estimated_weight_g',
        'calories',
        'protein',
        'carbs',
        'fat',
    ];

    protected function casts(): array
    {
        return [
            'estimated_weight_g' => 'integer',
            'calories' => 'integer',
            'protein' => 'integer',
            'carbs' => 'integer',
            'fat' => 'integer',
        ];
    }

    public function foodEntry(): BelongsTo
    {
        return $this->belongsTo(FoodEntry::class);
    }
}
