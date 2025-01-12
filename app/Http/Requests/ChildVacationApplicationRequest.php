<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChildVacationApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subdivision_id' => 'required|exists:subdivisions,id',
            'second_parent_name' => 'required|string|max:255',
            'second_parent_phone' => 'required|string|max:15',
            'child_name' => 'required|string|max:255',
            'child_birthdate' => 'required|date',
            'desired_month' => 'required|string|in:январь,февраль,март,апрель,май,июнь,июль,август,сентябрь,октябрь,ноябрь,декабрь',
            'chronic_diseases_details' => 'required|string',
            'supervising_doctor' => 'required|string',
            'important_notes' => 'nullable|string',
        ];
    }
}
