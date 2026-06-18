<?php

use App\Models\User;

it('shows user profile', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'weight_kg' => 75.5,
        'height_cm' => 175,
        'fitness_goal' => 'cutting',
        'member_since' => now()->subYear(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/user/profile');

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'name',
                'email',
                'profile' => [
                    'weight_kg',
                    'height_cm',
                    'fitness_goal',
                    'daily_calorie_target',
                ],
            ],
        ]);
});

it('updates user profile', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'member_since' => now(),
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->putJson('/api/user/profile', [
            'name' => 'Updated Name',
            'weight_kg' => 80,
            'height_cm' => 180,
            'fitness_goal' => 'bulking',
        ]);

    $response->assertOk()
        ->assertJson([
            'success' => true,
        ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
    ]);

    $this->assertDatabaseHas('user_profiles', [
        'user_id' => $user->id,
        'weight_kg' => 80,
        'height_cm' => 180,
        'fitness_goal' => 'bulking',
    ]);
});

it('validates profile update fields', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->putJson('/api/user/profile', [
            'weight_kg' => 10,
            'height_cm' => 50,
            'fitness_goal' => 'invalid-goal',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['weight_kg', 'height_cm', 'fitness_goal']);
});

it('requires authentication for profile', function () {
    $response = $this->getJson('/api/user/profile');

    $response->assertUnauthorized();
});
