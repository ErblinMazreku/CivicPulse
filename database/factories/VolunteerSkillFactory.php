<?php

namespace Database\Factories;

use App\Models\VolunteerSkill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerSkill>
 */
class VolunteerSkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'is_active' => true,
        ];
    }
}
