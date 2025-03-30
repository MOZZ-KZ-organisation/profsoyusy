<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BayanulTourApplicationRequest extends FormRequest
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
            'arrival_date' => 'required|date|after:today',
            'nights' => 'required|integer|min:1',
            'room_class' => 'required|string|max:255',
            'people_for_meals' => 'required|integer|min:1',
            'transportation' => 'required|in:own,bus',
        ];
    }
}
