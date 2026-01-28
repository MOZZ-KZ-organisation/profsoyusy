<?php

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SportApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isShowRequest = $request->route()->getName() === 'applications'; 
        if ($isShowRequest) {
            return [
                'id' => $this->id,
                'user' => new UserResource($this->user),
                'subdivision' => $this->subdivision->name,
            ];
        }
        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'subdivision' => $this->subdivision->name,
            'sport_type' => $this->sportType->name,
            'birth_date' => $this->birth_date,
            'height' => $this->height,
            'weight' => $this->weight,
            'previous_sport' => $this->previous_sport,
            'experience' => "{$this->years_experience} год(-а)/лет {$this->months_experience} месяцев",
            'start_age' => $this->start_age,
            'achievements' => $this->achievements,
            'status' => $this->status_label,
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
