<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BayanulTourApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subdivision' => new SubdivisionResource($this->subdivision), 
            'tourist_spot' => new TouristSpotResource($this->touristSpot),
            'arrival_date' => $this->arrival_date->toDateString(),
            'nights' => $this->nights,
            'room_class' => $this->room_class,
            'people_for_meals' => $this->people_for_meals,
            'transportation' => $this->transportation,
            'status' => $this->status_label,
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
