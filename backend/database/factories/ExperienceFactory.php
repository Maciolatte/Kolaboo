<?php

namespace Database\Factories;

use App\Models\Experience;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'title' => fake()->sentence(3),
            'role_title' => fake()->jobTitle(),
            'year' => fake()->numberBetween(2022, 2026),
            'description' => fake()->sentence(),
        ];
    }
}
