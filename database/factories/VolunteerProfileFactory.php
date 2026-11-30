<?php

namespace Database\Factories;

use App\Enums\VolunteerProfileStatus;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerProfile>
 */
class VolunteerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bio' => fake()->paragraph(),
            'contact_phone' => fake()->phoneNumber(),
            'custom_skills' => [],
            'service_categories' => ['community_support'],
            'status' => VolunteerProfileStatus::Pending,
        ];
    }
}
