<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'avatar_url' => $this->profile?->avatar_path ? url('storage/'.$this->profile->avatar_path) : null,
            'member_since' => $this->profile?->member_since?->format('Y-m-d'),
            'is_premium' => $this->profile?->is_premium ?? false,
            'profile' => [
                'weight_kg' => $this->profile?->weight_kg,
                'height_cm' => $this->profile?->height_cm,
                'fitness_goal' => $this->profile?->fitness_goal?->value,
                'fitness_goal_label' => $this->profile?->fitness_goal?->label(),
                'daily_calorie_target' => $this->profile?->daily_calorie_target ?? 2000,
                'daily_protein_target' => $this->profile?->daily_protein_target ?? 120,
                'daily_carbs_target' => $this->profile?->daily_carbs_target ?? 250,
                'daily_fat_target' => $this->profile?->daily_fat_target ?? 65,
                'diet_method' => $this->profile?->diet_method,
                'diet_schedule' => $this->profile?->diet_schedule,
                'diet_active' => $this->profile?->diet_active ?? false,
                'connected_apps' => $this->profile?->connected_apps ?? [],
                'meal_reminder_active' => $this->profile?->meal_reminder_active ?? false,
                'reminder_time' => $this->profile?->reminder_time?->format('H:i'),
            ],
        ];
    }
}
