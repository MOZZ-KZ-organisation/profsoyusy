<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class StoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'media_files' => collect($this->media_files)->map(function ($file) {
                return url('storage/' . $file);
            }),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
