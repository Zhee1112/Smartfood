<?php

namespace App\Http\Controllers;

use App\Http\Requests\FoodManualRequest;
use App\Http\Requests\FoodScanRequest;
use App\Http\Resources\FoodEntryResource;
use App\Models\FoodEntry;
use App\Services\GeminiNutritionService;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FoodScanController extends Controller
{
    public function store(FoodScanRequest $request): JsonResponse
    {
        $user = $request->user();
        $image = $request->file('image');

        $imageService = app(ImageService::class);
        $geminiService = app(GeminiNutritionService::class);

        $imagePath = $imageService->storeFoodImage($image, $user->id);

        $result = $geminiService->analyzeFoodImage($image);

        $consumedAt = $request->consumed_at
            ? now()->parse($request->consumed_at)
            : now();

        $entry = $user->foodEntries()->create([
            'image_path' => $imagePath,
            'meal_time' => $request->meal_time,
            'name' => $this->generateEntryName($result['food_items']),
            'calories' => $result['total_calories'],
            'protein' => $result['total_protein'],
            'carbs' => $result['total_carbs'],
            'fat' => $result['total_fat'],
            'raw_gemini_response' => $result,
            'consumed_at' => $consumedAt,
        ]);

        foreach ($result['food_items'] as $item) {
            $entry->items()->create([
                'name' => $item['name'],
                'estimated_weight_g' => $item['estimated_weight_g'],
                'calories' => $item['calories'],
                'protein' => $item['protein'],
                'carbs' => $item['carbs'],
                'fat' => $item['fat'],
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new FoodEntryResource($entry->load('items')),
        ], 201);
    }

    public function storeManual(FoodManualRequest $request): JsonResponse
    {
        $user = $request->user();

        $consumedAt = $request->consumed_at
            ? now()->parse($request->consumed_at)
            : now();

        $entry = $user->foodEntries()->create([
            'meal_time' => $request->meal_time,
            'name' => $request->name,
            'calories' => $request->calories,
            'protein' => $request->protein,
            'carbs' => $request->carbs,
            'fat' => $request->fat,
            'consumed_at' => $consumedAt,
        ]);

        if ($request->has('estimated_weight_g')) {
            $entry->items()->create([
                'name' => $request->name,
                'estimated_weight_g' => $request->estimated_weight_g,
                'calories' => $request->calories,
                'protein' => $request->protein,
                'carbs' => $request->carbs,
                'fat' => $request->fat,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new FoodEntryResource($entry->load('items')),
        ], 201);
    }

    public function destroy(Request $request, FoodEntry $foodEntry): JsonResponse
    {
        if ($foodEntry->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        if ($foodEntry->image_path) {
            app(ImageService::class)->deleteImage($foodEntry->image_path);
        }

        $foodEntry->delete();

        return response()->json([
            'success' => true,
            'message' => 'Entry deleted successfully.',
        ]);
    }

    private function generateEntryName(array $foodItems): string
    {
        if (empty($foodItems)) {
            return 'Makanan';
        }

        return collect($foodItems)
            ->take(3)
            ->pluck('name')
            ->implode(', ');
    }
}
