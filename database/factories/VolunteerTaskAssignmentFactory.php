<?php

namespace Database\Factories;

use App\Enums\VolunteerTaskAssignmentStatus;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\VolunteerTask;
use App\Models\VolunteerTaskAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerTaskAssignment>
 */
class VolunteerTaskAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'volunteer_task_id' => VolunteerTask::factory(),
            'volunteer_profile_id' => VolunteerProfile::factory(),
            'assigned_by' => User::factory(),
            'status' => VolunteerTaskAssignmentStatus::Pending,
            'recommendation_score' => null,
            'score_breakdown' => null,
            'responded_at' => null,
            'completed_at' => null,
        ];
    }
}
