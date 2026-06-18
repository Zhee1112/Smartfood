<?php

use App\Models\User;
use App\Models\WeightEntry;

it('returns weight entries', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    WeightEntry::factory()->count(3)->create([
        'user_id' => $user->id,
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/weight');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'current',
                'entries',
            ],
        ]);
});

it('creates a weight entry', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/weight', [
            'weight_kg' => 75.5,
            'recorded_at' => '2026-06-18',
        ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'weight_kg',
                'recorded_at',
            ],
        ]);

    $this->assertDatabaseHas('weight_entries', [
        'user_id' => $user->id,
        'weight_kg' => 75.5,
    ]);
});

it('validates weight entry fields', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/weight', [
            'weight_kg' => 10,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['weight_kg']);
});

it('updates user profile weight when creating weight entry', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now(), 'weight_kg' => 80]);

    $token = $user->createToken('test-device')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/weight', [
            'weight_kg' => 75.5,
        ]);

    $this->assertDatabaseHas('user_profiles', [
        'user_id' => $user->id,
        'weight_kg' => 75.5,
    ]);
});

it('requires authentication for weight operations', function () {
    $response = $this->getJson('/api/weight');
    $response->assertUnauthorized();
});
