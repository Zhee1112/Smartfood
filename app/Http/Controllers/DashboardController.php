<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodEntryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $profile = $user->profile;
        $today = now()->toDateString();

        $todayEntries = $user->foodEntries()
            ->whereDate('consumed_at', $today)
            ->with('items')
            ->orderBy('consumed_at', 'desc')
            ->get();

        $consumed = [
            'calories' => $todayEntries->sum('calories'),
            'protein' => $todayEntries->sum('protein'),
            'carbs' => $todayEntries->sum('carbs'),
            'fat' => $todayEntries->sum('fat'),
        ];

        $targets = [
            'calories' => $profile?->daily_calorie_target ?? 2000,
            'protein' => $profile?->daily_protein_target ?? 120,
            'carbs' => $profile?->daily_carbs_target ?? 250,
            'fat' => $profile?->daily_fat_target ?? 65,
        ];

        $remaining = [
            'calories' => max(0, $targets['calories'] - $consumed['calories']),
            'protein' => max(0, $targets['protein'] - $consumed['protein']),
            'carbs' => max(0, $targets['carbs'] - $consumed['carbs']),
            'fat' => max(0, $targets['fat'] - $consumed['fat']),
        ];

        $percentages = [
            'calories' => $targets['calories'] > 0 ? round(($consumed['calories'] / $targets['calories']) * 100, 1) : 0,
            'protein' => $targets['protein'] > 0 ? round(($consumed['protein'] / $targets['protein']) * 100, 1) : 0,
            'carbs' => $targets['carbs'] > 0 ? round(($consumed['carbs'] / $targets['carbs']) * 100, 1) : 0,
            'fat' => $targets['fat'] > 0 ? round(($consumed['fat'] / $targets['fat']) * 100, 1) : 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'avatar_url' => $profile?->avatar_path ? url('storage/'.$profile->avatar_path) : null,
                    'fitness_goal' => $profile?->fitness_goal?->value,
                ],
                'targets' => $targets,
                'today' => [
                    'date' => $today,
                    'consumed' => $consumed,
                    'remaining' => $remaining,
                    'percentages' => $percentages,
                    'meal_count' => $todayEntries->count(),
                ],
                'meals' => FoodEntryResource::collection($todayEntries),
            ],
        ]);
    }
}
