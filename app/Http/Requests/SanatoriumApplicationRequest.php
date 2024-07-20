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
            'sanatorium_id' => 'required|exists:sanatoriums,id',
        ];
    }
}
