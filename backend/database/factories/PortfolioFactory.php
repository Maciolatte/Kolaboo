<?php

namespace Database\Factories;

use App\Models\Portfolio;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'title' => fake()->sentence(3),
            'url' => fake()->url(),
            'description' => fake()->sentence(),
        ];
    }
}
