<?php

namespace App\Policies;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return in_array($project->status, [
            ProjectStatus::Open,
            ProjectStatus::InProgress,
            ProjectStatus::Completed,
        ], true) || $project->isOwnedBy($user);
    }

    public function update(User $user, Project $project): bool
    {
        return $project->isOwnedBy($user);
    }

    public function delete(User $user, Project $project): bool
    {
        return $project->isOwnedBy($user);
    }

    public function manage(User $user, Project $project): bool
    {
        return $project->isOwnedBy($user);
    }
}
