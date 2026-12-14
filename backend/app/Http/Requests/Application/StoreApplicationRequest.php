<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_role_id' => ['required', 'integer', 'exists:project_roles,id'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
