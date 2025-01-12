<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArrivalScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        Carbon::setLocale('ru');
        $arrivalDate = Carbon::parse($this->arrival_date);
        $departureDate = Carbon::parse($this->departure_date);
        return [
            'id' => $this->id,
            'number_of_rooms' => $this->number_of_rooms,
            'arrival_date' => $arrivalDate->translatedFormat('d M, D'),
            'departure_date' => $departureDate->translatedFormat('d M, D'),
            'arrival_time' => Carbon::parse($this->arrival_time)->format('H:i'),
            'departure_time' => Carbon::parse($this->departure_time)->format('H:i'),
            'total_days' => $arrivalDate->diffInDays($departureDate),
            'month_year' => $arrivalDate->translatedFormat('F, Y'),
        ];
    }
}
