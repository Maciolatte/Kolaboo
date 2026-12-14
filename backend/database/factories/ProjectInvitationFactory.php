<?php

namespace Database\Factories;

use App\Enums\InvitationStatus;
use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectInvitation>
 */
class ProjectInvitationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'invitee_id' => User::factory(),
            'invited_by' => User::factory(),
            'message' => fake()->sentence(),
            'status' => InvitationStatus::Pending,
        ];
    }
}
