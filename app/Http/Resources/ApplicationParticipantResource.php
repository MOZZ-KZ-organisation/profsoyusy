<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationParticipantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'relation' => $this->relation,
            'age' => $this->age,
            'discount' => $this->discount,
        ];
    }
}
