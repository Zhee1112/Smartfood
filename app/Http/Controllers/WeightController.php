<?php

namespace App\Http\Controllers;

use App\Http\Resources\WeightEntryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeightController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = $user->weightEntries()->orderBy('recorded_at', 'desc');

        if ($request->has('period')) {
            $period = $request->period;

            $query->where('recorded_at', '>=', match ($period) {
                'week' => now()->subWeek(),
                'month' => now()->subMonth(),
                '3months' => now()->subMonths(3),
                '6months' => now()->subMonths(6),
                'year' => now()->subYear(),
                default => now()->subMonth(),
            });
        }

        $entries = $query->get();

        $latest = $user->weightEntries()->latest('recorded_at')->first();

        return response()->json([
            'success' => true,
            'data' => [
                'current' => $latest?->weight_kg,
                'entries' => WeightEntryResource::collection($entries),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:300'],
            'recorded_at' => ['sometimes', 'nullable', 'date'],
        ]);

        $user = $request->user();

        $entry = $user->weightEntries()->create([
            'weight_kg' => $validated['weight_kg'],
            'recorded_at' => $validated['recorded_at'] ?? now()->toDateString(),
        ]);

        $user->profile()->update(['weight_kg' => $validated['weight_kg']]);

        return response()->json([
            'success' => true,
            'data' => new WeightEntryResource($entry),
        ], 201);
    }
}
