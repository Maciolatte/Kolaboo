<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_project_pages(): void
    {
        $this->get('/proyek')->assertRedirect('/login');
        $this->get('/favorit')->assertRedirect('/login');
    }

    public function test_user_can_browse_only_visible_projects(): void
    {
        $user = User::factory()->create();

        $open = Project::factory()->create(['title' => 'Proyek Terbuka', 'status' => ProjectStatus::Open]);
        $completed = Project::factory()->create(['title' => 'Proyek Selesai', 'status' => ProjectStatus::Completed]);
        Project::factory()->create(['title' => 'Proyek Draf', 'status' => ProjectStatus::Draft]);
        Project::factory()->create(['title' => 'Proyek Arsip', 'status' => ProjectStatus::Archived]);

        $response = $this->actingAs($user)->get('/proyek');

        $response->assertOk();
        $response->assertSee($open->title);
        $response->assertSee($completed->title);
        $response->assertDontSee('Proyek Draf');
        $response->assertDontSee('Proyek Arsip');
    }

    public function test_user_can_search_and_filter_projects(): void
    {
        $user = User::factory()->create();
        $category = ProjectCategory::factory()->create(['name' => 'Pendidikan']);

        Project::factory()->create([
            'title' => 'Aplikasi Kasir',
            'status' => ProjectStatus::Open,
            'work_mode' => WorkMode::Online,
        ]);
        Project::factory()->create([
            'title' => 'Dashboard Banjir',
            'status' => ProjectStatus::Open,
            'work_mode' => WorkMode::Onsite,
            'category_id' => $category->id,
        ]);

        $this->actingAs($user)->get('/proyek?q=Kasir')
            ->assertOk()
            ->assertSee('Aplikasi Kasir')
            ->assertDontSee('Dashboard Banjir');

        $this->actingAs($user)->get('/proyek?category='.$category->slug)
            ->assertOk()
            ->assertSee('Dashboard Banjir')
            ->assertDontSee('Aplikasi Kasir');

        $this->actingAs($user)->get('/proyek?work_mode=online')
            ->assertOk()
            ->assertSee('Aplikasi Kasir')
            ->assertDontSee('Dashboard Banjir');
    }

    public function test_user_can_view_project_detail(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['status' => ProjectStatus::Open]);

        $this->actingAs($user)->get('/proyek/'.$project->slug)
            ->assertOk()
            ->assertSee($project->title);
    }

    public function test_draft_project_is_only_visible_to_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create(['status' => ProjectStatus::Draft]);

        $this->actingAs($other)->get('/proyek/'.$project->slug)->assertNotFound();
        $this->actingAs($owner)->get('/proyek/'.$project->slug)->assertOk();
    }

    public function test_user_can_toggle_favorite_and_view_favorites(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['status' => ProjectStatus::Open]);

        $this->actingAs($user)->post('/proyek/'.$project->slug.'/favorit')->assertRedirect();

        $this->assertDatabaseHas('project_favorites', [
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);

        $this->actingAs($user)->get('/favorit')
            ->assertOk()
            ->assertSee($project->title);

        $this->actingAs($user)->post('/proyek/'.$project->slug.'/favorit')->assertRedirect();

        $this->assertDatabaseMissing('project_favorites', [
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);
    }

    public function test_user_can_create_project_with_roles_and_inherited_skills(): void
    {
        $user = User::factory()->create();
        $category = ProjectCategory::factory()->create();
        $role = Role::factory()->create();
        $skill = Skill::factory()->create();
        $role->skills()->attach($skill, ['weight' => 5, 'required_level' => 3]);

        $response = $this->actingAs($user)->post('/proyek', [
            'title' => 'Sistem Informasi Sekolah',
            'description' => 'Membangun sistem informasi untuk sekolah dasar.',
            'category_id' => $category->id,
            'work_mode' => WorkMode::Hybrid->value,
            'duration' => '2 bulan',
            'roles' => [$role->id],
        ]);

        $project = Project::where('title', 'Sistem Informasi Sekolah')->firstOrFail();

        $response->assertRedirect('/proyek/'.$project->slug);

        $this->assertSame($user->id, $project->owner_id);
        $this->assertSame(ProjectStatus::Open, $project->status);
        $this->assertSame(WorkMode::Hybrid, $project->work_mode);
        $this->assertCount(1, $project->roles);
        $this->assertSame($role->id, $project->roles->first()->role_id);
        $this->assertDatabaseHas('project_role_skills', [
            'project_role_id' => $project->roles->first()->id,
            'skill_id' => $skill->id,
            'weight' => 5,
            'required_level' => 3,
        ]);
    }

    public function test_owner_can_update_project(): void
    {
        $owner = User::factory()->create();
        $category = ProjectCategory::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create([
            'title' => 'Judul Lama',
            'status' => ProjectStatus::Open,
        ]);

        $this->actingAs($owner)->patch('/proyek/'.$project->slug, [
            'title' => 'Judul Baru',
            'description' => 'Deskripsi baru proyek.',
            'category_id' => $category->id,
            'work_mode' => WorkMode::Onsite->value,
            'duration' => '4 bulan',
            'status' => ProjectStatus::InProgress->value,
        ])->assertRedirect('/proyek/'.$project->slug);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Judul Baru',
            'category_id' => $category->id,
            'work_mode' => WorkMode::Onsite->value,
            'status' => ProjectStatus::InProgress->value,
            'duration' => '4 bulan',
        ]);
    }

    public function test_non_owner_cannot_update_or_delete_project(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $this->actingAs($other)->patch('/proyek/'.$project->slug, [
            'title' => 'Diubah',
            'description' => 'Tidak boleh.',
            'work_mode' => WorkMode::Online->value,
            'status' => ProjectStatus::Open->value,
        ])->assertForbidden();

        $this->actingAs($other)->delete('/proyek/'.$project->slug)->assertForbidden();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'deleted_at' => null]);
    }

    public function test_owner_can_delete_project(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $this->actingAs($owner)->delete('/proyek/'.$project->slug)
            ->assertRedirect('/proyek');

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_owner_can_open_edit_page(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create(['title' => 'Proyek Edit']);

        $this->actingAs($owner)->get('/proyek/'.$project->slug.'/edit')
            ->assertOk()
            ->assertSee('Proyek Edit');
    }

    public function test_project_creation_requires_title_description_and_roles(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/proyek/buat')->post('/proyek', []);

        $response->assertRedirect('/proyek/buat');
        $response->assertSessionHasErrors(['title', 'description', 'roles']);
        $this->assertDatabaseCount('projects', 0);
    }
}
