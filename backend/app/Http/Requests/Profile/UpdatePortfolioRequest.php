<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'portfolios' => ['array'],
            'portfolios.*.title' => ['required', 'string', 'max:120'],
            'portfolios.*.url' => ['nullable', 'url', 'max:255'],
            'portfolios.*.role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'portfolios.*.description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
