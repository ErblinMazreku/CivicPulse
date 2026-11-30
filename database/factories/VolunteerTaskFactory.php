<?php

namespace Database\Factories;

use App\Enums\VolunteerTaskStatus;
use App\Models\Campaign;
use App\Models\VolunteerTask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerTask>
 */
class VolunteerTaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'starts_at' => now()->addDays(2)->setTime(9, 0),
            'ends_at' => now()->addDays(2)->setTime(12, 0),
            'capacity' => 3,
            'status' => VolunteerTaskStatus::Open,
        ];
    }
}
