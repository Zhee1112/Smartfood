<?php

namespace App\Http\Controllers;

use App\Http\Resources\AchievementResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $achievements = $user->achievements()->orderBy('earned_at', 'desc')->get();

        $streak = $this->calculateStreak($user);

        return response()->json([
            'success' => true,
            'data' => [
                'streak' => $streak,
                'achievements' => AchievementResource::collection($achievements),
            ],
        ]);
    }

    private function calculateStreak($user): int
    {
        $streak = 0;
        $currentDate = now();

        while (true) {
            $hasEntries = $user->foodEntries()
                ->whereDate('consumed_at', $currentDate)
                ->exists();

            if (! $hasEntries) {
                break;
            }

            $streak++;
            $currentDate = $currentDate->subDay();
        }

        return $streak;
    }
}
