<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildVacationApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'subdivision' => $this->subdivision->name,
            'second_parent_name' => $this->second_parent_name,
            'second_parent_phone' => $this->second_parent_phone,
            'child_name' => $this->child_name,
            'child_birthdate' => $this->child_birthdate,
            'desired_month' => $this->desired_month,
            'chronic_diseases_details' => $this->chronic_diseases_details,
            'supervising_doctor' => $this->supervising_doctor,
            'important_notes' => $this->important_notes,
            'status' => $this->status_label,
            'created_at' => $this->created_at->toDateString(),
        ];
    }
}
