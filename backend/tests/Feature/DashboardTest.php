<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_recommended_roles_and_open_projects(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->for($user)->create();
        $skill = Skill::factory()->create(['name' => 'Python']);
        $profile->skills()->attach($skill, ['level' => 5]);

        $role = Role::factory()->create(['name' => 'Data Analyst']);
        $role->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $project = Project::factory()->create(['title' => 'Proyek Analitik Kampus']);

        $this->actingAs($user)->get('/beranda')
            ->assertOk()
            ->assertSee('Rekomendasi Peran')
            ->assertSee('Data Analyst')
            ->assertSee($project->title);
    }
}
