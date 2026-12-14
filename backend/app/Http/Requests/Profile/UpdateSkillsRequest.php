<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSkillsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'skills' => ['array'],
            'skills.*.id' => ['required', 'integer', 'exists:skills,id'],
            'skills.*.level' => ['required', 'integer', 'min:0', 'max:5'],
        ];
    }
}
