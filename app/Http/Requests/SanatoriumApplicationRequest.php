<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanatoriumApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subdivision_id' => 'required|exists:subdivisions,id',
            'birth_date' => 'required|date',
            'planned_date' => 'required|date|after:today',
            'days' => 'required|in:7,10',
            'diagnosis' => 'required|string|max:255',
            'sanatorium_id' => 'required|exists:sanatoria,id',
        ];
    }
}
