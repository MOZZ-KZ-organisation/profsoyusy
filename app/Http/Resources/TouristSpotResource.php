<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TouristSpotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'media' => $this->media->map(function ($media) {
                return [
                    'id' => $media->id,
                    'file_path' => url('storage/' . $media->file_path)
                ];
            }),
        ];
    }
}
