<?php

namespace Database\Factories;

use App\Models\VolunteerProfile;
use App\Models\VolunteerProfileAvailability;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerProfileAvailability>
 */
class VolunteerProfileAvailabilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'volunteer_profile_id' => VolunteerProfile::factory(),
            'day_of_week' => 1,
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
        ];
    }
}
