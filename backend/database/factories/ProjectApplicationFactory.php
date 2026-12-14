<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectApplication>
 */
class ProjectApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'applicant_id' => User::factory(),
            'message' => fake()->sentence(),
            'status' => ApplicationStatus::Pending,
        ];
    }
}
