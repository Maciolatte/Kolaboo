<?php

namespace App\Http\Controllers\Web;

use App\Enums\InvitationStatus;
use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invitation\StoreInvitationRequest;
use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\User;
use App\Services\ProjectMembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(Request $request): View
    {
        $invitations = $request->user()
            ->invitations()
            ->with(['project.category', 'projectRole.role', 'inviter.profile'])
            ->latest()
            ->paginate(15);

        return view('invitations.index', compact('invitations'));
    }

    public function store(StoreInvitationRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('manage', $project);

        $invitee = User::where('username', $request->validated('username'))->firstOrFail();

        if ($project->isOwnedBy($invitee) || $project->hasMember($invitee)) {
            return back()->with('error', 'Pengguna ini sudah berada di proyek.');
        }

        $projectRole = $project->roles()
            ->where('status', 'open')
            ->find($request->validated('project_role_id'));

        if (! $projectRole) {
            return back()->with('error', 'Peran yang dipilih tidak tersedia.');
        }

        ProjectInvitation::updateOrCreate(
            ['project_id' => $project->id, 'invitee_id' => $invitee->id],
            [
                'project_role_id' => $projectRole->id,
                'invited_by' => $request->user()->id,
                'message' => $request->validated('message'),
                'status' => InvitationStatus::Pending,
                'responded_at' => null,
            ],
        );

        return back()->with('status', 'Undangan berhasil dikirim.');
    }

    public function accept(Request $request, ProjectInvitation $invitation, ProjectMembershipService $membership): RedirectResponse
    {
        $this->authorize('respond', $invitation);

        if (! $invitation->status->isPending()) {
            return back()->with('error', 'Undangan ini sudah diproses.');
        }

        $project = $invitation->project;
        $projectRole = $invitation->projectRole;

        if ($projectRole) {
            $filled = $projectRole->members()->where('status', MemberStatus::Active->value)->count();

            if ($filled >= $projectRole->capacity) {
                return back()->with('error', 'Slot peran ini sudah penuh.');
            }
        }

        DB::transaction(function () use ($invitation, $request, $project, $projectRole, $membership): void {
            $invitation->update([
                'status' => InvitationStatus::Accepted,
                'responded_at' => now(),
            ]);

            $membership->add($request->user(), $project, $projectRole);
        });

        return back()->with('status', 'Undangan diterima. Kamu sekarang bagian dari tim.');
    }

    public function decline(Request $request, ProjectInvitation $invitation): RedirectResponse
    {
        $this->authorize('respond', $invitation);

        if (! $invitation->status->isPending()) {
            return back()->with('error', 'Undangan ini sudah diproses.');
        }

        $invitation->update([
            'status' => InvitationStatus::Declined,
            'responded_at' => now(),
        ]);

        return back()->with('status', 'Undangan ditolak.');
    }
}
