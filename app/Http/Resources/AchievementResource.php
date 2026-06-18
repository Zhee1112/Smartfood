<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'badge_type' => $this->badge_type,
            'earned_at' => $this->earned_at->format('Y-m-d'),
        ];
    }
}
