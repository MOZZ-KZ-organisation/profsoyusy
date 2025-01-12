<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'subdivision' => $this->subdivision->name,
            'message' => $this->message,
            'response' => $this->response,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
