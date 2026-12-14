<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'owner_id' => User::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 999999),
            'description' => fake()->paragraph(),
            'status' => ProjectStatus::Open,
            'work_mode' => WorkMode::Online,
            'duration' => fake()->randomElement(['1 bulan', '2 bulan', '3 bulan']),
            'capacity' => 5,
        ];
    }
}
