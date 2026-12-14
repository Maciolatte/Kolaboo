<?php

namespace App\Http\Requests\Invitation;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'exists:users,username'],
            'project_role_id' => ['required', 'integer', 'exists:project_roles,id'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
