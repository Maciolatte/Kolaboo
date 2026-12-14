<?php

namespace App\Policies;

use App\Models\ProjectInvitation;
use App\Models\User;

class ProjectInvitationPolicy
{
    public function respond(User $user, ProjectInvitation $invitation): bool
    {
        return $invitation->invitee_id === $user->id;
    }
}
