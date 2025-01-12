<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TouristSpotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'media' => 'array',
            'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,mkv,avi,webm|max:5120',
        ];
    }
}
