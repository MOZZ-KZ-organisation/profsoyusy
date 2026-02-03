<?php

namespace App\Http\Resources;

use App\Models\Appeal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // 'user' => new UserResource($this->user),
            'target_label' => Appeal::targets()[$this->target] ?? null,
            'message' => $this->message,
            'response' => $this->response,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
