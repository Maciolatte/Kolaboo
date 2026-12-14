<?php

namespace Tests\Feature;

use App\Enums\ProfileVisibility;
use App\Models\Interest;
use App\Models\Profile;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_pages_require_authentication(): void
    {
        $this->get('/profil')->assertRedirect('/login');
        $this->get('/profil/edit/skill')->assertRedirect('/login');
        $this->put('/profil/skill', [])->assertRedirect('/login');
    }

    public function test_user_can_view_own_profile_pages(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();
        Skill::factory()->create();
        Interest::factory()->create();

        $this->actingAs($user);

        $this->get('/profil')->assertOk();
        $this->get('/profil/edit/skill')->assertOk();
        $this->get('/profil/edit/minat')->assertOk();
        $this->get('/profil/edit/pengalaman')->assertOk();
        $this->get('/profil/edit/portofolio')->assertOk();
    }

    public function test_user_can_update_skills_and_interests(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();
        $skill = Skill::factory()->create();
        $interest = Interest::factory()->create();

        $this->actingAs($user);

        $this->put('/profil/skill', [
            'skills' => [
                ['id' => $skill->id, 'level' => 4],
            ],
        ])->assertRedirect('/profil/edit/minat');

        $this->assertDatabaseHas('profile_skill', [
            'profile_id' => $user->profile->id,
            'skill_id' => $skill->id,
            'level' => 4,
        ]);

        $this->put('/profil/minat', [
            'interests' => [$interest->id],
        ])->assertRedirect('/profil/edit/pengalaman');

        $this->assertDatabaseHas('profile_interest', [
            'profile_id' => $user->profile->id,
            'interest_id' => $interest->id,
        ]);
    }

    public function test_user_can_update_profile_details(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create(['display_name' => 'Lama']);

        $this->actingAs($user)->patch('/profil', [
            'display_name' => 'Nama Baru',
            'headline' => 'Data Analyst',
            'bio' => 'Bio baru',
            'location' => 'Surabaya',
            'github_url' => 'https://github.com/nama',
            'visibility' => ProfileVisibility::Public->value,
        ])->assertRedirect('/profil');

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'display_name' => 'Nama Baru',
            'headline' => 'Data Analyst',
            'location' => 'Surabaya',
        ]);
    }

    public function test_user_can_update_experiences_and_portfolios(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();
        $role = Role::factory()->create();
        $skill = Skill::factory()->create();

        $this->actingAs($user);

        $this->put('/profil/pengalaman', [
            'experiences' => [
                [
                    'title' => 'Sistem Kasir',
                    'role_id' => $role->id,
                    'year' => 2025,
                    'description' => 'Membangun sistem kasir sekolah.',
                    'skills' => [$skill->id],
                ],
            ],
        ])->assertRedirect('/profil/edit/portofolio');

        $this->assertDatabaseHas('experiences', [
            'profile_id' => $user->profile->id,
            'title' => 'Sistem Kasir',
            'role_id' => $role->id,
        ]);
        $this->assertDatabaseHas('experience_skill', [
            'skill_id' => $skill->id,
        ]);

        $this->put('/profil/portofolio', [
            'portfolios' => [
                [
                    'title' => 'Portofolio Kasir',
                    'url' => 'https://example.test/kasir',
                    'role_id' => $role->id,
                    'description' => 'Demo aplikasi kasir.',
                ],
            ],
        ])->assertRedirect('/profil');

        $this->assertDatabaseHas('portfolios', [
            'profile_id' => $user->profile->id,
            'title' => 'Portofolio Kasir',
            'url' => 'https://example.test/kasir',
        ]);
    }

    public function test_public_profile_is_visible_only_when_public(): void
    {
        $publicUser = User::factory()->create(['username' => 'publik']);
        Profile::factory()->for($publicUser)->create(['visibility' => ProfileVisibility::Public]);

        $privateUser = User::factory()->create(['username' => 'privat']);
        Profile::factory()->for($privateUser)->create(['visibility' => ProfileVisibility::Private]);

        $this->get('/u/publik')->assertOk();
        $this->get('/u/privat')->assertNotFound();

        $this->actingAs($privateUser)->get('/u/privat')->assertOk();
    }
}
