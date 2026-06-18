<?php

use App\Models\FoodEntry;
use App\Models\User;

it('creates food entry manually', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/food/manual', [
            'name' => 'Nasi Goreng',
            'meal_time' => 'lunch',
            'calories' => 450,
            'protein' => 12,
            'carbs' => 60,
            'fat' => 18,
            'estimated_weight_g' => 300,
            'consumed_at' => '2026-06-18 12:00:00',
        ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'name',
                'meal_time',
                'calories',
                'protein',
                'carbs',
                'fat',
            ],
        ]);

    $this->assertDatabaseHas('food_entries', [
        'user_id' => $user->id,
        'name' => 'Nasi Goreng',
        'meal_time' => 'lunch',
    ]);
});

it('validates manual food entry fields', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/food/manual', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'meal_time', 'calories', 'protein', 'carbs', 'fat']);
});

it('deletes a food entry', function () {
    $user = User::factory()->create();
    $user->profile()->create(['member_since' => now()]);

    $entry = FoodEntry::factory()->create([
        'user_id' => $user->id,
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->deleteJson("/api/food/{$entry->id}");

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Entry deleted successfully.',
        ]);

    $this->assertDatabaseMissing('food_entries', ['id' => $entry->id]);
});

it('prevents deleting other users food entry', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $entry = FoodEntry::factory()->create([
        'user_id' => $otherUser->id,
    ]);

    $token = $user->createToken('test-device')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->deleteJson("/api/food/{$entry->id}");

    $response->assertForbidden();
});

it('requires authentication for food operations', function () {
    $response = $this->postJson('/api/food/manual', []);
    $response->assertUnauthorized();
});
