<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_demo_pages_render_for_members(): void
    {
        $this->seed();

        $yanto = User::where('username', 'yanto')->firstOrFail();
        $project = Project::where('slug', 'marketplace-umkm')->firstOrFail();

        $this->actingAs($yanto);

        $this->get('/beranda')->assertOk();
        $this->get('/profil')->assertOk();
        $this->get('/profil/edit/skill')->assertOk();
        $this->get('/profil/edit/minat')->assertOk();
        $this->get('/profil/edit/pengalaman')->assertOk();
        $this->get('/profil/edit/portofolio')->assertOk();
        $this->get('/proyek')->assertOk();
        $this->get('/proyek/'.$project->slug)->assertOk();
        $this->get('/proyek/buat')->assertOk();
        $this->get('/favorit')->assertOk();
        $this->get('/lamaran')->assertOk();
        $this->get('/undangan')->assertOk();
        $this->get('/u/yanto')->assertOk();
    }

    public function test_seeded_owner_can_open_project_management_page(): void
    {
        $this->seed();

        $shafa = User::where('username', 'shafa')->firstOrFail();

        $this->actingAs($shafa)
            ->get('/proyek/marketplace-umkm/kelola')
            ->assertOk();
    }
}
