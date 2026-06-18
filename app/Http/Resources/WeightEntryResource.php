<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeightEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'weight_kg' => $this->weight_kg,
            'recorded_at' => $this->recorded_at->format('Y-m-d'),
        ];
    }
}
