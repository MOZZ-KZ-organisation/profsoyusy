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
            'sport_id' => 'required|exists:sports,id',
        ];
    }
}
