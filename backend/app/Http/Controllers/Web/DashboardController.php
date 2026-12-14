<?php

namespace App\Http\Controllers\Web;

use App\Enums\ApplicationStatus;
use App\Enums\InvitationStatus;
use App\Enums\ProfileVisibility;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\Matching\RoleMatchingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, RoleMatchingService $roleMatching): View
    {
        $user = $request->user();
        $profile = $user->profile ?? $user->profile()->create([
            'display_name' => $user->name,
            'visibility' => ProfileVisibility::Public,
        ]);

        $recommendations = $roleMatching->recommend($user, 4);

        $openProjects = Project::query()
            ->visible()
            ->where('status', ProjectStatus::Open)
            ->with(['category', 'owner.profile', 'openRoles.role'])
            ->withCount('activeMembers')
            ->latest()
            ->take(4)
            ->get();

        $myProjects = Project::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('activeMembers', fn ($query) => $query->where('user_id', $user->id))
            ->with(['category', 'owner.profile'])
            ->withCount('activeMembers')
            ->latest()
            ->take(4)
            ->get();

        $pendingApplications = $user->applications()
            ->where('status', ApplicationStatus::Pending->value)
            ->count();

        $pendingInvitations = $user->invitations()
            ->where('status', InvitationStatus::Pending->value)
            ->count();

        return view('beranda', [
            'profile' => $profile,
            'recommendations' => $recommendations,
            'openProjects' => $openProjects,
            'myProjects' => $myProjects,
            'pendingApplications' => $pendingApplications,
            'pendingInvitations' => $pendingInvitations,
        ]);
    }
}
