<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'media_files' => 'required|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
        ];
    }
}
