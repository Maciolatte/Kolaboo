<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Interest;
use App\Models\Portfolio;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use App\Services\Matching\RoleMatchingService;
use App\Services\Matching\TeamMatchingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_fit_uses_weighted_skills_interests_experience_and_portfolio(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->for($user)->create();

        $skillA = Skill::factory()->create();
        $skillB = Skill::factory()->create();
        $profile->skills()->attach($skillA, ['level' => 2]);
        $profile->skills()->attach($skillB, ['level' => 2]);

        $interest = Interest::factory()->create();
        $role = Role::factory()->create();
        $role->skills()->attach($skillA, ['weight' => 3, 'required_level' => 4]);
        $role->skills()->attach($skillB, ['weight' => 1, 'required_level' => 2]);
        $role->interests()->attach($interest->id);
        $role->interests()->attach(Interest::factory()->create()->id);
        $profile->interests()->attach($interest);

        Experience::factory()->for($profile)->create(['role_id' => $role->id]);
        Experience::factory()->for($profile)->create();
        Portfolio::factory()->for($profile)->create(['role_id' => $role->id]);
        Portfolio::factory()->for($profile)->create();

        $result = app(RoleMatchingService::class)->score($user->fresh(), $role);

        $this->assertEqualsWithDelta(0.5625, $result['score'], 0.0001);
        $this->assertEqualsWithDelta(0.625, $result['breakdown']['skill'], 0.0001);
        $this->assertEqualsWithDelta(0.5, $result['breakdown']['interest'], 0.0001);
        $this->assertEqualsWithDelta(0.5, $result['breakdown']['experience'], 0.0001);
        $this->assertEqualsWithDelta(0.5, $result['breakdown']['portfolio'], 0.0001);
        $this->assertNotEmpty($result['reasons']);
    }

    public function test_role_recommendation_orders_roles_by_score(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->for($user)->create();
        $skill = Skill::factory()->create();
        $profile->skills()->attach($skill, ['level' => 5]);

        $strongRole = Role::factory()->create();
        $strongRole->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $weakRole = Role::factory()->create();
        $missingSkill = Skill::factory()->create();
        $weakRole->skills()->attach($skill, ['weight' => 1, 'required_level' => 5]);
        $weakRole->skills()->attach($missingSkill, ['weight' => 4, 'required_level' => 3]);

        $results = app(RoleMatchingService::class)->recommend($user->fresh(), 5);

        $this->assertSame($strongRole->id, $results->first()['role']->id);
        $this->assertGreaterThan($results->last()['score'], $results->first()['score']);
    }

    public function test_team_matching_picks_best_candidate_and_excludes_owner_and_members(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $role = Role::factory()->create();
        $skill = Skill::factory()->create();
        $role->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $projectRole = ProjectRole::factory()->for($project)->create([
            'role_id' => $role->id,
            'capacity' => 1,
        ]);
        $projectRole->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $expert = $this->userWithSkill('ahli', $skill, 5);
        $weak = $this->userWithSkill('pemula', $skill, 2);
        $member = $this->userWithSkill('anggota', $skill, 5);
        $ownerProfile = Profile::factory()->for($owner)->create();
        $ownerProfile->skills()->attach($skill, ['level' => 5]);

        ProjectMember::factory()->for($project)->for($member)->create([
            'project_role_id' => null,
        ]);

        $result = app(TeamMatchingService::class)->match($project->fresh(), 3);

        $this->assertCount(1, $result['slots']);
        $slot = $result['slots'][0];

        $this->assertSame($projectRole->id, $slot['project_role']->id);
        $this->assertSame($expert->id, $slot['selected']['user']->id);
        $this->assertGreaterThan($slot['candidates'][1]['score'], $slot['selected']['score']);

        $candidateIds = collect($slot['candidates'])->pluck('user.id');

        $this->assertFalse($candidateIds->contains($owner->id));
        $this->assertFalse($candidateIds->contains($member->id));
        $this->assertTrue($candidateIds->contains($weak->id));
    }

    public function test_team_matching_fills_multiple_open_slots(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $skillA = Skill::factory()->create();
        $skillB = Skill::factory()->create();

        $roleA = Role::factory()->create();
        $roleA->skills()->attach($skillA, ['weight' => 5, 'required_level' => 3]);
        $roleB = Role::factory()->create();
        $roleB->skills()->attach($skillB, ['weight' => 5, 'required_level' => 3]);

        $projectRoleA = ProjectRole::factory()->for($project)->create(['role_id' => $roleA->id]);
        $projectRoleA->skills()->attach($skillA, ['weight' => 5, 'required_level' => 3]);
        $projectRoleB = ProjectRole::factory()->for($project)->create(['role_id' => $roleB->id]);
        $projectRoleB->skills()->attach($skillB, ['weight' => 5, 'required_level' => 3]);

        $candidateA = $this->userWithSkill('kandidat-a', $skillA, 5);
        $candidateB = $this->userWithSkill('kandidat-b', $skillB, 5);

        $result = app(TeamMatchingService::class)->match($project->fresh(), 2);

        $this->assertCount(2, $result['slots']);
        $this->assertSame($candidateA->id, $result['slots'][0]['selected']['user']->id);
        $this->assertSame($candidateB->id, $result['slots'][1]['selected']['user']->id);
        $this->assertNotSame(
            $result['slots'][0]['selected']['user']->id,
            $result['slots'][1]['selected']['user']->id,
        );
    }

    private function userWithSkill(string $username, Skill $skill, int $level): User
    {
        $user = User::factory()->create(['username' => $username]);
        $profile = Profile::factory()->for($user)->create();
        $profile->skills()->attach($skill, ['level' => $level]);

        return $user;
    }
}
