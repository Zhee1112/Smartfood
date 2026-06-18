<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WeightEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

class WeightEntryFactory extends Factory
{
    protected $model = WeightEntry::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'weight_kg' => fake()->randomFloat(1, 45, 120),
            'recorded_at' => fake()->dateTimeThisMonth(),
        ];
    }
}
