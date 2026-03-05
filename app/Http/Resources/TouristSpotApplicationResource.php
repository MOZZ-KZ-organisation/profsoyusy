<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TouristSpotApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subdivision' => $this->subdivision->name,
            'tourist_spot' => $this->touristSpot->name,
            'schedule' => new ArrivalScheduleResource($this->schedule),
            'employee' => $this->employee,
            'is_self_transport' => $this->is_self_transport,
            'discount' => $this->discount,
            'status' => $this->status_label,
            'comment' => $this->response_comment,
            'created_at' => $this->created_at->toDateString(),
            'participants' => ApplicationParticipantResource::collection($this->whenLoaded('participants')),
        ];
    }
}
