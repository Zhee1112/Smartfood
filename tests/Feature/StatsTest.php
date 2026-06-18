<?php

use App\Models\FoodEntry;
use App\Models\User;

it('returns weekly stats', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'daily_calorie_target' => 2000,
        'daily_protein_target' => 120,
        'daily_carbs_target' => 250,
        'daily_fat_target' => 65,
        'member_since' => now(),
    ]);

    FoodEntry::factory()->count(5)->create([
        'user_id' => $user->id,
        'consumed_at' => now(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/stats/weekly');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'period' => ['start', 'end', 'label'],
                'calories' => [
                    'average',
                    'daily' => [
                        '*' => ['day', 'date', 'calories', 'protein', 'carbs', 'fat'],
                    ],
                ],
                'nutrients' => [
                    'protein' => ['consumed', 'target', 'percentage'],
                    'carbs' => ['consumed', 'target', 'percentage'],
                    'fat' => ['consumed', 'target', 'percentage'],
                ],
                'weight',
            ],
        ]);
});

it('calculates daily calories correctly', function () {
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

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/stats/weekly');

    $response->assertOk();

    $todayData = collect($response->json('data.calories.daily'))
        ->firstWhere('date', now()->toDateString());

    expect($todayData['calories'])->toBe(500);
});

it('requires authentication for stats', function () {
    $response = $this->getJson('/api/stats/weekly');
    $response->assertUnauthorized();
});
