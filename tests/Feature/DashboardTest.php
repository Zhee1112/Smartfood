<?php

use App\Models\FoodEntry;
use App\Models\User;

it('returns dashboard data for authenticated user', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'daily_calorie_target' => 2000,
        'daily_protein_target' => 120,
        'daily_carbs_target' => 250,
        'daily_fat_target' => 65,
        'member_since' => now(),
    ]);

    FoodEntry::factory()->count(3)->create([
        'user_id' => $user->id,
        'consumed_at' => now(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/dashboard');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'user' => ['name', 'avatar_url', 'fitness_goal'],
                'targets' => ['calories', 'protein', 'carbs', 'fat'],
                'today' => [
                    'date',
                    'consumed' => ['calories', 'protein', 'carbs', 'fat'],
                    'remaining' => ['calories', 'protein', 'carbs', 'fat'],
                    'percentages' => ['calories', 'protein', 'carbs', 'fat'],
                    'meal_count',
                ],
                'meals',
            ],
        ]);
});

it('calculates consumed nutrients correctly', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'daily_calorie_target' => 2000,
        'daily_protein_target' => 120,
        'daily_carbs_target' => 250,
        'daily_fat_target' => 65,
        'member_since' => now(),
    ]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'calories' => 500,
        'protein' => 30,
        'carbs' => 60,
        'fat' => 20,
        'consumed_at' => now(),
    ]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'calories' => 300,
        'protein' => 20,
        'carbs' => 40,
        'fat' => 10,
        'consumed_at' => now(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/dashboard');

    $response->assertOk();

    $data = $response->json('data');
    expect($data['today']['consumed']['calories'])->toBe(800);
    expect($data['today']['consumed']['protein'])->toBe(50);
    expect($data['today']['remaining']['calories'])->toBe(1200);
});

it('requires authentication for dashboard', function () {
    $response = $this->getJson('/api/dashboard');

    $response->assertUnauthorized();
});
