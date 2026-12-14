<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\ProjectMember;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_application_pages(): void
    {
        $this->get('/lamaran')->assertRedirect('/login');
    }

    public function test_user_can_apply_to_open_role_and_see_own_applications(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $this->actingAs($applicant)->post('/proyek/'.$project->slug.'/lamar', [
            'project_role_id' => $projectRole->id,
            'message' => 'Saya ingin bergabung.',
        ])->assertRedirect();

        $this->assertDatabaseHas('project_applications', [
            'project_id' => $project->id,
            'applicant_id' => $applicant->id,
            'project_role_id' => $projectRole->id,
            'status' => ApplicationStatus::Pending->value,
        ]);

        $this->actingAs($applicant)->get('/lamaran')
            ->assertOk()
            ->assertSee($project->title);
    }

    public function test_user_cannot_apply_twice_while_pending(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $payload = [
            'project_role_id' => $projectRole->id,
            'message' => 'Lamaran pertama.',
        ];

        $this->actingAs($applicant)->post('/proyek/'.$project->slug.'/lamar', $payload);
        $this->actingAs($applicant)->post('/proyek/'.$project->slug.'/lamar', $payload)
            ->assertSessionHas('error');

        $this->assertDatabaseCount('project_applications', 1);
    }

    public function test_owner_and_member_cannot_apply(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        ProjectMember::factory()->for($project)->for($member)->create([
            'project_role_id' => null,
        ]);

        $this->actingAs($owner)->post('/proyek/'.$project->slug.'/lamar', [
            'project_role_id' => $projectRole->id,
        ])->assertSessionHas('error');

        $this->actingAs($member)->post('/proyek/'.$project->slug.'/lamar', [
            'project_role_id' => $projectRole->id,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('project_applications', 0);
    }

    public function test_user_can_reapply_after_rejection(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        ProjectApplication::factory()->for($project)->for($applicant, 'applicant')->create([
            'project_role_id' => $projectRole->id,
            'status' => ApplicationStatus::Rejected,
        ]);

        $this->actingAs($applicant)->post('/proyek/'.$project->slug.'/lamar', [
            'project_role_id' => $projectRole->id,
            'message' => 'Saya ingin mencoba lagi.',
        ])->assertRedirect();

        $this->assertDatabaseCount('project_applications', 1);
        $this->assertDatabaseHas('project_applications', [
            'applicant_id' => $applicant->id,
            'status' => ApplicationStatus::Pending->value,
        ]);
    }

    public function test_owner_can_accept_application_and_application_becomes_member(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $application = ProjectApplication::factory()->for($project)->for($applicant, 'applicant')->create([
            'project_role_id' => $projectRole->id,
        ]);

        $this->actingAs($owner)->post('/lamaran/'.$application->id.'/terima')->assertRedirect();

        $this->assertDatabaseHas('project_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Accepted->value,
            'reviewed_by' => $owner->id,
        ]);
        $this->assertDatabaseHas('project_members', [
            'project_id' => $project->id,
            'user_id' => $applicant->id,
            'project_role_id' => $projectRole->id,
            'status' => MemberStatus::Active->value,
        ]);
        $this->assertSame('closed', $projectRole->fresh()->status);
        $this->assertSame(ProjectStatus::InProgress, $project->fresh()->status);
    }

    public function test_non_owner_cannot_accept_application(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $other = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $application = ProjectApplication::factory()->for($project)->for($applicant, 'applicant')->create([
            'project_role_id' => $projectRole->id,
        ]);

        $this->actingAs($other)->post('/lamaran/'.$application->id.'/terima')->assertForbidden();

        $this->assertDatabaseHas('project_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Pending->value,
        ]);
    }

    public function test_owner_can_reject_application(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $application = ProjectApplication::factory()->for($project)->for($applicant, 'applicant')->create([
            'project_role_id' => $projectRole->id,
        ]);

        $this->actingAs($owner)->post('/lamaran/'.$application->id.'/tolak')->assertRedirect();

        $this->assertDatabaseHas('project_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Rejected->value,
        ]);
        $this->assertDatabaseCount('project_members', 0);
    }

    public function test_applicant_can_withdraw_application(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        [$project, $projectRole] = $this->projectWithRole($owner);

        $application = ProjectApplication::factory()->for($project)->for($applicant, 'applicant')->create([
            'project_role_id' => $projectRole->id,
        ]);

        $this->actingAs($applicant)->post('/lamaran/'.$application->id.'/batalkan')->assertRedirect();

        $this->assertDatabaseHas('project_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Withdrawn->value,
        ]);
    }

    public function test_owner_can_open_management_page(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        [$project] = $this->projectWithRole($owner);

        $this->actingAs($owner)->get('/proyek/'.$project->slug.'/kelola')->assertOk();
        $this->actingAs($other)->get('/proyek/'.$project->slug.'/kelola')->assertForbidden();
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
