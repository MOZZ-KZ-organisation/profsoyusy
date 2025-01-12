<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subdivision_id' => 'required|exists:subdivisions,id',
            'message' => 'required|string|max:5000',
        ];
    }
}
