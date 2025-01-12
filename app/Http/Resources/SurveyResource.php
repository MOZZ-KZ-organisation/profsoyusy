<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'questions' => $this->questions,
            'questions_count' => count($this->questions),
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
