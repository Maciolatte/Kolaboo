<?php

namespace App\Http\Requests\Project;

use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['nullable', 'integer', 'exists:project_categories,id'],
            'work_mode' => ['required', Rule::enum(WorkMode::class)],
            'duration' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
        ];
    }
}
