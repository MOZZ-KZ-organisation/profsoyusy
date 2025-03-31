<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => $this->user->name,
            'admin' => new UserResource($this->whenLoaded('admin')),
            'last_message' => new MessageResource($this->messages()->latest()->first()),
        ];
    }
}
