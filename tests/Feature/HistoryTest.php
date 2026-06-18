<?php

use App\Models\FoodEntry;
use App\Models\User;

it('returns grouped food history', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    FoodEntry::factory()->count(3)->create([
        'user_id' => $user->id,
        'consumed_at' => now(),
    ]);

    FoodEntry::factory()->count(2)->create([
        'user_id' => $user->id,
        'consumed_at' => now()->subDay(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/food/history');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'grouped' => [
                    '*' => [
                        'date',
                        'label',
                        'entries',
                    ],
                ],
            ],
        ]);
});

it('filters history by search term', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'name' => 'Nasi Goreng',
        'consumed_at' => now(),
    ]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'name' => 'Ayam Bakar',
        'consumed_at' => now(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/food/history?search=Nasi');

    $response->assertOk();

    $entries = $response->json('data.grouped.0.entries');
    expect($entries)->toHaveCount(1);
    expect($entries[0]['name'])->toBe('Nasi Goreng');
});

it('filters history by date', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'consumed_at' => now(),
    ]);

    FoodEntry::factory()->create([
        'user_id' => $user->id,
        'consumed_at' => now()->subDay(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/food/history?date='.now()->toDateString());

    $response->assertOk();

    $allEntries = collect($response->json('data.grouped'))->flatMap(fn ($g) => $g['entries']);
    expect($allEntries)->toHaveCount(1);
});

it('requires authentication for history', function () {
    $response = $this->getJson('/api/food/history');
    $response->assertUnauthorized();
});
