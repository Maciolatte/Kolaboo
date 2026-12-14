<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'experiences' => ['array'],
            'experiences.*.title' => ['required', 'string', 'max:120'],
            'experiences.*.role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'experiences.*.year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'experiences.*.description' => ['nullable', 'string', 'max:1000'],
            'experiences.*.skills' => ['nullable', 'array'],
            'experiences.*.skills.*' => ['integer', 'exists:skills,id'],
        ];
    }
}
