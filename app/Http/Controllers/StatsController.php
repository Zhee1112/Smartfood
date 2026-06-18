<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function weekly(Request $request): JsonResponse
    {
        $user = $request->user();
        $profile = $user->profile;

        $weekStart = $request->has('week')
            ? now()->parse($request->week.' monday')
            : now()->startOfWeek();

        $weekEnd = $weekStart->copy()->endOfWeek();

        $dailyData = [];
        $dayNames = ['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN'];

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $dayEntries = $user->foodEntries()
                ->whereDate('consumed_at', $date)
                ->get();

            $dailyData[] = [
                'day' => $dayNames[$i],
                'date' => $date->format('Y-m-d'),
                'calories' => $dayEntries->sum('calories'),
                'protein' => $dayEntries->sum('protein'),
                'carbs' => $dayEntries->sum('carbs'),
                'fat' => $dayEntries->sum('fat'),
            ];
        }

        $weekEntries = $user->foodEntries()
            ->whereBetween('consumed_at', [$weekStart, $weekEnd])
            ->get();

        $totalDays = max(1, count($dailyData));

        $targets = [
            'calories' => $profile?->daily_calorie_target ?? 2000,
            'protein' => $profile?->daily_protein_target ?? 120,
            'carbs' => $profile?->daily_carbs_target ?? 250,
            'fat' => $profile?->daily_fat_target ?? 65,
        ];

        $nutrients = [
            'protein' => [
                'consumed' => (int) $weekEntries->avg('protein'),
                'target' => $targets['protein'],
                'percentage' => $targets['protein'] > 0
                    ? round(($weekEntries->avg('protein') / $targets['protein']) * 100, 1)
                    : 0,
            ],
            'carbs' => [
                'consumed' => (int) $weekEntries->avg('carbs'),
                'target' => $targets['carbs'],
                'percentage' => $targets['carbs'] > 0
                    ? round(($weekEntries->avg('carbs') / $targets['carbs']) * 100, 1)
                    : 0,
            ],
            'fat' => [
                'consumed' => (int) $weekEntries->avg('fat'),
                'target' => $targets['fat'],
                'percentage' => $targets['fat'] > 0
                    ? round(($weekEntries->avg('fat') / $targets['fat']) * 100, 1)
                    : 0,
            ],
        ];

        $latestWeight = $user->weightEntries()->latest('recorded_at')->first();
        $monthStartWeight = $user->weightEntries()
            ->where('recorded_at', '>=', now()->startOfMonth())
            ->latest('recorded_at')
            ->first();

        $weightHistory = $user->weightEntries()
            ->where('recorded_at', '>=', $weekStart)
            ->orderBy('recorded_at')
            ->get()
            ->map(fn ($entry) => [
                'date' => $entry->recorded_at->format('Y-m-d'),
                'weight' => $entry->weight_kg,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'period' => [
                    'start' => $weekStart->format('Y-m-d'),
                    'end' => $weekEnd->format('Y-m-d'),
                    'label' => $weekStart->format('M Y'),
                ],
                'calories' => [
                    'average' => (int) $weekEntries->avg('calories'),
                    'daily' => $dailyData,
                ],
                'nutrients' => $nutrients,
                'weight' => [
                    'current' => $latestWeight?->weight_kg,
                    'target' => $profile?->weight_kg ? max(0, $profile->weight_kg - 5) : null,
                    'trend' => $latestWeight && $monthStartWeight
                        ? round($latestWeight->weight_kg - $monthStartWeight->weight_kg, 1)
                        : null,
                    'trend_label' => 'bulan ini',
                    'history' => $weightHistory,
                ],
            ],
        ]);
    }
}
