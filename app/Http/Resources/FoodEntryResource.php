<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'meal_time' => $this->meal_time->value,
            'meal_time_label' => $this->meal_time->label(),
            'time' => $this->consumed_at->format('H:i'),
            'image_url' => $this->image_path ? url('storage/'.$this->image_path) : null,
            'calories' => $this->calories,
            'protein' => $this->protein,
            'carbs' => $this->carbs,
            'fat' => $this->fat,
            'consumed_at' => $this->consumed_at->toDateTimeString(),
            'food_items' => FoodItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
