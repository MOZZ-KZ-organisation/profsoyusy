<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserApplicationsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'sanatorium_applications' => SanatoriumApplicationResource::collection($this->sanatorium_applications),
            'sport_applications' => SportApplicationResource::collection($this->sport_applications),
            'tourist_spot_applications' => TouristSpotApplicationResource::collection($this->tourist_spot_applications),
        ];
    }
}
