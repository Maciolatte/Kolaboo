<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectFavorite;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectFavorite>
 */
class ProjectFavoriteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'user_id' => User::factory(),
        ];
    }
}
