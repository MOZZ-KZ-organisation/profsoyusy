<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SportApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subdivision_id' => 'required|exists:subdivisions,id',
            'sport_type_id' => 'required|exists:sport_types,id',
            'birth_date' => 'required|date',
            'height' => 'required|integer|min:50|max:300',
            'weight' => 'required|integer|min:10|max:300',
            'previous_sport' => 'nullable|string|max:255',
            'years_experience' => 'nullable|integer|min:0',
            'months_experience' => 'nullable|integer|min:0|max:11',
            'start_age' => 'nullable|integer|min:0',
            'achievements' => 'nullable|string|max:255',
        ];
    }
}
