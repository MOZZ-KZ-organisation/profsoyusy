<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SanatoriumApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isShowRequest = $request->route()->getName() === 'san.applications'; 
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
            'birth_date' => $this->birth_date,
            'planned_date' => $this->planned_date,
            'days' => $this->days,
            'diagnosis' => $this->diagnosis,
            'sanatorium' => new SanatoriumResource($this->sanatorium),
            'status' => $this->status_label,
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
