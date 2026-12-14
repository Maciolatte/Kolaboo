<?php

namespace Tests\Feature;

use App\Enums\InvitationStatus;
use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\ProjectMember;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_invitation_pages(): void
    {
        $this->get('/undangan')->assertRedirect('/login');
    }

    public function test_owner_can_invite_user_by_username(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create(['username' => 'kandidat']);
        [$project, $projectRole] = $this->projectWithRole($owner);

        $this->actingAs($owner)->post('/proyek/'.$project->slug.'/undang', [
            'username' => 'kandidat',
            'project_role_id' => $projectRole->id,
            'message' => 'Ayo bergabung.',
        ])->assertRedirect();

        $this->assertDatabaseHas('project_invitations', [
            'project_id' => $project->id,
            'invitee_id' => $invitee->id,
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
            'status' => InvitationStatus::Pending->value,
        ]);
    }

    public function test_non_owner_cannot_invite(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        User::factory()->create(['username' => 'kandidat']);
        [$project, $projectRole] = $this->projectWithRole($owner);

        $this->actingAs($other)->post('/proyek/'.$project->slug.'/undang', [
            'username' => 'kandidat',
            'project_role_id' => $projectRole->id,
        ])->assertForbidden();

        $this->assertDatabaseCount('project_invitations', 0);
    }

    public function test_owner_cannot_invite_existing_member(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create(['username' => 'anggota']);
        [$project, $projectRole] = $this->projectWithRole($owner);

        ProjectMember::factory()->for($project)->for($member)->create([
            'project_role_id' => null,
        ]);

        $this->actingAs($owner)->post('/proyek/'.$project->slug.'/undang', [
            'username' => 'anggota',
            'project_role_id' => $projectRole->id,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('project_invitations', 0);
    }

    public function test_invitee_can_accept_invitation_and_become_member(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $invitation = ProjectInvitation::factory()->for($project)->for($invitee, 'invitee')->create([
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
        ]);

        $this->actingAs($invitee)->post('/undangan/'.$invitation->id.'/terima')->assertRedirect();

        $this->assertDatabaseHas('project_invitations', [
            'id' => $invitation->id,
            'status' => InvitationStatus::Accepted->value,
        ]);
        $this->assertDatabaseHas('project_members', [
            'project_id' => $project->id,
            'user_id' => $invitee->id,
            'status' => MemberStatus::Active->value,
        ]);
        $this->assertSame('closed', $projectRole->fresh()->status);
        $this->assertSame(ProjectStatus::InProgress, $project->fresh()->status);
    }

    public function test_invitee_can_decline_invitation(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $invitation = ProjectInvitation::factory()->for($project)->for($invitee, 'invitee')->create([
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
        ]);

        $this->actingAs($invitee)->post('/undangan/'.$invitation->id.'/tolak')->assertRedirect();

        $this->assertDatabaseHas('project_invitations', [
            'id' => $invitation->id,
            'status' => InvitationStatus::Declined->value,
        ]);
        $this->assertDatabaseCount('project_members', 0);
    }

    public function test_non_invitee_cannot_accept_invitation(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create();
        $other = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $invitation = ProjectInvitation::factory()->for($project)->for($invitee, 'invitee')->create([
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
        ]);

        $this->actingAs($other)->post('/undangan/'.$invitation->id.'/terima')->assertForbidden();

        $this->assertDatabaseHas('project_invitations', [
            'id' => $invitation->id,
            'status' => InvitationStatus::Pending->value,
        ]);
    }

    public function test_invitee_can_see_incoming_invitations(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        ProjectInvitation::factory()->for($project)->for($invitee, 'invitee')->create([
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
        ]);

        $this->actingAs($invitee)->get('/undangan')
            ->assertOk()
            ->assertSee($project->title);
    }

    private function projectWithRole(User $owner, int $capacity = 1): array
    {
        $project = Project::factory()->for($owner, 'owner')->create([
            'status' => ProjectStatus::Open,
        ]);

        $projectRole = ProjectRole::factory()->for($project)->create([
            'role_id' => Role::factory()->create()->id,
            'capacity' => $capacity,
            'status' => 'open',
        ]);

        return [$project, $projectRole];
    }
}
