<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_recommendation_api_requires_authentication(): void
    {
        $this->getJson('/api/roles/recommendations')->assertUnauthorized();
    }

    public function test_role_recommendation_api_returns_scored_roles(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->for($user)->create();
        $skill = Skill::factory()->create();
        $profile->skills()->attach($skill, ['level' => 5]);

        $role = Role::factory()->create(['name' => 'Data Analyst']);
        $role->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $this->actingAs($user)
            ->getJson('/api/roles/recommendations')
            ->assertOk()
            ->assertJsonPath('data.0.role.slug', $role->slug)
            ->assertJsonStructure([
                'data' => [
                    ['role' => ['id', 'name', 'slug'], 'score', 'breakdown', 'reasons'],
                ],
            ]);
    }

    public function test_team_matching_api_is_owner_only(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();
        $projectRole = ProjectRole::factory()->for($project)->create(['role_id' => Role::factory()->create()->id]);

        $this->actingAs($other)->getJson('/api/projects/'.$project->slug.'/matches')->assertForbidden();

        $this->actingAs($owner)
            ->getJson('/api/projects/'.$project->slug.'/matches')
            ->assertOk()
            ->assertJsonPath('data.slots.0.project_role.id', $projectRole->id);
    }

    public function test_favorite_toggle_api_returns_state(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/projects/'.$project->slug.'/favorite')
            ->assertOk()
            ->assertJsonPath('favorited', true);

        $this->assertDatabaseHas('project_favorites', [
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);

        $this->actingAs($user)
            ->postJson('/api/projects/'.$project->slug.'/favorite')
            ->assertOk()
            ->assertJsonPath('favorited', false);
    }
}
