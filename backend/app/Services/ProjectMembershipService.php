<?php

namespace App\Services;

use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectRole;
use App\Models\User;

class ProjectMembershipService
{
    public function add(User $user, Project $project, ?ProjectRole $projectRole): void
    {
        $project->members()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'project_role_id' => $projectRole?->id,
                'role_title' => $projectRole?->displayTitle(),
                'status' => MemberStatus::Active,
                'joined_at' => now(),
                'left_at' => null,
            ],
        );

        if ($projectRole) {
            $filled = $projectRole->members()->where('status', MemberStatus::Active->value)->count();

            if ($filled >= $projectRole->capacity) {
                $projectRole->update(['status' => 'closed']);
            }
        }

        if (! $project->roles()->where('status', 'open')->exists()) {
            $project->update(['status' => ProjectStatus::InProgress]);
        }
    }
}
