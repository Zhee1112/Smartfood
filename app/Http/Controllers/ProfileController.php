<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load('profile');

        return response()->json([
            'success' => true,
            'data' => new UserProfileResource($user),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'weight_kg' => ['sometimes', 'nullable', 'numeric', 'min:20', 'max:300'],
            'height_cm' => ['sometimes', 'nullable', 'numeric', 'min:100', 'max:250'],
            'fitness_goal' => ['sometimes', 'nullable', 'string', 'in:cutting,bulking,maintenance'],
            'daily_calorie_target' => ['sometimes', 'nullable', 'integer', 'min:500', 'max:10000'],
            'daily_protein_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:500'],
            'daily_carbs_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:1000'],
            'daily_fat_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:500'],
            'diet_method' => ['sometimes', 'nullable', 'string', 'max:255'],
            'diet_schedule' => ['sometimes', 'nullable', 'string', 'max:255'],
            'diet_active' => ['sometimes', 'boolean'],
            'meal_reminder_active' => ['sometimes', 'boolean'],
            'reminder_time' => ['sometimes', 'nullable', 'date_format:H:i'],
        ]);

        if (isset($validated['name'])) {
            $user->update(['name' => $validated['name']]);
            unset($validated['name']);
        }

        if (isset($validated['avatar']) && $validated['avatar']) {
            if ($user->profile?->avatar_path) {
                Storage::disk('public')->delete($user->profile->avatar_path);
            }
            $validated['avatar_path'] = $validated['avatar']->store('avatars/'.$user->id, 'public');
            unset($validated['avatar']);
        }

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'data' => new UserProfileResource($user->fresh()->load('profile')),
        ]);
    }
}
