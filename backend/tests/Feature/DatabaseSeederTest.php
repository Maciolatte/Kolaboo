<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_builds_master_and_demo_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('skills', 16);
        $this->assertDatabaseCount('interests', 10);
        $this->assertDatabaseCount('roles', 5);
        $this->assertDatabaseCount('project_categories', 5);

        $yanto = User::where('username', 'yanto')->first();

        $this->assertNotNull($yanto);
        $this->assertTrue(Hash::check('password', $yanto->password));
        $this->assertNotNull($yanto->profile);
        $this->assertGreaterThanOrEqual(5, $yanto->profile->skills()->count());
        $this->assertSame(2, $yanto->favoriteProjects()->count());

        $this->assertSame(4, Project::count());

        $marketplace = Project::where('slug', 'marketplace-umkm')->firstOrFail();

        $this->assertSame('shafa', $marketplace->owner->username);
        $this->assertSame(3, $marketplace->activeMembers()->count());
        $this->assertSame(1, $marketplace->openRoles()->count());
    }
}
