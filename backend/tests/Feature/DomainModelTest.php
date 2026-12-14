<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\InvitationStatus;
use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use App\Models\Interest;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\ProjectCategory;
use App\Models\ProjectFavorite;
use App\Models\ProjectInvitation;
use App\Models\ProjectMember;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_profile_skills_and_interests_relationships(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->for($user)->create();
        $skill = Skill::factory()->create();
        $interest = Interest::factory()->create();

        $profile->skills()->attach($skill, ['level' => 4]);
        $profile->interests()->attach($interest);

        $this->assertTrue($user->fresh()->profile->is($profile));
        $this->assertTrue($profile->fresh()->skills->first()->is($skill));
        $this->assertSame(4, (int) $profile->fresh()->skills->first()->pivot->level);
        $this->assertTrue($profile->fresh()->interests->first()->is($interest));
    }

    public function test_project_relationships_and_enum_casts(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create([
            'status' => ProjectStatus::Open,
            'work_mode' => WorkMode::Hybrid,
        ]);
        $role = Role::factory()->create();
        $projectRole = ProjectRole::factory()->for($project)->for($role)->create(['capacity' => 2]);
        $skill = Skill::factory()->create();
        $projectRole->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $member = User::factory()->create();
        $memberRecord = ProjectMember::factory()->for($project)->for($member)->create([
            'project_role_id' => $projectRole->id,
            'status' => MemberStatus::Active,
        ]);

        $application = ProjectApplication::factory()->for($project)->for($member, 'applicant')->create([
            'project_role_id' => $projectRole->id,
            'status' => ApplicationStatus::Pending,
        ]);

        $invitation = ProjectInvitation::factory()->for($project)->for($member, 'invitee')->create([
            'project_role_id' => $projectRole->id,
            'invited_by' => $owner->id,
            'status' => InvitationStatus::Pending,
        ]);

        $favorite = ProjectFavorite::factory()->for($project)->for($member)->create();

        $this->assertTrue($owner->fresh()->ownedProjects->first()->is($project));
        $this->assertTrue($project->fresh()->roles->first()->is($projectRole));
        $this->assertTrue($projectRole->fresh()->skills->first()->is($skill));
        $this->assertSame(5, (int) $projectRole->fresh()->skills->first()->pivot->weight);
        $this->assertTrue($project->fresh()->members->first()->is($memberRecord));
        $this->assertTrue($member->fresh()->projectMembers->first()->is($memberRecord));
        $this->assertTrue($member->fresh()->memberProjects->first()->is($project));
        $this->assertTrue($application->fresh()->applicant->is($member));
        $this->assertTrue($invitation->fresh()->invitee->is($member));
        $this->assertTrue($favorite->fresh()->user->is($member));
        $this->assertSame(ProjectStatus::Open, $project->fresh()->status);
        $this->assertSame(WorkMode::Hybrid, $project->fresh()->work_mode);
        $this->assertSame(ApplicationStatus::Pending, $application->fresh()->status);
        $this->assertSame(InvitationStatus::Pending, $invitation->fresh()->status);
        $this->assertSame(MemberStatus::Active, $project->fresh()->members->first()->status);
    }

    public function test_profile_experiences_and_portfolios_relationships(): void
    {
        $profile = Profile::factory()->create();
        $role = Role::factory()->create();
        $skill = Skill::factory()->create();

        $experience = $profile->experiences()->create([
            'title' => 'Sistem Kasir',
            'role_id' => $role->id,
            'year' => 2025,
        ]);
        $experience->skills()->attach($skill);
        $portfolio = Portfolio::factory()->for($profile)->for($role)->create();

        $this->assertTrue($profile->fresh()->experiences->first()->is($experience));
        $this->assertTrue($experience->fresh()->skills->first()->is($skill));
        $this->assertTrue($portfolio->fresh()->profile->is($profile));
        $this->assertTrue($portfolio->fresh()->role->is($role));
    }

    public function test_project_has_category_and_favorites_are_unique(): void
    {
        $category = ProjectCategory::factory()->create();
        $project = Project::factory()->for($category, 'category')->create();
        $user = User::factory()->create();

        ProjectFavorite::factory()->for($project)->for($user)->create();

        $this->assertTrue($project->fresh()->category->is($category));
        $this->assertCount(1, $user->fresh()->favoriteProjects);

        $this->expectException(QueryException::class);
        ProjectFavorite::factory()->for($project)->for($user)->create();
    }
}
