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
            'tourist_spot_id' => 'required|exists:tourist_spots,id',
        ];
    }
}
