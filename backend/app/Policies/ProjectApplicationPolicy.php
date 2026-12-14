<?php

namespace App\Policies;

use App\Models\ProjectApplication;
use App\Models\User;

class ProjectApplicationPolicy
{
    public function withdraw(User $user, ProjectApplication $application): bool
    {
        return $application->applicant_id === $user->id;
    }

    public function decide(User $user, ProjectApplication $application): bool
    {
        return $application->project->isOwnedBy($user);
    }
}
