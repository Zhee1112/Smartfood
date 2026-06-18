<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodEntryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = $user->foodEntries()->with('items')->orderBy('consumed_at', 'desc');

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->has('date')) {
            $query->whereDate('consumed_at', $request->date);
        }

        if ($request->has('week')) {
            $weekStart = now()->parse($request->week.' monday');
            $weekEnd = $weekStart->copy()->endOfWeek();
            $query->whereBetween('consumed_at', [$weekStart, $weekEnd]);
        }

        $entries = $query->get();

        $grouped = $entries->groupBy(function ($entry) {
            return $entry->consumed_at->format('Y-m-d');
        })->map(function ($dayEntries, $date) {
            $dateObj = now()->parse($date);
            $today = now()->toDateString();
            $yesterday = now()->subDay()->toDateString();

            $label = match ($date) {
                $today => 'Hari Ini',
                $yesterday => 'Kemarin',
                default => $dateObj->isoFormat('dddd, D MMM'),
            };

            return [
                'date' => $date,
                'label' => $label,
                'entries' => FoodEntryResource::collection($dayEntries),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => [
                'grouped' => $grouped,
            ],
        ]);
    }
}
