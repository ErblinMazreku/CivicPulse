<?php

namespace Database\Factories;

use App\Enums\VolunteerHoursSubmissionStatus;
use App\Models\VolunteerTaskAssignment;
use App\Models\VolunteerHoursSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerHoursSubmission>
 */
class VolunteerHoursSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'volunteer_task_assignment_id' => VolunteerTaskAssignment::factory(),
            'hours' => 2.5,
            'notes' => null,
            'status' => VolunteerHoursSubmissionStatus::Pending,
            'submitted_at' => now(),
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }
}
