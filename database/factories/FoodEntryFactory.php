<?php

namespace Database\Factories;

use App\Enums\MealTime;
use App\Models\FoodEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FoodEntryFactory extends Factory
{
    protected $model = FoodEntry::class;

    public function definition(): array
    {
        $mealTimes = MealTime::cases();

        return [
            'user_id' => User::factory(),
            'meal_time' => fake()->randomElement($mealTimes),
            'name' => fake()->randomElement(['Nasi Goreng', 'Ayam Bakar', 'Sate Ayam', 'Mie Ayam', 'Gado-gado']),
            'calories' => fake()->numberBetween(100, 800),
            'protein' => fake()->numberBetween(5, 50),
            'carbs' => fake()->numberBetween(10, 100),
            'fat' => fake()->numberBetween(2, 40),
            'consumed_at' => fake()->dateTimeThisMonth(),
        ];
    }
}
