<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TouristSpotApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subdivision_id' => 'required|exists:subdivisions,id',
            'tourist_spot_id' => 'required|exists:tourist_spots,id',
            'schedule_id' => 'required|exists:arrival_schedules,id',
            'employee' => 'required|string|max:255',
            'is_self_transport' => 'required|boolean',
            'discount' => 'nullable|integer|min:0|max:100',
            'participants' => 'nullable|array',
            'participants.*.name' => 'required_with:participants|string|max:255',
            'participants.*.relation' => 'required_with:participants|string|max:100',
            'participants.*.age' => 'required_with:participants|integer|min:0',
            'participants.*.discount' => 'nullable:participants|integer|min:0|max:100',
        ];
    }
}
